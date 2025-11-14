<?php
ob_start();
session_start();

$page_title = "Pendaftaran dan Bayaran";

// === RESET JIKA FORM DAH DIHANTAR ===
if (isset($_SESSION['form_submitted']) && $_SESSION['form_submitted'] === true) {
    unset($_SESSION['payment_data']);
    unset($_SESSION['form_submitted']);
    ob_end_clean();
    echo "<script>window.location.href = 'pendaftaran.php';</script>";
    exit();
}

include 'header.php'; 

// === PAYMENT VERIFICATION CHECK ===
$payment_verified = false;
$payment_data = $_SESSION['payment_data'] ?? null;

if ($payment_data && $payment_data['status'] === 'approved') {
    $payment_verified = true;
}

// Process form submission HANYA JIKA payment verified
if ($_SERVER["REQUEST_METHOD"] == "POST" && $payment_verified) {
    $nama = htmlspecialchars($_POST['nama']);
    $telefon = htmlspecialchars($_POST['telefon']);
    $ahli = htmlspecialchars($_POST['ahli']);
    
    if ($ahli < 5) {
        $error_message = "Bilangan ahli mesti 5 orang atau lebih.";
    } else {
        // TAMPILKAN MESEJ KEJAYAAN SEBELUM RESET
        $show_success_message = true;
        $success_name = $nama;
        
        // Set flag untuk reset
        $_SESSION['form_submitted'] = true;
    }
}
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
        }
        
        .page-title {
            text-align: center;
            font-size: 2.2rem;
            color: #2c3e50;
            margin-bottom: 2rem;
            font-weight: 700;
            padding: 0 15px;
        }
        
        /* Three Steps Layout */
        .steps-layout {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 2rem;
            align-items: start;
            max-width: 1400px;
            margin: 0 auto;
        }
        
        .step-section {
            margin-bottom: 2rem;
        }
        
        .step-title {
            margin-bottom: 1rem;
            font-size: 1.3rem;
            color: #2c3e50;
            border-bottom: 2px solid #667eea;
            padding-bottom: 0.5rem;
        }
        
        .payment-option {
            background: #e7f3ff;
            padding: 1.5rem;
            border-radius: 10px;
            margin-bottom: 1.5rem;
            border: 2px solid #1890ff;
            box-shadow: 0 2px 8px rgba(24, 144, 255, 0.2);
        }
        
        .payment-option.qr {
            background: #f0f8f0;
            border: 2px solid #52c41a;
            box-shadow: 0 2px 8px rgba(82, 196, 26, 0.2);
        }
        
        .payment-header {
            margin: 0 0 1rem 0;
            color: #1890ff;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 1.1rem;
        }
        
        .payment-header.qr {
            color: #52c41a;
        }
        
        .payment-steps {
            margin-left: 1.5rem;
            line-height: 1.8;
            margin-bottom: 1rem;
        }
        
        .payment-info {
            background: white;
            padding: 1rem;
            border-radius: 8px;
            margin-top: 1rem;
            border: 1px solid #ddd;
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.5rem;
            font-size: 0.9rem;
        }
        
        .qr-container {
            text-align: center;
            margin-top: 1rem;
        }
        
        .qr-code {
            width: 150px;
            height: 150px;
            margin: 0 auto;
            border: 2px solid #ddd;
            background: #f8f9fa;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .qr-code img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }
        
        .upload-section {
            background: #fffaf0;
            padding: 2rem;
            border-radius: 10px;
            border: 2px solid #ffa940;
            text-align: center;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        
        .upload-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
        }
        
        .upload-title {
            color: #d46b08;
            margin-bottom: 1rem;
            font-size: 1.2rem;
        }
        
        .upload-button {
            display: inline-block;
            background: #ff7a45;
            color: white;
            padding: 1rem 2rem;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(255, 122, 69, 0.3);
            min-height: 44px; /* Touch friendly */
        }
        
        .tips-box {
            margin-top: 1.5rem;
            padding: 1rem;
            background: #fff7e6;
            border-radius: 5px;
            border-left: 4px solid #ffa940;
        }
        
        .registration-form {
            background: white;
            padding: 1.5rem;
            border-radius: 10px;
            border: 2px solid #e9ecef;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-label {
            display: block;
            margin: 0.5rem 0;
            font-weight: bold;
            color: #333;
        }
        
        .form-input {
            width: 100%;
            padding: 0.8rem;
            border: 2px solid #ddd;
            border-radius: 5px;
            font-size: 1rem;
            min-height: 44px; /* Touch friendly */
        }
        
        .submit-button {
            background: #28a745;
            color: white;
            border: none;
            padding: 1rem 2rem;
            font-size: 1.1rem;
            border-radius: 5px;
            width: 100%;
            cursor: pointer;
            font-weight: bold;
            transition: all 0.3s ease;
            min-height: 44px; /* Touch friendly */
        }
        
        .locked-section {
            background: #f8f9fa;
            padding: 2rem;
            text-align: center;
            border-radius: 10px;
            border: 2px dashed #ddd;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        
        .locked-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
        }
        
        .success-message {
            background: #d4edda;
            color: #155724;
            padding: 2rem;
            border-radius: 10px;
            border: 2px solid #c3e6cb;
            margin-bottom: 2rem;
            text-align: center;
            animation: fadeIn 0.5s ease-out;
        }
        
        .status-message {
            padding: 1.5rem;
            border-radius: 8px;
            margin-bottom: 2rem;
        }
        
        .status-pending {
            background: #fff3cd;
            color: #856404;
            border: 1px solid #ffeaa7;
        }
        
        .status-approved {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .error-message {
            background: #f8d7da;
            color: #721c24;
            padding: 1rem;
            border-radius: 5px;
            margin-bottom: 1rem;
            border: 1px solid #f5c6cb;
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
            
            .steps-layout {
                grid-template-columns: 1fr;
                gap: 1.5rem;
                padding: 0 10px;
            }
            
            .step-title {
                font-size: 1.2rem;
            }
            
            .payment-option {
                padding: 1.2rem;
                margin-bottom: 1.2rem;
            }
            
            .payment-header {
                font-size: 1rem;
            }
            
            .payment-steps {
                margin-left: 1.2rem;
                font-size: 0.95rem;
            }
            
            .payment-info {
                padding: 0.8rem;
            }
            
            .info-grid {
                grid-template-columns: 1fr;
                gap: 0.3rem;
                font-size: 0.85rem;
            }
            
            .qr-code {
                width: 120px;
                height: 120px;
            }
            
            .upload-section {
                padding: 1.5rem;
            }
            
            .upload-icon {
                font-size: 2.5rem;
            }
            
            .upload-title {
                font-size: 1.1rem;
            }
            
            .upload-button {
                padding: 0.8rem 1.5rem;
                font-size: 1rem;
                width: 100%;
                max-width: 250px;
            }
            
            .registration-form {
                padding: 1.2rem;
            }
            
            .form-input {
                padding: 0.7rem;
                font-size: 1rem;
            }
            
            .submit-button {
                padding: 0.8rem 1.5rem;
                font-size: 1rem;
            }
            
            .locked-section {
                padding: 1.5rem;
            }
            
            .locked-icon {
                font-size: 2.5rem;
            }
            
            .success-message {
                padding: 1.5rem;
                margin: 1rem 10px 1.5rem 10px;
            }
            
            .status-message {
                padding: 1.2rem;
                margin: 1rem 10px 1.5rem 10px;
            }
        }
        
        @media (max-width: 480px) {
            .page-title {
                font-size: 1.6rem;
            }
            
            .steps-layout {
                padding: 0 5px;
                gap: 1rem;
            }
            
            .payment-option {
                padding: 1rem;
            }
            
            .payment-steps {
                margin-left: 1rem;
            }
            
            .upload-section {
                padding: 1.2rem;
            }
            
            .registration-form {
                padding: 1rem;
            }
            
            .success-message,
            .status-message {
                margin: 1rem 5px 1rem 5px;
                padding: 1rem;
            }
        }
        
        /* Touch-friendly improvements */
        @media (max-width: 768px) {
            .upload-button,
            .submit-button,
            .form-input,
            .form-select {
                min-height: 44px; /* Minimum touch target */
            }
            
            .payment-option,
            .upload-section,
            .registration-form {
                cursor: pointer;
            }
        }
        
        /* Mobile animations */
        @media (max-width: 768px) {
            .upload-button:active,
            .submit-button:active {
                transform: scale(0.98);
            }
        }
        
        /* Animation untuk mesej kejayaan */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        /* Hover effects untuk desktop */
        @media (hover: hover) {
            .upload-button:hover, .submit-button:hover {
                transform: translateY(-2px);
                box-shadow: 0 6px 20px rgba(0,0,0,0.2);
            }
        }
        
        /* Smooth transitions */
        * {
            transition: all 0.3s ease;
        }
        
        /* Prevent horizontal scrolling */
        body {
            overflow-x: hidden;
        }
    </style>
</head>
<body>
    <div class="main-content">
        <h1 class="page-title">Pendaftaran dan Bayaran</h1>
        
        <!-- === MESEJ KEJAYAAN === -->
        <?php if (isset($show_success_message) && $show_success_message): ?>
            <div class="success-message">
                <div style="font-size: 3rem; margin-bottom: 1rem;">🎉</div>
                <h3 style="margin: 0 0 1rem 0; color: #155724;">Borang Berjaya Dihantar!</h3>
                <p style="margin: 0; font-size: 1.2rem; font-weight: bold;">
                    Terima kasih <?php echo $success_name; ?> atas pendaftaran anda.
                </p>
                <p style="margin: 1rem 0 0 0; color: #0f5132;">
                    No. Telefon: <?php echo $telefon; ?> | Bilangan Ahli: <?php echo $ahli; ?> orang
                </p>
                <div style="margin-top: 1.5rem;">
                    <div style="display: inline-block; background: #28a745; color: white; padding: 0.5rem 1rem; border-radius: 5px; font-weight: bold;">
                        ✅ Pendaftaran Disahkan
                    </div>
                </div>
            </div>
            
            <!-- Auto redirect setelah 5 saat -->
            <script>
                setTimeout(function() {
                    window.location.href = 'pendaftaran.php';
                }, 5000);
            </script>
        <?php endif; ?>
        
        <!-- === PAYMENT VERIFICATION STATUS === -->
        <?php if (!$payment_verified): ?>
            <div class="status-message status-pending">
                <h3 style="margin-top: 0; color: #856404;">⏳ Sila Buat Bayaran Terlebih Dahulu</h3>
                <p>Ikuti langkah-langkah di bawah untuk membuat pembayaran, kemudian isi borang pendaftaran.</p>
            </div>
        <?php else: ?>
            <div class="status-message status-approved">
                <p style="margin: 0; font-weight: bold;">✅ Status Bayaran: DISAHKAN - Kini anda boleh isi borang pendaftaran</p>
            </div>
        <?php endif; ?>

        <!-- Three Steps Layout -->
        <div class="steps-layout">
            
            <!-- LANGKAH 1 - Pilih Cara Bayar -->
            <div class="step-section">
                <h3 class="step-title">Langkah 1: Pilih Cara Bayar</h3>
                
                <!-- PILIHAN 1: TRANSFER AKAUN -->
                <div class="payment-option">
                    <h5 class="payment-header">
                        <span>🏦</span> Pilihan 1: Transfer Akaun
                    </h5>
                    <ol class="payment-steps">
                        <li><strong>Pindah bayaran RM10.00 ke akaun bank di bawah</strong></li>
                        <li><strong>Ambil tangkapan skrin/slip sebagai bukti</strong></li>
                    </ol>
                    
                    <!-- MAKLUMAT BAYARAN -->
                    <div class="payment-info">
                        <div class="info-grid">
                            <div style="font-weight: bold; color: #495057;">Bank:</div>
                            <div>BSN</div>
                            
                            <div style="font-weight: bold; color: #495057;">No. Akaun:</div>
                            <div style="font-family: monospace; font-weight: bold;">0000-0000-0000</div>
                            
                            <div style="font-weight: bold; color: #495057;">Nama:</div>
                            <div>AMIRUL HAIKAL BIN ZAINAL ABIDIN</div>
                            
                            <div style="font-weight: bold; color: #495057;">Jumlah:</div>
                            <div style="color: #28a745; font-weight: bold;">RM 10.00</div>
                        </div>
                    </div>
                </div>

                <!-- PILIHAN 2: QR CODE -->
                <div class="payment-option qr">
                    <h5 class="payment-header qr">
                        <span>📱</span> Pilihan 2: QR Code
                    </h5>
                    <ol class="payment-steps">
                        <li><strong>Imbas kod QR menggunakan bank/eWallet</strong></li>
                        <li><strong>Masukkan jumlah: RM10.00</strong></li>
                        <li><strong>Ambil tangkapan skrin sebagai bukti</strong></li>
                    </ol>
                    
                    <!-- QR Code -->
                    <div class="qr-container">
                        <div class="qr-code">
                            <img src="image/kod_QRS.jpg" 
                                 alt="QR Code Pembayaran">
                        </div>
                        <p style="margin: 0.5rem 0 0 0; font-size: 0.9rem; font-weight: bold; color: #666;">Online Banking / eWallet</p>
                    </div>
                </div>
            </div>

            <!-- LANGKAH 2 - Hantar Bukti Bayaran -->
            <div class="step-section">
                <h3 class="step-title">Langkah 2: Hantar Bukti Bayaran</h3>
                
                <div class="upload-section">
                    <div class="upload-icon">📤</div>
                    <h4 class="upload-title">Hantar Bukti Pembayaran Anda</h4>
                    <p style="margin-bottom: 1.5rem; color: #874d00; line-height: 1.6;">
                        Setelah membuat pembayaran melalui mana-mana pilihan di Langkah 1, sila hantar bukti pembayaran untuk pengesahan.
                    </p>
                    
                    <!-- Butang Hantar Bukti Bayaran -->
                    <a href="payment.php" class="upload-button">
                        📤 Hantar Bukti Bayaran
                    </a>
                    
                    <div class="tips-box">
                        <p style="margin: 0; font-size: 0.9rem; color: #874d00;">
                            <strong>💡 Tips:</strong> Setelah bayaran disahkan, borang pendaftaran di Langkah 3 akan terbuka!
                        </p>
                    </div>
                </div>
            </div>

            <!-- LANGKAH 3 - Borang Pendaftaran -->
            <div class="step-section">
                <h3 class="step-title">Langkah 3: Borang Pendaftaran</h3>
                
                <?php if (isset($error_message)): ?>
                    <div class="error-message">
                        <?php echo $error_message; ?>
                    </div>
                <?php endif; ?>
                
                <!-- FORM HANYA BOLIH DIAKSES JIKA PAYMENT VERIFIED DAN TIDAK SEDANG MENUNJUKKAN MESEJ KEJAYAAN -->
                <?php if ($payment_verified && !isset($show_success_message)): ?>
                    <form method="POST" action="" class="registration-form">
                        <div class="form-group">
                            <label class="form-label" for="nama">Nama Penuh :</label>
                            <input type="text" id="nama" name="nama" 
                                   value="<?php echo isset($_POST['nama']) ? htmlspecialchars($_POST['nama']) : ''; ?>" 
                                   class="form-input"
                                   placeholder="Masukkan nama penuh anda"
                                   required>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label" for="telefon">No. Telefon :</label>
                            <input type="tel" id="telefon" name="telefon" 
                                   value="<?php echo isset($_POST['telefon']) ? htmlspecialchars($_POST['telefon']) : ''; ?>" 
                                   class="form-input"
                                   placeholder="Contoh: 012-345 6789"
                                   required>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label" for="ahli">Bilangan Ahli Pasukan :</label>
                            <input type="number" id="ahli" name="ahli" min="5" 
                                   value="<?php echo isset($_POST['ahli']) ? htmlspecialchars($_POST['ahli']) : '5'; ?>" 
                                   class="form-input"
                                   required
                                   oninvalid="this.setCustomValidity('Bilangan ahli mesti 5 orang atau lebih')"
                                   oninput="this.setCustomValidity('')">
                            <small style="color: #666; font-size: 0.875rem;">*Minimum 5 orang diperlukan untuk satu pasukan</small>
                        </div>
                        
                        <button type="submit" class="submit-button">
                            ✅ Hantar Pendaftaran
                        </button>
                    </form>
                <?php elseif (!$payment_verified): ?>
                    <!-- TAMPILAN JIKA BELUM BAYAR -->
                    <div class="locked-section">
                        <div class="locked-icon">🔒</div>
                        <h4 style="color: #666; margin-bottom: 1rem;">Borang Dikunci</h4>
                        <p style="margin: 0; color: #666; font-size: 1rem; line-height: 1.6;">
                            Sila selesaikan Langkah 1 dan 2 terlebih dahulu untuk membuka borang pendaftaran.
                        </p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script>
        // Mobile-specific enhancements
        document.addEventListener('DOMContentLoaded', function() {
            // Add touch effects for mobile
            const touchElements = document.querySelectorAll('.upload-button, .submit-button, .payment-option');
            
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
            
            // Optimize form input for mobile
            if (window.innerWidth <= 768) {
                const formInputs = document.querySelectorAll('.form-input');
                formInputs.forEach(input => {
                    input.addEventListener('focus', function() {
                        this.style.fontSize = '16px'; // Prevent zoom on iOS
                    });
                });
            }
        });
    </script>
</body>
</html>