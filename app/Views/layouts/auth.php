<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - <?= defined('APP_NAME') ? htmlspecialchars(APP_NAME, ENT_QUOTES, 'UTF-8') : 'POS System' ?></title>
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
        crossorigin="anonymous"
    >
    <link rel="stylesheet" href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>/css/app.css">
    <style>
        .login-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #000000;
            background-image: 
                linear-gradient(45deg, transparent 24%, rgba(255, 215, 0, 0.03) 25%, rgba(255, 215, 0, 0.03) 26%, transparent 27%, transparent 74%, rgba(255, 215, 0, 0.03) 75%, rgba(255, 215, 0, 0.03) 76%, transparent 77%, transparent),
                linear-gradient(45deg, transparent 24%, rgba(255, 215, 0, 0.03) 25%, rgba(255, 215, 0, 0.03) 26%, transparent 27%, transparent 74%, rgba(255, 215, 0, 0.03) 75%, rgba(255, 215, 0, 0.03) 76%, transparent 77%, transparent);
            background-size: 50px 50px;
            background-position: 0 0, 25px 25px;
            position: relative;
            overflow: hidden;
        }
        
        .login-container::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255, 215, 0, 0.1) 0%, transparent 70%);
            animation: rotate 30s linear infinite;
        }
        
        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        
        .login-card {
            background: linear-gradient(135deg, #0a0a0a 0%, #1a1a1a 100%);
            border: 3px solid #FFD700;
            border-radius: 16px;
            padding: 50px;
            width: 100%;
            max-width: 480px;
            box-shadow: 0 0 40px rgba(255, 215, 0, 0.4), 0 20px 60px rgba(0, 0, 0, 0.8);
            position: relative;
            z-index: 1;
            animation: slideUp 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        
        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .login-logo {
            font-size: 72px;
            text-align: center;
            margin-bottom: 20px;
            animation: pulse 2s ease-in-out infinite;
        }
        
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }
        
        .login-title {
            font-size: 32px;
            font-weight: 900;
            color: #FFD700;
            text-align: center;
            text-transform: uppercase;
            letter-spacing: 3px;
            margin-bottom: 10px;
            text-shadow: 0 0 20px rgba(255, 215, 0, 0.6);
        }
        
        .login-subtitle {
            font-size: 14px;
            color: #666666;
            text-align: center;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 40px;
        }
        
        .login-form .form-label {
            color: #FFD700;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 12px;
            letter-spacing: 1px;
            margin-bottom: 10px;
        }
        
        .login-form .form-control {
            background: #000000;
            border: 2px solid #333333;
            color: #ffffff;
            padding: 14px 18px;
            font-size: 15px;
            border-radius: 8px;
            transition: all 0.3s;
        }
        
        .login-form .form-control:focus {
            background: #000000;
            border-color: #FFD700;
            box-shadow: 0 0 20px rgba(255, 215, 0, 0.3);
            color: #ffffff;
        }
        
        .login-form .form-control::placeholder {
            color: #666666;
        }
        
        .login-btn {
            background: #FFD700;
            color: #000000;
            border: 3px solid #FFD700;
            padding: 16px;
            font-size: 16px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 2px;
            border-radius: 10px;
            width: 100%;
            margin-top: 30px;
            transition: all 0.3s;
            position: relative;
            overflow: hidden;
        }
        
        .login-btn::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.3);
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }
        
        .login-btn:hover::before {
            width: 400px;
            height: 400px;
        }
        
        .login-btn:hover {
            background: #FFC700;
            border-color: #FFC700;
            box-shadow: 0 0 30px rgba(255, 215, 0, 0.6);
            transform: translateY(-3px);
        }
        
        .alert {
            background: rgba(255, 68, 68, 0.1);
            border: 2px solid #FF4444;
            color: #FF4444;
            border-radius: 8px;
            padding: 16px;
            margin-bottom: 25px;
            font-weight: 600;
            text-align: center;
            animation: shake 0.5s;
        }
        
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-10px); }
            75% { transform: translateX(10px); }
        }
        
        .input-icon {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #FFD700;
            pointer-events: none;
        }
        
        .form-group {
            position: relative;
            margin-bottom: 25px;
        }
        
        .footer-links {
            text-align: center;
            margin-top: 30px;
            padding-top: 25px;
            border-top: 1px solid #333333;
        }
        
        .footer-link {
            color: #666666;
            text-decoration: none;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: color 0.3s;
        }
        
        .footer-link:hover {
            color: #FFD700;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <div class="login-logo">🏍️</div>
            <h1 class="login-title"><?= defined('APP_NAME') ? htmlspecialchars(APP_NAME, ENT_QUOTES, 'UTF-8') : 'POS SYSTEM' ?></h1>
            <p class="login-subtitle">Motorcycle Parts Store</p>
            
            <?= $content ?>
            
            <div class="footer-links">
                <a href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>/" class="footer-link">← Back to Home</a>
            </div>
        </div>
    </div>

    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc4s9bIOgUxi8T/jzmE5sksLBpA4R6/X2DXj4p9ny/44"
        crossorigin="anonymous"
    ></script>
</body>
</html>
