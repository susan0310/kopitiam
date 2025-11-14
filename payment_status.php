<?php
session_start();
$page_title = "Status Bayaran";


$payment_data = $_SESSION['payment_data'] ?? null;
?>

<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <style>
        .main-content {
            max-width: 100%;
            overflow-x: hidden;
            padding: 1rem;
            background: #f9f9f9;
            min-height: calc(100vh - 120px);
        }
        
        .page-title {
            text-align: center;
            font-size: 2.2rem;
            color: #2c3e50;
            margin-bottom: 2rem;
            font-weight: 700;
            padding: 0 15px;
        }
        
        .status-container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            text-align: center;
        }
        
        .status-success {
            color: #155724;
            background: #d4edda;
            padding: 1.5rem;
            border-radius: 8px;
            border: 1px solid #c3e6cb;
            margin-bottom: 1rem;
        }
        
        .status-error {
            color: #721c24;
            background: #f8d7da;
            padding: 1.5rem;
            border-radius: 8px;
            border: 1px solid #f5c6cb;
            margin-bottom: 1rem;
        }
        
        .status-title {
            margin-top: 0;
            margin-bottom: 1rem;
            font-size: 1.5rem;
        }
        
        .status-details {
            text-align: left;
            background: rgba(255,255,255,0.5);
            padding: 1rem;
            border-radius: 5px;
            margin: 1rem 0;
        }
        
        .status-detail-item {
            margin-bottom: 0.5rem;
            padding: 0.3rem 0;
        }
        
        .action-button {
            display: inline-block;
            background: #28a745;
            color: white;
            padding: 1rem 2rem;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 1rem;
            font-weight: bold;
            transition: all 0.3s ease;
            min-height: 44px; /* Touch friendly */
            border: none;
            cursor: pointer;
            font-size: 1rem;
        }
        
        .action-button.payment {
            background: #667eea;
        }
        
        .action-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
        }
        
        .success-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
            animation: bounce 1s ease;
        }
        
        .error-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
        }
        
        /* Animations */
        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% {
                transform: translateY(0);
            }
            40% {
                transform: translateY(-10px);
            }
            60% {
                transform: translateY(-5px);
            }
        }
        
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .status-container {
            animation: fadeIn 0.6s ease-out;
        }
        
        /* ENHANCED MOBILE RESPONSIVE DESIGN */
        @media (max-width: 768px) {
            .main-content {
                padding: 0.5rem;
            }
            
            .page-title {
                font-size: 1.8rem;
                padding: 0 10px;
                margin-bottom: 1.5rem;
            }
            
            .status-container {
                padding: 1.5rem;
                margin: 0 10px;
                border-radius: 8px;
            }
            
            .status-success,
            .status-error {
                padding: 1.2rem;
                margin-bottom: 0.8rem;
            }
            
            .status-title {
                font-size: 1.3rem;
                margin-bottom: 0.8rem;
            }
            
            .status-details {
                padding: 0.8rem;
                margin: 0.8rem 0;
            }
            
            .success-icon,
            .error-icon {
                font-size: 2.5rem;
                margin-bottom: 0.8rem;
            }
            
            .action-button {
                padding: 0.8rem 1.5rem;
                font-size: 0.95rem;
                width: 100%;
                max-width: 250px;
            }
        }
        
        @media (max-width: 480px) {
            .page-title {
                font-size: 1.6rem;
            }
            
            .status-container {
                padding: 1.2rem;
                margin: 0 5px;
                border-radius: 6px;
            }
            
            .status-success,
            .status-error {
                padding: 1rem;
            }
            
            .status-title {
                font-size: 1.2rem;
            }
            
            .status-details {
                padding: 0.7rem;
                font-size: 0.9rem;
            }
            
            .status-detail-item {
                font-size: 0.9rem;
            }
            
            .success-icon,
            .error-icon {
                font-size: 2rem;
            }
            
            .action-button {
                padding: 0.7rem 1.2rem;
                font-size: 0.9rem;
            }
        }
        
        /* Touch-friendly improvements */
        @media (max-width: 768px) {
            .action-button {
                min-height: 44px; /* Minimum touch target */
                display: flex;
                align-items: center;
                justify-content: center;
            }
            
            .status-container,
            .status-success,
            .status-error {
                cursor: default;
            }
        }
        
        /* Mobile animations */
        @media (max-width: 768px) {
            .action-button:active {
                transform: scale(0.98);
            }
            
            @keyframes bounce {
                0%, 20%, 50%, 80%, 100% {
                    transform: translateY(0);
                }
                40% {
                    transform: translateY(-5px);
                }
                60% {
                    transform: translateY(-3px);
                }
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
    <div class="main-content">
        <h1 class="page-title">Status Bayaran</h1>
        
        <div class="status-container">
            
            <?php if ($payment_data && $payment_data['status'] === 'approved'): ?>
                <div class="status-success">
                    <div class="success-icon">✅</div>
                    <h3 class="status-title">Bayaran Disahkan!</h3>
                    <p style="margin-bottom: 1rem;">Tahniah! Bayaran anda telah disahkan secara automatik.</p>
                    
                    <div class="status-details">
                        <div class="status-detail-item">
                            <strong>Nama:</strong> <?php echo $payment_data['nama']; ?>
                        </div>
                        <div class="status-detail-item">
                            <strong>Email:</strong> <?php echo $payment_data['email']; ?>
                        </div>
                        <div class="status-detail-item">
                            <strong>Telefon:</strong> <?php echo $payment_data['telefon']; ?>
                        </div>
                        <div class="status-detail-item">
                            <strong>No. Rujukan:</strong> <?php echo $payment_data['rujukan']; ?>
                        </div>
                        <div class="status-detail-item">
                            <strong>Tarikh Disahkan:</strong> <?php echo date('d/m/Y H:i:s', strtotime($payment_data['approved_date'])); ?>
                        </div>
                    </div>
                    
                    <a href="pendaftaran.php" class="action-button">
                        📝 Teruskan ke Pendaftaran
                    </a>
                </div>
                
            <?php else: ?>
                <div class="status-error">
                    <div class="error-icon">❌</div>
                    <h3 class="status-title">Tiada Data Bayaran</h3>
                    <p style="margin-bottom: 1rem;">Sila buat bayaran dan hantar maklumat terlebih dahulu.</p>
                    
                    <a href="payment.php" class="action-button payment">
                        💳 Hantar Maklumat Bayaran
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        // Mobile-specific enhancements
        document.addEventListener('DOMContentLoaded', function() {
            // Add touch effects for mobile
            const actionButtons = document.querySelectorAll('.action-button');
            
            actionButtons.forEach(button => {
                button.addEventListener('touchstart', function() {
                    this.style.transform = 'scale(0.98)';
                });
                
                button.addEventListener('touchend', function() {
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
            
            // Auto-scroll to top on mobile for better UX
            if (window.innerWidth <= 768) {
                window.scrollTo(0, 0);
            }
            
            // Add vibration feedback for success status on mobile
            if (navigator.vibrate && window.innerWidth <= 768) {
                <?php if ($payment_data && $payment_data['status'] === 'approved'): ?>
                    navigator.vibrate([100, 50, 100]);
                <?php endif; ?>
            }
        });
    </script>
</body>
</html>