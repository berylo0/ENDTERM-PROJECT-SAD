<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= defined('APP_NAME') ? htmlspecialchars(APP_NAME, ENT_QUOTES, 'UTF-8') : 'POS System' ?></title>
    
    <!-- Bootstrap 5 CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
          crossorigin="anonymous">
    
    <!-- App stylesheet -->
    <link rel="stylesheet" href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>/css/app.css">
    
    <style>
        /* Landing Page Styles */
        body {
            margin: 0;
            padding: 0;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        /* Hero Section */
        .landing-hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #000000;
            background-image: 
                radial-gradient(circle at 20% 50%, rgba(255, 215, 0, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(255, 215, 0, 0.1) 0%, transparent 50%),
                linear-gradient(45deg, transparent 24%, rgba(255, 215, 0, 0.03) 25%, rgba(255, 215, 0, 0.03) 26%, transparent 27%, transparent 74%, rgba(255, 215, 0, 0.03) 75%, rgba(255, 215, 0, 0.03) 76%, transparent 77%, transparent),
                linear-gradient(45deg, transparent 24%, rgba(255, 215, 0, 0.03) 25%, rgba(255, 215, 0, 0.03) 26%, transparent 27%, transparent 74%, rgba(255, 215, 0, 0.03) 75%, rgba(255, 215, 0, 0.03) 76%, transparent 77%, transparent);
            background-size: 100% 100%, 100% 100%, 50px 50px, 50px 50px;
            background-position: 0 0, 0 0, 0 0, 25px 25px;
            position: relative;
            overflow: hidden;
        }
        
        .landing-hero::before {
            content: '';
            position: absolute;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(255, 215, 0, 0.2) 0%, transparent 70%);
            top: -250px;
            right: -250px;
            animation: float 6s ease-in-out infinite;
        }
        
        .landing-hero::after {
            content: '';
            position: absolute;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(255, 215, 0, 0.15) 0%, transparent 70%);
            bottom: -200px;
            left: -200px;
            animation: float 8s ease-in-out infinite;
            animation-delay: 2s;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-30px); }
        }
        
        .hero-content {
            text-align: center;
            position: relative;
            z-index: 1;
            animation: fadeIn 1s ease-out;
        }
        
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .hero-logo {
            font-size: 120px;
            margin-bottom: 30px;
            animation: pulse 2s ease-in-out infinite;
        }
        
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }
        
        .hero-title {
            font-size: 56px;
            font-weight: 900;
            color: #FFD700;
            margin-bottom: 20px;
            text-transform: uppercase;
            letter-spacing: 3px;
            text-shadow: 0 0 30px rgba(255, 215, 0, 0.6);
            line-height: 1.2;
        }
        
        .hero-subtitle {
            font-size: 22px;
            color: #cccccc;
            margin-bottom: 50px;
            letter-spacing: 1px;
        }
        
        .hero-buttons {
            display: flex;
            gap: 20px;
            justify-content: center;
        }
        
        .hero-btn {
            padding: 20px 50px;
            font-size: 18px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 2px;
            border-radius: 10px;
            text-decoration: none;
            transition: all 0.3s;
            position: relative;
            overflow: hidden;
        }
        
        .hero-btn.primary {
            background: #FFD700;
            color: #000000;
            border: 3px solid #FFD700;
            box-shadow: 0 0 30px rgba(255, 215, 0, 0.4);
        }
        
        .hero-btn.primary:hover {
            background: #FFC700;
            box-shadow: 0 0 40px rgba(255, 215, 0, 0.6);
            transform: translateY(-5px);
        }
        
        /* Features Section */
        .features-section {
            padding: 100px 0;
            background: #000000;
        }
        
        .section-title {
            font-size: 42px;
            font-weight: 900;
            color: #FFD700;
            text-align: center;
            margin-bottom: 60px;
            text-transform: uppercase;
            letter-spacing: 2px;
            text-shadow: 0 0 20px rgba(255, 215, 0, 0.5);
        }
        
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 30px;
        }
        
        .feature-card {
            background: linear-gradient(135deg, #0a0a0a 0%, #1a1a1a 100%);
            border: 2px solid #333333;
            border-radius: 12px;
            padding: 40px;
            text-align: center;
            transition: all 0.3s;
        }
        
        .feature-card:hover {
            border-color: #FFD700;
            transform: translateY(-10px);
            box-shadow: 0 0 30px rgba(255, 215, 0, 0.3);
        }
        
        .feature-icon {
            font-size: 64px;
            margin-bottom: 20px;
        }
        
        .feature-card h3 {
            font-size: 24px;
            font-weight: 700;
            color: #ffffff;
            margin-bottom: 15px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .feature-card p {
            color: #999999;
            font-size: 15px;
            line-height: 1.6;
        }
        
        /* Categories Section */
        .categories-section {
            padding: 100px 0;
            background: linear-gradient(180deg, #000000 0%, #0a0a0a 100%);
        }
        
        .categories-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }
        
        .category-badge {
            background: linear-gradient(135deg, #0a0a0a 0%, #1a1a1a 100%);
            border: 2px solid #FFD700;
            border-radius: 50px;
            padding: 20px 30px;
            text-align: center;
            font-size: 16px;
            font-weight: 700;
            color: #FFD700;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s;
        }
        
        .category-badge:hover {
            background: rgba(255, 215, 0, 0.1);
            box-shadow: 0 0 25px rgba(255, 215, 0, 0.4);
            transform: scale(1.05);
        }
        
        /* CTA Section */
        .cta-section {
            padding: 100px 0;
            background: linear-gradient(135deg, #000000 0%, #1a1a1a 100%);
            text-align: center;
        }
        
        .cta-content h2 {
            font-size: 48px;
            font-weight: 900;
            color: #FFD700;
            margin-bottom: 20px;
            text-transform: uppercase;
            letter-spacing: 2px;
            text-shadow: 0 0 25px rgba(255, 215, 0, 0.5);
        }
        
        .cta-content p {
            font-size: 20px;
            color: #999999;
            margin-bottom: 40px;
        }
        
        .cta-btn {
            display: inline-block;
            padding: 22px 60px;
            font-size: 20px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 2px;
            background: #FFD700;
            color: #000000;
            border: 3px solid #FFD700;
            border-radius: 10px;
            text-decoration: none;
            transition: all 0.3s;
            box-shadow: 0 0 30px rgba(255, 215, 0, 0.4);
        }
        
        .cta-btn:hover {
            background: #FFC700;
            box-shadow: 0 0 40px rgba(255, 215, 0, 0.6);
            transform: translateY(-5px) scale(1.05);
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .hero-title {
                font-size: 36px;
            }
            
            .hero-subtitle {
                font-size: 16px;
            }
            
            .hero-btn {
                padding: 16px 32px;
                font-size: 14px;
            }
            
            .section-title {
                font-size: 32px;
            }
            
            .features-grid {
                grid-template-columns: 1fr;
            }
            
            .categories-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <?= $content ?>
    
    <!-- Bootstrap 5 Bundle (Popper included) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-YvpcrYf0tY3lHB60NNkmXc4s9bIOgUxi8T/jzmE5sksLBpA4R6/X2DXj4p9ny/44"
            crossorigin="anonymous"></script>
</body>
</html>
