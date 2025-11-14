<?php 
$page_title = "Tentang Kami";
include 'header.php'; 
?>

<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <style>
        .about-container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 40px 20px;
        }
        
        .about-hero {
            text-align: center;
            margin-bottom: 50px;
        }
        
        .page-title {
            font-size: 2.8rem;
            color: #2c3e50;
            margin-bottom: 15px;
            font-weight: 700;
        }
        
        .hero-description {
            font-size: 1.2rem;
            color: #7f8c8d;
            max-width: 600px;
            margin: 0 auto;
            line-height: 1.6;
        }
        
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
            margin-bottom: 50px;
        }
        
        .feature-card {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            text-align: center;
            transition: transform 0.3s ease;
        }
        
        .feature-card:hover {
            transform: translateY(-5px);
        }
        
        .feature-icon {
            font-size: 2.5rem;
            margin-bottom: 20px;
        }
        
        .feature-title {
            font-size: 1.3rem;
            color: #2c3e50;
            margin-bottom: 15px;
            font-weight: 600;
        }
        
        .feature-text {
            color: #666;
            line-height: 1.6;
        }
        
        .mission-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 50px 40px;
            border-radius: 15px;
            margin-bottom: 50px;
            text-align: center;
        }
        
        .mission-title {
            font-size: 2rem;
            margin-bottom: 25px;
            font-weight: 600;
        }
        
        .mission-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            text-align: left;
        }
        
        .mission-item {
            background: rgba(255,255,255,0.1);
            padding: 25px;
            border-radius: 10px;
            backdrop-filter: blur(10px);
        }
        
        .mission-item h3 {
            font-size: 1.3rem;
            margin-bottom: 15px;
            color: #fff;
        }
        
        .mission-item p {
            line-height: 1.6;
            opacity: 0.9;
        }
        
        .stats-section {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 50px;
        }
        
        .stat-item {
            text-align: center;
            padding: 20px;
        }
        
        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            color: #667eea;
            margin-bottom: 10px;
        }
        
        .stat-label {
            color: #7f8c8d;
            font-size: 1rem;
            font-weight: 500;
        }
        
        /* ENHANCED MOBILE RESPONSIVE DESIGN */
        @media (max-width: 768px) {
            .about-container {
                padding: 20px 15px;
            }
            
            .page-title {
                font-size: 2.2rem;
            }
            
            .hero-description {
                font-size: 1.1rem;
                padding: 0 10px;
            }
            
            .features-grid {
                grid-template-columns: 1fr;
                gap: 20px;
                margin-bottom: 30px;
            }
            
            .feature-card {
                padding: 25px 20px;
                margin: 0 10px;
            }
            
            .feature-icon {
                font-size: 2rem;
                margin-bottom: 15px;
            }
            
            .feature-title {
                font-size: 1.2rem;
            }
            
            .feature-text {
                font-size: 0.95rem;
            }
            
            .mission-section {
                padding: 30px 20px;
                margin: 0 10px 30px 10px;
                border-radius: 10px;
            }
            
            .mission-title {
                font-size: 1.6rem;
                margin-bottom: 20px;
            }
            
            .mission-content {
                grid-template-columns: 1fr;
                gap: 20px;
            }
            
            .mission-item {
                padding: 20px;
            }
            
            .mission-item h3 {
                font-size: 1.2rem;
            }
            
            .stats-section {
                grid-template-columns: repeat(2, 1fr);
                gap: 15px;
                margin-bottom: 30px;
            }
            
            .stat-item {
                padding: 15px 10px;
            }
            
            .stat-number {
                font-size: 2rem;
            }
            
            .stat-label {
                font-size: 0.9rem;
            }
        }
        
        @media (max-width: 480px) {
            .about-container {
                padding: 15px 10px;
            }
            
            .page-title {
                font-size: 1.8rem;
            }
            
            .hero-description {
                font-size: 1rem;
            }
            
            .feature-card {
                padding: 20px 15px;
                margin: 0 5px;
            }
            
            .mission-section {
                padding: 25px 15px;
                margin: 0 5px 25px 5px;
            }
            
            .mission-item {
                padding: 15px;
            }
            
            .stats-section {
                grid-template-columns: 1fr;
                gap: 10px;
            }
            
            .stat-item {
                padding: 15px;
            }
        }
        
        /* Touch-friendly improvements for mobile */
        @media (max-width: 768px) {
            .feature-card {
                min-height: 44px; /* Minimum touch target */
                cursor: pointer;
            }
        }
        
        /* Prevent horizontal scrolling */
        body {
            overflow-x: hidden;
            max-width: 100%;
        }
        
        /* Smooth transitions for mobile */
        .feature-card {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
    </style>
</head>
<body>
    <div class="about-container">
        <div class="about-hero">
            <h1 class="page-title">Tentang Kami</h1>
            <p class="hero-description">
                Komuniti gaming yang menyatukan pemain dan peminat e-sukan dalam persekitaran yang mesra dan santai
            </p>
        </div>

        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">🎮</div>
                <h3 class="feature-title">Komuniti Gaming</h3>
                <p class="feature-text">
                    Platform untuk pemain dan peminat berkumpul, berinteraksi, dan berkongsi pengalaman dalam dunia e-sukan
                </p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">🤝</div>
                <h3 class="feature-title">Hubungan Sosial</h3>
                <p class="feature-text">
                    Membina jaringan antara individu dengan minat yang sama dalam permainan video dan e-sukan
                </p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">🚀</div>
                <h3 class="feature-title">Pembangunan</h3>
                <p class="feature-text">
                    Menyokong pertumbuhan bakat dan industri e-sukan tempatan melalui pelbagai inisiatif
                </p>
            </div>
        </div>
    </div>

    <script>
        // Mobile-specific enhancements
        document.addEventListener('DOMContentLoaded', function() {
            // Add touch effects for mobile
            const featureCards = document.querySelectorAll('.feature-card');
            
            featureCards.forEach(card => {
                card.addEventListener('touchstart', function() {
                    this.style.transform = 'scale(0.98)';
                    this.style.boxShadow = '0 3px 8px rgba(0,0,0,0.1)';
                });
                
                card.addEventListener('touchend', function() {
                    this.style.transform = 'scale(1)';
                    this.style.boxShadow = '0 5px 15px rgba(0,0,0,0.08)';
                });
            });
            
            // Prevent zoom on double tap (iOS)
            let lastTouchEnd = 0;
            document.addEventListener('touchend', function(event) {
                const now = (new Date()).getTime();
                if (now - lastTouchEnd <= 300) {
                    event.preventDefault();
                }
                lastTouchEnd = now;
            }, false);
            
            // Optimize performance on mobile
            if (window.innerWidth <= 768) {
                // Reduce animations on low-powered devices
                document.documentElement.style.setProperty('--transition-speed', '0.2s');
            }
        });
    </script>
</body>
</html>