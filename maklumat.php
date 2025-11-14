<?php 
$page_title = "Maklumat Pertandingan";
include 'header.php'; 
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
        }
        
        .page-title {
            text-align: center;
            font-size: 2.5rem;
            color: #2c3e50;
            margin-bottom: 2rem;
            font-weight: 700;
            padding: 0 20px;
        }
        
        .competition-container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 20px;
        }
        
        /* SIDE BY SIDE LAYOUT */
        .competition-layout {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            align-items: start;
        }
        
        .info-card {
            background: #fff;
            padding: 1.5rem;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 1.5rem;
        }
        
        .card-title {
            color: #333;
            margin-bottom: 1rem;
            font-size: 1.3rem;
            border-bottom: 2px solid #667eea;
            padding-bottom: 0.5rem;
        }
        
        .card-content {
            background: #f8f9fa;
            padding: 1.5rem;
            border-radius: 8px;
        }
        
        .form-group {
            margin-bottom: 1rem;
        }
        
        .form-label {
            display: block;
            margin-bottom: 0.8rem;
            font-weight: bold;
            color: #333;
        }
        
        .form-select {
            width: 100%;
            padding: 0.8rem;
            font-size: 1rem;
            border: 2px solid #ddd;
            border-radius: 5px;
            background: white;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .form-select:focus {
            border-color: #667eea;
            outline: none;
        }
        
        .category-display {
            margin-top: 1rem;
            padding: 1rem;
            background: #e7f3ff;
            border-radius: 5px;
            border-left: 4px solid #667eea;
            display: none;
        }
        
        .prize-item {
            margin-bottom: 1rem;
            padding: 1.5rem;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .prize-gold {
            border-left: 4px solid #FFD700;
        }
        
        .prize-silver {
            border-left: 4px solid #C0C0C0;
        }
        
        .prize-bronze {
            border-left: 4px solid #CD7F32;
        }
        
        .prize-amount {
            font-size: 1.5rem;
            font-weight: bold;
            text-align: center;
            margin-bottom: 0.5rem;
        }
        
        .prize-rank {
            font-size: 1.1rem;
            color: #666;
            text-align: center;
            margin: 0;
        }
        
        .detail-item {
            display: flex;
            align-items: center;
            margin-bottom: 1rem;
            padding: 1rem;
            background: white;
            border-radius: 8px;
            border-left: 4px solid;
        }
        
        .detail-icon {
            font-size: 1.5rem;
            margin-right: 1rem;
        }
        
        .detail-content {
            flex: 1;
        }
        
        .detail-label {
            font-weight: bold;
            margin: 0;
            font-size: 1.1rem;
            color: #333;
        }
        
        .detail-value {
            margin: 0;
            font-size: 1.2rem;
        }
        
        .date-item { border-left-color: #28a745; }
        .time-item { border-left-color: #007bff; }
        .place-item { border-left-color: #dc3545; }
        
        /* ENHANCED MOBILE RESPONSIVE DESIGN */
        @media (max-width: 768px) {
            .page-title {
                font-size: 2rem;
                padding: 0 15px;
                margin-bottom: 1.5rem;
            }
            
            .competition-container {
                padding: 15px;
            }
            
            .competition-layout {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }
            
            .info-card {
                padding: 1.2rem;
                margin-bottom: 1.2rem;
            }
            
            .card-title {
                font-size: 1.2rem;
            }
            
            .card-content {
                padding: 1.2rem;
            }
            
            .form-select {
                padding: 1rem;
                font-size: 1.1rem; /* Larger for mobile touch */
            }
            
            .prize-item {
                padding: 1.2rem;
                margin-bottom: 0.8rem;
            }
            
            .prize-amount {
                font-size: 1.3rem;
            }
            
            .detail-item {
                padding: 0.8rem;
                margin-bottom: 0.8rem;
            }
            
            .detail-icon {
                font-size: 1.3rem;
                margin-right: 0.8rem;
            }
            
            .detail-label {
                font-size: 1rem;
            }
            
            .detail-value {
                font-size: 1.1rem;
            }
        }
        
        @media (max-width: 480px) {
            .page-title {
                font-size: 1.8rem;
                padding: 0 10px;
            }
            
            .competition-container {
                padding: 10px;
            }
            
            .info-card {
                padding: 1rem;
                margin-bottom: 1rem;
            }
            
            .card-content {
                padding: 1rem;
            }
            
            .form-select {
                padding: 0.9rem;
            }
            
            .prize-item {
                padding: 1rem;
            }
            
            .detail-item {
                padding: 0.7rem;
            }
        }
        
        /* Touch-friendly improvements */
        @media (max-width: 768px) {
            .form-select {
                min-height: 44px; /* Minimum touch target */
            }
            
            .prize-item, .detail-item {
                cursor: pointer;
            }
        }
        
        /* Default state for prize container */
        .default-prize-message {
            text-align: center;
            padding: 2rem;
            color: #666;
        }
        
        .default-prize-message p {
            margin: 0;
            font-size: 1.1rem;
        }
    </style>
</head>
<body>
    <div class="main-content">
        <h1 class="page-title">Pertandingan Mobile Legends</h1>
        
        <div class="competition-container">
            <!-- SIDE BY SIDE LAYOUT -->
            <div class="competition-layout">
                
                <!-- LEFT SIDE - Kategori & Hadiah -->
                <div>
                    <!-- Kategori dengan Dropdown -->
                    <div class="info-card">
                        <h3 class="card-title">Kategori Pertandingan</h3>
                        
                        <div class="card-content">
                            <div class="form-group">
                                <label for="kategoriUmur" class="form-label">Pilih Kategori Umur:</label>
                                
                                <select id="kategoriUmur" name="kategoriUmur" class="form-select" onchange="ubahKategori(this.value)">
                                    <option value="">-- Sila Pilih Kategori --</option>
                                    <option value="18">Berumur 18 tahun ke bawah</option>
                                    <option value="15">Berumur 15 tahun ke bawah</option>
                                    <option value="13">Berumur 13 tahun ke bawah</option>
                                </select>
                                
                                <div id="displayKategori" class="category-display">
                                    <p style="margin: 0; font-weight: bold; color: #333;" id="textKategori"></p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Hadiah (DINAMIK BERDASARKAN KATEGORI) -->
                    <div class="info-card">
                        <h3 class="card-title">Hadiah Pertandingan</h3>
                        <div class="card-content">
                            <!-- Hadiah akan berubah secara dinamis -->
                            <div id="hadiahContainer">
                                <!-- Default state - tiada kategori dipilih -->
                                <div class="default-prize-message">
                                    <p>Sila pilih kategori umur untuk melihat hadiah</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- RIGHT SIDE - Tarikh, Masa & Tempat -->
                <div>
                    <!-- Tarikh & Masa -->
                    <div class="info-card">
                        <h3 class="card-title">Detail Pertandingan</h3>
                        
                        <div class="card-content">
                            <div class="detail-item date-item">
                                <span class="detail-icon">📅</span>
                                <div class="detail-content">
                                    <p class="detail-label">Tarikh</p>
                                    <p class="detail-value" style="color: #28a745;">18/12/2025</p>
                                </div>
                            </div>
                            
                            <div class="detail-item time-item">
                                <span class="detail-icon">⏰</span>
                                <div class="detail-content">
                                    <p class="detail-label">Masa</p>
                                    <p class="detail-value" style="color: #007bff;">10:00 pagi - 12:00 tengahari</p>
                                </div>
                            </div>
                            
                            <div class="detail-item place-item">
                                <span class="detail-icon">📍</span>
                                <div class="detail-content">
                                    <p class="detail-label">Tempat</p>
                                    <p class="detail-value" style="color: #dc3545;">Dewan Orang Ramai</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
    // Data hadiah untuk setiap kategori
    const hadiahKategori = {
        '18': {
            johan: 1000,
            naib: 600,
            ketiga: 300
        },
        '15': {
            johan: 800,
            naib: 500,
            ketiga: 200
        },
        '13': {
            johan: 700,
            naib: 400,
            ketiga: 100
        }
    };

    function ubahKategori(nilai) {
        const displayKategori = document.getElementById('displayKategori');
        const textKategori = document.getElementById('textKategori');
        const hadiahContainer = document.getElementById('hadiahContainer');
        
        if (nilai === '') {
            displayKategori.style.display = 'none';
            // Tampilkan pesan default untuk hadiah
            hadiahContainer.innerHTML = `
                <div class="default-prize-message">
                    <p>Sila pilih kategori umur untuk melihat hadiah</p>
                </div>
            `;
            return;
        }
        
        displayKategori.style.display = 'block';
        
        switch(nilai) {
            case '18':
                textKategori.textContent = 'Kategori Dipilih: Berumur 18 tahun ke bawah';
                break;
            case '15':
                textKategori.textContent = 'Kategori Dipilih: Berumur 15 tahun ke bawah';
                break;
            case '13':
                textKategori.textContent = 'Kategori Dipilih: Berumur 13 tahun ke bawah';
                break;
            default:
                textKategori.textContent = 'Kategori Dipilih: ' + nilai + ' tahun ke bawah';
        }
        
        // Update hadiah berdasarkan kategori
        tampilkanHadiah(nilai);
    }

    function tampilkanHadiah(kategori) {
        const hadiah = hadiahKategori[kategori];
        const hadiahContainer = document.getElementById('hadiahContainer');
        
        hadiahContainer.innerHTML = `
            <div class="prize-item prize-gold">
                <p class="prize-amount" style="color: #B8860B;">RM ${hadiah.johan}</p>
                <p class="prize-rank">(Johan)</p>
            </div>
            
            <div class="prize-item prize-silver">
                <p class="prize-amount" style="color: #696969;">RM ${hadiah.naib}</p>
                <p class="prize-rank">(Naib Johan)</p>
            </div>
            
            <div class="prize-item prize-bronze">
                <p class="prize-amount" style="color: #8B4513;">RM ${hadiah.ketiga}</p>
                <p class="prize-rank">(Ketiga)</p>
            </div>
        `;
    }

    // Inisialisasi default
    document.addEventListener('DOMContentLoaded', function() {
        // Kosongkan display kategori pada mulanya
        document.getElementById('displayKategori').style.display = 'none';
        
        // Mobile-specific enhancements
        if (window.innerWidth <= 768) {
            // Add touch effects for mobile
            const prizeItems = document.querySelectorAll('.prize-item, .detail-item');
            
            prizeItems.forEach(item => {
                item.addEventListener('touchstart', function() {
                    this.style.transform = 'scale(0.98)';
                });
                
                item.addEventListener('touchend', function() {
                    this.style.transform = 'scale(1)';
                });
            });
        }
        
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