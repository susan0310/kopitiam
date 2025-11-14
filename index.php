<?php 
$page_title = "Laman Utama";
include 'header.php'; 
?>

<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <style>
        /* Animasi dan gaya tambahan */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .hero-section {
            padding: 4rem 2rem;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: black;
            border-radius: 15px;
            margin-bottom: 2rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            position: relative;
            overflow: hidden;
        }
        
        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="rgba(255,255,255,0.1)" d="M0,96L48,112C96,128,192,160,288,160C384,160,480,128,576,112C672,96,768,96,864,112C960,128,1056,160,1152,160C1248,160,1344,128,1392,112L1440,96L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path></svg>');
            background-size: cover;
            opacity: 0.3;
        }
        
        .hero-content {
            position: relative;
            z-index: 2;
            animation: fadeInUp 1s ease-out;
        }
        
        .logo-container {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 3rem;
            margin-bottom: 2rem;
            flex-wrap: wrap;
        }
        
        .logo {
            height: 120px;
            width: auto;
            border-radius: 15px;
            border: 3px solid white;
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .logo:hover {
            transform: scale(1.05);
            box-shadow: 0 8px 20px rgba(0,0,0,0.4);
        }
        
        .main-title {
            font-size: 4rem;
            margin: 0;
            font-weight: 800;
            text-shadow: 3px 3px 6px rgba(0,0,0,0.3);
            background: linear-gradient(45deg, #fff, #f0f0f0);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .description {
            text-align: center;
            max-width: 800px;
            margin: 0 auto 2rem auto;
            font-size: 1.2rem;
            line-height: 1.7;
            padding: 1.5rem;
            background: rgba(255,255,255,0.1);
            border-radius: 10px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.2);
            color: black;
        }
        
        .description p {
            color: black;
            margin: 0;
        }
        
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-top: 2rem;
        }
        
        .feature-card {
            background: rgba(255,255,255,0.15);
            padding: 1.5rem;
            border-radius: 10px;
            text-align: center;
            backdrop-filter: blur(5px);
            border: 1px solid rgba(255,255,255,0.2);
            transition: transform 0.3s ease, background 0.3s ease;
            color: black;
        }
        
        .feature-card:hover {
            transform: translateY(-5px);
            background: rgba(255,255,255,0.25);
        }
        
        .feature-card h3 {
            color: black;
            margin-bottom: 0.5rem;
        }
        
        .feature-card p {
            color: black;
            margin: 0;
        }
        
        .feature-icon {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }
        
        .cta-button {
            display: inline-block;
            padding: 12px 30px;
            background: linear-gradient(45deg, #ff6b6b, #ff8e53);
            color: white;
            text-decoration: none;
            border-radius: 50px;
            font-weight: bold;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(255,107,107,0.3);
            border: none;
            cursor: pointer;
        }
        
        .cta-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 7px 20px rgba(255,107,107,0.4);
            color: white;
        }
        
        /* ENHANCED MOBILE RESPONSIVE DESIGN */
        @media (max-width: 768px) {
            .hero-section {
                padding: 2rem 1rem;
                margin: 0.5rem;
                border-radius: 10px;
            }
            
            .logo-container {
                gap: 1rem;
                margin-bottom: 1.5rem;
                flex-direction: column;
            }
            
            .main-title {
                font-size: 2.2rem;
                text-align: center;
                order: -1; /* Letak title di atas */
            }
            
            .logo {
                height: 80px;
                max-width: 100%;
            }
            
            .description {
                padding: 1rem;
                font-size: 1rem;
                line-height: 1.6;
                margin: 0 auto 1.5rem auto;
            }
            
            .features-grid {
                grid-template-columns: 1fr;
                gap: 1rem;
                margin-top: 1.5rem;
            }
            
            .feature-card {
                padding: 1.2rem;
                margin: 0.5rem;
            }
            
            .feature-icon {
                font-size: 2rem;
            }
            
            .cta-button {
                width: 100%;
                max-width: 300px;
                text-align: center;
                padding: 15px 25px;
                font-size: 1.1rem;
            }
        }
        
        @media (max-width: 480px) {
            .hero-section {
                padding: 1.5rem 0.8rem;
            }
            
            .main-title {
                font-size: 1.8rem;
            }
            
            .logo {
                height: 70px;
            }
            
            .description {
                font-size: 0.95rem;
                padding: 0.8rem;
            }
            
            .feature-card {
                padding: 1rem;
            }
            
            .logo-container {
                gap: 0.8rem;
            }
        }
        
        /* Touch-friendly improvements for mobile */
        @media (max-width: 768px) {
            .cta-button,
            .feature-card,
            .logo {
                min-height: 44px; /* Minimum touch target size */
            }
            
            .feature-card {
                cursor: pointer;
            }
        }
        
        /* Prevent horizontal scrolling on mobile */
        body {
            overflow-x: hidden;
            max-width: 100%;
        }
        
        .main-content {
            max-width: 100%;
            overflow-x: hidden;
        }
    </style>
</head>
<body>
    <div class="main-content">
        <div class="hero-section">
            <div class="hero-content">
                <!-- Logo dan Tajuk dalam 1 Baris -->
                <div class="logo-container">
                    <!-- Logo Kopitiam -->
                    <img src="image/logo_kopitiam.jpg" alt="Logo Kopitiam" class="logo">

                    <!-- Tajuk Besar - E-SUKAN -->
                    <h1 class="main-title">
                        E-SUKAN KOPITIAM
                    </h1>

                    <!-- Logo MLBB -->
                    <img src="image/logo_mlbb.jpg" alt="Logo MLBB" class="logo">
                </div>

                <!-- Deskripsi dengan teks hitam -->
                <div class="description">
                    <p>
                        Selamat Datang ke E-Sukan Kopitiam - Destinasi Utama Peminat Mobile Legends! Sebagai platform komuniti gaming terkemuka, kami menganjurkan pertandingan eksklusif, menyediakan ruang perkongsian strategi, dan mempertemukan pemain dari seluruh Malaysia dalam semangat esukan yang sebenar.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Mobile-specific enhancements
        document.addEventListener('DOMContentLoaded', function() {
            // Add touch effects for mobile
            const touchElements = document.querySelectorAll('.feature-card, .cta-button');
            
            touchElements.forEach(element => {
                element.addEventListener('touchstart', function() {
                    this.style.transform = 'scale(0.98)';
                });
                
                element.addEventListener('touchend', function() {
                    this.style.transform = 'scale(1)';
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
        });
    </script>
</body>
</html>