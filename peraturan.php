<?php 
$page_title = "Peraturan dan Garis Panduan";
include 'header.php'; 
?>

<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <style>
        :root {
            --primary: #2c3e50;
            --secondary: #3498db;
            --accent: #e74c3c;
            --light: #ecf0f1;
            --dark: #2c3e50;
            --success: #2ecc71;
        }
        
        .main-content {
            padding: 2rem 0;
            background: #f9f9f9;
            min-height: calc(100vh - 120px);
            max-width: 100%;
            overflow-x: hidden;
        }
        
        .page-title {
            text-align: center;
            margin-bottom: 2.5rem;
            color: var(--primary);
            position: relative;
            padding-bottom: 15px;
            font-size: 2.2rem;
            padding: 0 20px;
        }
        
        .page-title:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 4px;
            background: var(--secondary);
            border-radius: 2px;
        }
        
        .rules-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
            margin-bottom: 3rem;
            max-width: 1200px;
            margin-left: auto;
            margin-right: auto;
            padding: 0 20px;
        }
        
        .rule-card {
            background: white;
            border-radius: 10px;
            padding: 1.5rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            transition: transform 0.3s, box-shadow 0.3s;
            border-left: 4px solid var(--secondary);
        }
        
        .rule-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }
        
        .rule-number {
            display: inline-block;
            background: var(--secondary);
            color: white;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            text-align: center;
            line-height: 30px;
            margin-right: 10px;
            font-weight: bold;
        }
        
        .rule-text {
            margin-top: 10px;
            line-height: 1.6;
            color: #555;
        }
        
        .community-section {
            background: var(--light);
            padding: 2rem;
            border-radius: 10px;
            margin: 2rem auto;
            text-align: center;
            max-width: 1200px;
            margin-left: auto;
            margin-right: auto;
            padding: 20px;
        }
        
        .community-title {
            color: var(--primary);
            margin-bottom: 1rem;
            font-size: 1.5rem;
        }
        
        .community-icons {
            display: flex;
            justify-content: center;
            gap: 2rem;
            margin-top: 1.5rem;
            flex-wrap: wrap;
        }
        
        .community-icon {
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        
        .icon-circle {
            width: 70px;
            height: 70px;
            background: var(--secondary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 10px;
            color: white;
            font-size: 1.8rem;
            transition: transform 0.3s ease;
        }
        
        .contact-section {
            background: var(--primary);
            color: white;
            padding: 2rem;
            border-radius: 10px;
            text-align: center;
            max-width: 1200px;
            margin: 2rem auto;
            margin-left: auto;
            margin-right: auto;
            padding: 20px;
        }
        
        .contact-title {
            margin-bottom: 1.5rem;
            font-size: 1.5rem;
        }
        
        .contact-info {
            display: flex;
            justify-content: center;
            gap: 2rem;
            flex-wrap: wrap;
        }
        
        .contact-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 15px;
            background: rgba(255,255,255,0.1);
            border-radius: 8px;
        }
        
        /* ENHANCED MOBILE RESPONSIVE DESIGN */
        @media (max-width: 768px) {
            .main-content {
                padding: 1rem 0;
            }
            
            .page-title {
                font-size: 1.8rem;
                margin-bottom: 2rem;
                padding: 0 15px;
            }
            
            .page-title:after {
                width: 80px;
                height: 3px;
            }
            
            .rules-container {
                grid-template-columns: 1fr;
                gap: 1rem;
                padding: 0 15px;
                margin-bottom: 2rem;
            }
            
            .rule-card {
                padding: 1.2rem;
                margin: 0 5px;
            }
            
            .rule-number {
                width: 28px;
                height: 28px;
                line-height: 28px;
                font-size: 0.9rem;
            }
            
            .rule-text {
                font-size: 0.95rem;
                line-height: 1.5;
            }
            
            .community-section {
                padding: 1.5rem;
                margin: 1.5rem 15px;
            }
            
            .community-title {
                font-size: 1.3rem;
            }
            
            .community-icons {
                gap: 1rem;
                margin-top: 1rem;
            }
            
            .icon-circle {
                width: 60px;
                height: 60px;
                font-size: 1.5rem;
            }
            
            .contact-section {
                padding: 1.5rem;
                margin: 1.5rem 15px;
            }
            
            .contact-title {
                font-size: 1.3rem;
            }
            
            .contact-info {
                flex-direction: column;
                gap: 1rem;
            }
            
            .contact-item {
                padding: 12px 15px;
                justify-content: center;
            }
        }
        
        @media (max-width: 480px) {
            .page-title {
                font-size: 1.6rem;
                padding: 0 10px;
            }
            
            .rules-container {
                padding: 0 10px;
                gap: 0.8rem;
            }
            
            .rule-card {
                padding: 1rem;
            }
            
            .community-section,
            .contact-section {
                margin: 1rem 10px;
                padding: 1.2rem;
            }
            
            .community-icons {
                gap: 0.8rem;
            }
            
            .icon-circle {
                width: 55px;
                height: 55px;
                font-size: 1.3rem;
            }
            
            .contact-item {
                padding: 10px 12px;
                font-size: 0.9rem;
            }
        }
        
        /* Touch-friendly improvements for mobile */
        @media (max-width: 768px) {
            .rule-card {
                min-height: 44px; /* Minimum touch target */
                cursor: pointer;
                transition: transform 0.2s ease, box-shadow 0.2s ease;
            }
            
            .icon-circle {
                cursor: pointer;
            }
            
            .contact-item {
                min-height: 44px;
            }
        }
        
        /* Mobile animations */
        @media (max-width: 768px) {
            .rule-card:active {
                transform: scale(0.98);
                box-shadow: 0 3px 10px rgba(0,0,0,0.1);
            }
            
            .icon-circle:active {
                transform: scale(0.9);
            }
        }
        
        /* Prevent horizontal scrolling */
        body {
            overflow-x: hidden;
        }
    </style>
</head>
<body>
    <div class="main-content">
        <h1 class="page-title">Peraturan dan Garis Panduan</h1>
        
        <div class="rules-container">
            <div class="rule-card">
                <div>
                    <span class="rule-number">1</span>
                    <strong>Hormati Setiap Ahli</strong>
                </div>
                <p class="rule-text">Hormati setiap ahli komuniti seperti kita menghormati pelanggan di kopitiam.</p>
            </div>
            
            <div class="rule-card">
                <div>
                    <span class="rule-number">2</span>
                    <strong>Gunakan Bahasa Sopan</strong>
                </div>
                <p class="rule-text">Elakkan bahasa kesat, lucah atau provokatif semasa bersembang dan bermain.</p>
            </div>
            
            <div class="rule-card">
                <div>
                    <span class="rule-number">3</span>
                    <strong>Elakkan Spam</strong>
                </div>
                <p class="rule-text">Tidak dibenarkan menyebarkan iklan, spam atau pautan meragukan tanpa kebenaran.</p>
            </div>
            
            <div class="rule-card">
                <div>
                    <span class="rule-number">4</span>
                    <strong>Suasana Mesra</strong>
                </div>
                <p class="rule-text">Pastikan suasana kekal mesra dan inklusif untuk semua pemain, sama ada baru atau berpengalaman.</p>
            </div>
            
            <div class="rule-card">
                <div>
                    <span class="rule-number">5</span>
                    <strong>Saling Hormat</strong>
                </div>
                <p class="rule-text">Saling mengalah dalam perbincangan, pertandingan, dan aktiviti komuniti.</p>
            </div>
            
            <div class="rule-card">
                <div>
                    <span class="rule-number">6</span>
                    <strong>Laporkan Masalah</strong>
                </div>
                <p class="rule-text">Laporkan sebarang tingkah laku yang melanggar garis panduan kepada moderator.</p>
            </div>
        </div>
    </div>

    <script>
        // Mobile-specific enhancements
        document.addEventListener('DOMContentLoaded', function() {
            // Add touch effects for mobile
            const ruleCards = document.querySelectorAll('.rule-card');
            const iconCircles = document.querySelectorAll('.icon-circle');
            
            // Touch feedback for rule cards
            ruleCards.forEach(card => {
                card.addEventListener('touchstart', function() {
                    this.style.transform = 'scale(0.98)';
                    this.style.boxShadow = '0 3px 10px rgba(0,0,0,0.1)';
                });
                
                card.addEventListener('touchend', function() {
                    this.style.transform = 'scale(1)';
                    this.style.boxShadow = '0 5px 15px rgba(0,0,0,0.05)';
                });
            });
            
            // Touch feedback for icons
            iconCircles.forEach(icon => {
                icon.addEventListener('touchstart', function() {
                    this.style.transform = 'scale(0.9)';
                });
                
                icon.addEventListener('touchend', function() {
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
            
            // Optimize performance on mobile
            if (window.innerWidth <= 768) {
                // Reduce animations on low-powered devices
                document.documentElement.style.setProperty('--transition-speed', '0.2s');
            }
        });
    </script>
</body>
</html>