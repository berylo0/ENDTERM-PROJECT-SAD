<?php

declare(strict_types=1);

namespace App\Core;

/**
 * ImageUploader - Handles secure product image uploads
 * 
 * Features:
 * - Validates file type (MIME via finfo), size, and dimensions
 * - Generates random filenames to prevent collisions
 * - Creates scaled full image (900px max) and thumbnail (400px)
 * - Removes old files on replacement/deletion
 * - Throws user-friendly error messages
 */
class ImageUploader
{
    private const UPLOAD_DIR = __DIR__ . '/../../public/uploads/products';
    private const MAX_SIZE = 3 * 1024 * 1024; // 3 MB
    private const MAX_WIDTH = 900;
    private const THUMB_WIDTH = 400;
    private const THUMB_PREFIX = 'thumb_';
    private const ALLOWED_TYPES = ['image/jpeg', 'image/png', 'image/webp'];
    private const ALLOWED_EXTENSIONS = ['jpg', 'jpeg', 'png', 'webp'];

    /**
     * Ensure upload directory exists
     */
    public static function ensureUploadDir(): bool
    {
        if (!is_dir(self::UPLOAD_DIR)) {
            return @mkdir(self::UPLOAD_DIR, 0755, true);
        }
        return true;
    }

    /**
     * Process an uploaded file
     * 
     * @param array $file - $_FILES['image'] entry
     * @param string|null $oldImagePath - path to old image to delete (optional)
     * @return string|null - path to saved image (relative to public/), or null if validation failed
     * @throws \RuntimeException - on validation/processing errors
     */
    public static function processUpload(array $file, ?string $oldImagePath = null): ?string
    {
        self::ensureUploadDir();

        // Handle upload errors
        if (!empty($file['error'])) {
            throw new \RuntimeException(self::getUploadErrorMessage($file['error']));
        }

        // Required fields
        if (empty($file['tmp_name']) || empty($file['name']) || empty($file['size'])) {
            throw new \RuntimeException('Upload failed: missing file information.');
        }

        $tmpFile = $file['tmp_name'];
        $originalName = $file['name'];
        $fileSize = (int)$file['size'];

        // Validate file size
        if ($fileSize > self::MAX_SIZE) {
            throw new \RuntimeException(sprintf(
                'File size %.2f MB exceeds maximum of %.2f MB.',
                $fileSize / 1024 / 1024,
                self::MAX_SIZE / 1024 / 1024
            ));
        }

        // Validate MIME type via finfo (not just extension)
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $tmpFile);
        finfo_close($finfo);

        if (!in_array($mimeType, self::ALLOWED_TYPES, true)) {
            throw new \RuntimeException(sprintf(
                'File type "%s" not allowed. Only JPEG, PNG, and WebP are accepted.',
                $mimeType
            ));
        }

        // Validate that it's actually an image using getimagesize
        $imageInfo = @getimagesize($tmpFile);
        if ($imageInfo === false) {
            throw new \RuntimeException('File is not a valid image.');
        }

        // Extract extension from original name (after validation)
        $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        if (!in_array($ext, self::ALLOWED_EXTENSIONS, true)) {
            throw new \RuntimeException(sprintf(
                'File extension ".%s" not allowed. Use .jpg, .png, or .webp',
                $ext
            ));
        }

        // Generate random filename
        $filename = bin2hex(random_bytes(16)) . '.' . $ext;
        $filepath = self::UPLOAD_DIR . '/' . $filename;

        // Check if GD is enabled
        if (!extension_loaded('gd')) {
            throw new \RuntimeException(
                'Image processing unavailable. Please enable extension=gd in php.ini and restart Apache.'
            );
        }

