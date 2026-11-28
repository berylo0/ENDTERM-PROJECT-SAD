<?php
// Test CSS Loading
define('BASE_URL', 'http://localhost/ENDTERM_PROJECT_SAD/public');
?>
<!DOCTYPE html>
<html>
<head>
    <title>CSS Test</title>
    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <!-- App CSS -->
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/app.css">
</head>
<body>
    <style>
        body { background: #000 !important; color: #fff !important; }
    </style>
    
    <div style="padding: 40px; background: #000; color: #fff;">
        <h1 style="color: #FFD700;">CSS Loading Test</h1>
        <p>If you see yellow text above, CSS is loading correctly.</p>
        
        <div style="background: linear-gradient(135deg, #0a0a0a 0%, #1a1a1a 100%); border: 2px solid #FFD700; padding: 30px; margin-top: 20px; border-radius: 12px;">
            <h2 style="color: #FFD700;">Test Card</h2>
            <p style="color: #ccc;">This card tests the styling system.</p>
        </div>
        
        <button style="background: #FFD700; color: #000; padding: 12px 24px; border: none; border-radius: 8px; margin-top: 20px; font-weight: bold;">Test Button</button>
    </div>
</body>
</html>
