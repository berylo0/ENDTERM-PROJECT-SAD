/**
 * Image Upload Handler
 * 
 * Client-side validation and preview for product image uploads
 * - Drag & drop support
 * - File type validation (image/* only)
 * - File size check (max 3MB)
 * - Live preview on select
 * - Replace/Remove actions
 */

document.addEventListener('DOMContentLoaded', function() {
  const dropzone = document.getElementById('imageDropzone');
  const fileInput = document.getElementById('imageInput');
  const preview = document.getElementById('imagePreview');
  const previewImg = document.getElementById('previewImage');
  const fileInfo = document.getElementById('fileInfo');
  const browseBtn = document.getElementById('browseBtnLabel');
  const replaceBtn = document.getElementById('replaceBtn');
  const removeBtn = document.getElementById('removeBtn');
  const removeCheckbox = document.getElementById('removeImage');

  if (!dropzone || !fileInput) return;

  const MAX_SIZE = 3 * 1024 * 1024; // 3MB
  const ALLOWED_TYPES = ['image/jpeg', 'image/png', 'image/webp'];

  /**
   * Validate file and show preview
   */
  function handleFile(file) {
    // Reset errors
    clearError();

    // Check file type
    if (!ALLOWED_TYPES.includes(file.type)) {
      showError(`File type "${file.type}" not allowed. Use JPEG, PNG, or WebP.`);
      return;
    }

    // Check file size
    if (file.size > MAX_SIZE) {
      const sizeMB = (file.size / 1024 / 1024).toFixed(2);
      showError(`File size ${sizeMB}MB exceeds 3MB limit.`);
      return;
    }

    // Show preview
    const reader = new FileReader();
    reader.onload = function(e) {
      previewImg.src = e.target.result;
      previewImg.style.display = 'block';
      
      const sizeMB = (file.size / 1024 / 1024).toFixed(2);
      fileInfo.textContent = `${file.name} (${sizeMB}MB)`;
      fileInfo.style.display = 'block';
      
      // Show action buttons
      replaceBtn.style.display = 'inline-block';
      removeBtn.style.display = 'inline-block';
      browseBtn.textContent = 'Replace photo';
      
      // Clear remove checkbox when new file selected
      removeCheckbox.checked = false;
    };
    reader.readAsDataURL(file);
  }

  /**
   * File input change handler
   */
  fileInput.addEventListener('change', function(e) {
    if (this.files.length > 0) {
      handleFile(this.files[0]);
    }
  });

  /**
   * Drag and drop handlers
   */
  dropzone.addEventListener('dragover', function(e) {
    e.preventDefault();
    this.classList.add('dragover');
  });

  dropzone.addEventListener('dragleave', function() {
    this.classList.remove('dragover');
  });

  dropzone.addEventListener('drop', function(e) {
    e.preventDefault();
    this.classList.remove('dragover');
    
    const files = e.dataTransfer.files;
    if (files.length > 0) {
      fileInput.files = files;
      handleFile(files[0]);
    }
  });

  /**
   * Replace button - click file input
   */
  if (replaceBtn) {
    replaceBtn.addEventListener('click', function(e) {
      e.preventDefault();
      fileInput.click();
    });
  }

  /**
   * Remove button - clear preview and set checkbox
   */
  if (removeBtn) {
    removeBtn.addEventListener('click', function(e) {
      e.preventDefault();
      previewImg.style.display = 'none';
      fileInfo.style.display = 'none';
      replaceBtn.style.display = 'none';
      removeBtn.style.display = 'none';
      browseBtn.textContent = 'Choose photo';
      fileInput.value = '';
      removeCheckbox.checked = true;
      clearError();
    });
  }

  /**
   * Show error message
   */
  function showError(message) {
    clearError();
    const errorEl = document.createElement('div');
    errorEl.className = 'image-error';
    errorEl.textContent = message;
    dropzone.parentNode.insertBefore(errorEl, dropzone.nextSibling);
  }

  /**
   * Clear error message
   */
  function clearError() {
    const existing = dropzone.parentNode.querySelector('.image-error');
    if (existing) {
      existing.remove();
    }
  }

  /**
   * On form submit, prevent file input if remove checkbox is checked
   */
  const form = fileInput.closest('form');
  if (form) {
    form.addEventListener('submit', function(e) {
      if (removeCheckbox.checked) {
        // User is removing the image, clear the file input
        fileInput.value = '';
      }
    });
  }
});