        // Load and process the image
        try {
            // Create image resource based on type
            $image = match ($mimeType) {
                'image/jpeg' => imagecreatefromjpeg($tmpFile),
                'image/png' => imagecreatefrompng($tmpFile),
                'image/webp' => imagecreatefromwebp($tmpFile),
                default => null,
            };

            if (!$image) {
                throw new \RuntimeException('Failed to load image.');
            }

            $origWidth = imagesx($image);
            $origHeight = imagesy($image);

            // Scale to 900px max (keeping aspect ratio)
            $newDimensions = self::calculateDimensions($origWidth, $origHeight, self::MAX_WIDTH);
            $scaledImage = imagecreatetruecolor($newDimensions['width'], $newDimensions['height']);

            // Preserve transparency for PNG/WebP
            if ($mimeType === 'image/png' || $mimeType === 'image/webp') {
                imagecolortransparent($scaledImage, imagecolorallocatealpha($scaledImage, 0, 0, 0, 127));
                imagealphablending($scaledImage, false);
                imagesavealpha($scaledImage, true);
            }

            imagecopyresampled(
                $scaledImage, $image,
                0, 0, 0, 0,
                $newDimensions['width'], $newDimensions['height'],
                $origWidth, $origHeight
            );

            // Save full image
            self::saveImage($scaledImage, $filepath, $ext);
            imagedestroy($scaledImage);

            // Create and save thumbnail (400px)
            $thumbDimensions = self::calculateDimensions($newDimensions['width'], $newDimensions['height'], self::THUMB_WIDTH);
            $thumb = imagecreatetruecolor($thumbDimensions['width'], $thumbDimensions['height']);

            // Preserve transparency for thumbnail too
            if ($mimeType === 'image/png' || $mimeType === 'image/webp') {
                imagecolortransparent($thumb, imagecolorallocatealpha($thumb, 0, 0, 0, 127));
                imagealphablending($thumb, false);
                imagesavealpha($thumb, true);
            }

            imagecopyresampled(
                $thumb, $image,
                0, 0, 0, 0,
                $thumbDimensions['width'], $thumbDimensions['height'],
                $origWidth, $origHeight
            );

            $thumbPath = self::UPLOAD_DIR . '/' . self::THUMB_PREFIX . $filename;
            self::saveImage($thumb, $thumbPath, $ext);
            imagedestroy($thumb);
            imagedestroy($image);

        } catch (\Throwable $e) {
            throw new \RuntimeException('Image processing failed: ' . $e->getMessage());
        }

        // Delete old image if provided
        if ($oldImagePath) {
            self::deleteImage($oldImagePath);
        }

        // Return relative path from public/
        return 'uploads/products/' . $filename;
    }

    /**
     * Delete an image and its thumbnail
     * 
     * @param string $imagePath - relative path from public/ (e.g., 'uploads/products/abc123.jpg')
     */
    public static function deleteImage(string $imagePath): void
    {
        $fullPath = __DIR__ . '/../../public/' . ltrim($imagePath, '/');
        $thumbPath = dirname($fullPath) . '/' . self::THUMB_PREFIX . basename($fullPath);

        if (file_exists($fullPath)) {
            @unlink($fullPath);
        }

        if (file_exists($thumbPath)) {
            @unlink($thumbPath);
        }
    }

    /**
     * Get user-friendly upload error message
     */
    private static function getUploadErrorMessage(int $code): string
    {
        return match ($code) {
            UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'File is too large.',
            UPLOAD_ERR_PARTIAL => 'File upload was incomplete. Please try again.',
            UPLOAD_ERR_NO_FILE => 'No file was uploaded.',
            UPLOAD_ERR_NO_TMP_DIR => 'Server error: upload directory unavailable.',
            UPLOAD_ERR_CANT_WRITE => 'Server error: cannot write file.',
            UPLOAD_ERR_EXTENSION => 'Server error: upload blocked by extension.',
            default => 'Unknown upload error.',
        };
    }

    /**
     * Calculate scaled dimensions keeping aspect ratio
     * 
     * @param int $origWidth
     * @param int $origHeight
     * @param int $maxSide - maximum width/height
     * @return array ['width' => int, 'height' => int]
     */
    private static function calculateDimensions(int $origWidth, int $origHeight, int $maxSide): array
    {
        if ($origWidth <= $maxSide && $origHeight <= $maxSide) {
            return ['width' => $origWidth, 'height' => $origHeight];
        }

        $ratio = $origWidth / $origHeight;

        if ($origWidth > $origHeight) {
            return [
                'width' => $maxSide,
                'height' => (int)($maxSide / $ratio),
            ];
        } else {
            return [
                'width' => (int)($maxSide * $ratio),
                'height' => $maxSide,
            ];
        }
    }

    /**
     * Save image resource to file based on extension
     */
    private static function saveImage($image, string $filepath, string $ext): void
    {
        $success = match ($ext) {
            'jpg', 'jpeg' => imagejpeg($image, $filepath, 82),
            'png' => imagepng($image, $filepath, 9),
            'webp' => imagewebp($image, $filepath, 82),
            default => false,
        };

        if (!$success) {
            throw new \RuntimeException('Failed to save image file.');
        }
    }
}
