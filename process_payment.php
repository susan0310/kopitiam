<?php
session_start();

// Simpan data payment ke session dengan AUTO APPROVE
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $_SESSION['payment_data'] = [
        'nama' => htmlspecialchars($_POST['nama']),
        'email' => htmlspecialchars($_POST['email']),
        'telefon' => htmlspecialchars($_POST['telefon']),
        'rujukan' => htmlspecialchars($_POST['rujukan']),
        'status' => 'approved', // AUTO APPROVE - terus approved!
        'payment_date' => date('Y-m-d H:i:s'),
        'approved_date' => date('Y-m-d H:i:s')
    ];
    
    // Redirect terus ke payment status (yang akan show approved)
    header('Location: payment_status.php');
    exit;
} else {
    // Jika bukan POST, redirect ke payment page
    header('Location: payment.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Processing - E-Sukan Kopitiam</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .processing-container {
            background: white;
            border-radius: 15px;
            padding: 3rem;
            text-align: center;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            max-width: 500px;
            width: 100%;
            animation: fadeInUp 0.6s ease-out;
        }
        
        .processing-icon {
            font-size: 4rem;
            margin-bottom: 1.5rem;
            animation: pulse 1.5s infinite;
        }
        
        .processing-title {
            color: #2c3e50;
            margin-bottom: 1rem;
            font-size: 1.8rem;
            font-weight: 700;
        }
        
        .processing-text {
            color: #666;
            line-height: 1.6;
            margin-bottom: 2rem;
            font-size: 1.1rem;
        }
        
        .loading-bar {
            width: 100%;
            height: 6px;
            background: #f0f0f0;
            border-radius: 3px;
            margin-bottom: 2rem;
            overflow: hidden;
        }
        
        .loading-progress {
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, #667eea, #764ba2);
            border-radius: 3px;
            animation: loading 2s ease-in-out;
        }
        
        .status-message {
            background: #e7f3ff;
            padding: 1rem;
            border-radius: 8px;
            border-left: 4px solid #1890ff;
            margin-bottom: 1.5rem;
        }
        
        .redirect-message {
            color: #666;
            font-size: 0.9rem;
            margin-top: 1rem;
        }
        
        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes pulse {
            0% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.1);
            }
            100% {
                transform: scale(1);
            }
        }
        
        @keyframes loading {
            0% {
                transform: translateX(-100%);
            }
            50% {
                transform: translateX(0);
            }
            100% {
                transform: translateX(100%);
            }
        }
        
        /* ENHANCED MOBILE RESPONSIVE DESIGN */
        @media (max-width: 768px) {
            body {
                padding: 15px;
                align-items: flex-start;
                padding-top: 2rem;
            }
            
            .processing-container {
                padding: 2rem 1.5rem;
                margin: 0;
                border-radius: 12px;
            }
            
            .processing-icon {
                font-size: 3rem;
                margin-bottom: 1rem;
            }
            
            .processing-title {
                font-size: 1.5rem;
                margin-bottom: 0.8rem;
            }
            
            .processing-text {
                font-size: 1rem;
                margin-bottom: 1.5rem;
            }
            
            .loading-bar {
                margin-bottom: 1.5rem;
            }
            
            .status-message {
                padding: 0.8rem;
                margin-bottom: 1rem;
                font-size: 0.95rem;
            }
            
            .redirect-message {
                font-size: 0.85rem;
            }
        }
        
        @media (max-width: 480px) {
            .processing-container {
                padding: 1.5rem 1rem;
                border-radius: 10px;
            }
            
            .processing-icon {
                font-size: 2.5rem;
            }
            
            .processing-title {
                font-size: 1.3rem;
            }
            
            .processing-text {
                font-size: 0.95rem;
            }
            
            .status-message {
                padding: 0.7rem;
                font-size: 0.9rem;
            }
        }
        
        /* Touch-friendly improvements */
        @media (max-width: 768px) {
            .processing-container {
                min-height: auto;
            }
        }
        
        /* Prevent horizontal scrolling */
        body {
            overflow-x: hidden;
        }
        
        /* Smooth transitions */
        * {
            transition: all 0.3s ease;
        }
    </style>
</head>
<body>
    <div class="processing-container">
        <div class="processing-icon">⏳</div>
        <h1 class="processing-title">Memproses Pembayaran</h1>
        <p class="processing-text">
            Sistem sedang memproses maklumat pembayaran anda. Sila tunggu sebentar...
        </p>
        
        <div class="loading-bar">
            <div class="loading-progress"></div>
        </div>
        
        <div class="status-message">
            <strong>Status:</strong> Menyimpan maklumat dan mengesahkan pembayaran...
        </div>
        
        <p class="redirect-message">
            Anda akan diarahkan ke halaman status pembayaran secara automatik.
        </p>
    </div>

    <script>
        // Mobile-specific enhancements
        document.addEventListener('DOMContentLoaded', function() {
            // Prevent zoom on double tap (iOS)
            let lastTouchEnd = 0;
            document.addEventListener('touchend', function(event) {
                const now = (new Date()).getTime();
                if (now - lastTouchEnd <= 300) {
                    event.preventDefault();
                }
                lastTouchEnd = now;
            }, false);
            
            // Add vibration feedback on mobile (if supported)
            if (navigator.vibrate && window.innerWidth <= 768) {
                navigator.vibrate(100);
            }
            
            // Optimize for mobile performance
            if (window.innerWidth <= 768) {
                // Reduce animations on low-powered devices
                document.documentElement.style.setProperty('--animation-speed', '0.5s');
            }
            
            // Simulate processing delay before redirect
            setTimeout(function() {
                // Add completion animation
                const processingIcon = document.querySelector('.processing-icon');
                const processingTitle = document.querySelector('.processing-title');
                const processingText = document.querySelector('.processing-text');
                const statusMessage = document.querySelector('.status-message');
                
                if (processingIcon && processingTitle && processingText && statusMessage) {
                    processingIcon.textContent = '✅';
                    processingIcon.style.animation = 'none';
                    processingIcon.style.transform = 'scale(1.2)';
                    processingTitle.textContent = 'Pembayaran Berjaya!';
                    processingText.textContent = 'Maklumat pembayaran anda telah berjaya disimpan dan disahkan.';
                    statusMessage.innerHTML = '<strong>Status:</strong> ✅ DISAHKAN - Pembayaran telah diluluskan!';
                    statusMessage.style.background = '#d4edda';
                    statusMessage.style.borderLeftColor = '#28a745';
                    statusMessage.style.color = '#155724';
                    
                    // Redirect after showing success
                    setTimeout(function() {
                        window.location.href = 'payment_status.php';
                    }, 1500);
                }
            }, 2000);
        });
    </script>
</body>
</html>