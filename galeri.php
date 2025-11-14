<?php 
$page_title = "Galeri & Testimoni";
include 'header.php'; 
?>

<div class="main-content">
    <h1 class="page-title">Galeri & Testimoni</h1>
    
    <!-- TAB NAVIGATION -->
    <div style="text-align: center; margin-bottom: 2rem;">
        <div style="display: inline-flex; background: #f8f9fa; padding: 0.5rem; border-radius: 10px;">
            <button id="tabGaleri" class="tab-button active" onclick="bukaTab('galeri')">📷 Galeri</button>
            <button id="tabTestimoni" class="tab-button" onclick="bukaTab('testimoni')">⭐ Testimoni</button>
        </div>
    </div>

    <!-- GALERI CONTENT -->
    <div id="contentGaleri" class="tab-content">
        <!-- FILTER BUTTONS -->
        <div style="text-align: center; margin-bottom: 2rem;">
            <button class="filter-btn active" onclick="filterGaleri('semua')">📂 Semua</button>
            <button class="filter-btn" onclick="filterGaleri('turnamen')">🏆 Turnamen</button>
            <button class="filter-btn" onclick="filterGaleri('peserta')">👥 Peserta</button>
            <button class="filter-btn" onclick="filterGaleri('venue')">📍 Venue</button>
        </div>
        
        <!-- GALLERY GRID -->
        <div class="gallery-grid">
            <!-- GANTI GAMBAR DI BAWAH INI DENGAN GAMBAR ANDA SENDIRI -->
            
            <!-- Turnamen Images -->
            <div class="gallery-item" data-kategori="turnamen">
                <img src="image/final.jpg" alt="Perlawanan Final" onerror="this.src='https://via.placeholder.com/400x300/667eea/white?text=Turnamen+1'">
                <div class="gallery-overlay">
                    <h4>Perlawanan Final</h4>
                    <p>Final MPL Malaysia 2024</p>
                </div>
            </div>
            
            <div class="gallery-item" data-kategori="turnamen">
                <img src="image/playoff.jpg" alt="Gaming Setup" onerror="this.src='https://via.placeholder.com/400x300/ff6b6b/white?text=Turnamen+2'">
                <div class="gallery-overlay">
                    <h4>Bracket</h4>
                    <p>Perjalanan sebelum Final</p>
                </div>
            </div>
            
            <!-- Peserta Images -->
            <div class="gallery-item" data-kategori="peserta">
                <img src="image/fokus.jpg" alt="Pemain Bertanding" onerror="this.src='https://via.placeholder.com/400x300/4ecdc4/white?text=Peserta+1'">
                <div class="gallery-overlay">
                    <h4>Pemain Bertanding</h4>
                    <p>Fokus dalam permainan</p>
                </div>
            </div>
            
            <div class="gallery-item" data-kategori="peserta">
                <img src="image/hadiah_3.jpg" alt="Team Photo" onerror="this.src='https://via.placeholder.com/400x300/45b7d1/white?text=Peserta+2'">
                <div class="gallery-overlay">
                    <h4>Gambar kumpulan</h4>
                    <p>Pasukan pemenang</p>
                </div>
            </div>
            
            <!-- Venue Images -->
            <div class="gallery-item" data-kategori="venue">
                <img src="image/vanue1.jpg" alt="Stadium Utama" onerror="this.src='https://via.placeholder.com/400x300/9c27b0/white?text=Venue+1'">
                <div class="gallery-overlay">
                    <h4>Stadium Utama</h4>
                    <p>Venue kejohanan</p>
                </div>
            </div>
            
            <div class="gallery-item" data-kategori="venue">
                <img src="image/penonton" alt="Penonton" onerror="this.src='https://via.placeholder.com/400x300/e91e63/white?text=Venue+2'">
                <div class="gallery-overlay">
                    <h4>Penonton</h4>
                    <p>Suasana meriah</p>
                </div>
            </div>
            
            <!-- Add more images as needed -->
            <div class="gallery-item" data-kategori="turnamen">
                <img src="image/menang.jpg" alt="Opening Ceremony" onerror="this.src='https://via.placeholder.com/400x300/3f51b5/white?text=Turnamen+3'">
                <div class="gallery-overlay">
                    <h4>Final</h4>
                    <p>Pemanang</p>
                </div>
            </div>
            
            <div class="gallery-item" data-kategori="peserta">
                <img src="image/hadiah_2.jpg" alt="Player Celebration" onerror="this.src='https://via.placeholder.com/400x300/00bcd4/white?text=Peserta+3'">
                <div class="gallery-overlay">
                    <h4>Perayaan Pemain</h4>
                    <p>Meraikan kemenangan</p>
                </div>
            </div>
        </div>
    </div>

    <!-- TESTIMONI CONTENT -->
    <div id="contentTestimoni" class="tab-content" style="display: none;">
        <div class="testimoni-container">
            <div class="testimoni-card">
                <div class="testimoni-header">
                    <img src="images/testimoni/ahmad.jpg" alt="Ahmad" class="testimoni-avatar" onerror="this.src='https://via.placeholder.com/60/667eea/white?text=A'">
                    <div>
                        <h4>Azra</h4>
                        <p>Peserta 2024</p>
                    </div>
                </div>
                <div class="testimoni-content">
                    <p>"Pengalaman terbaik! Organisasi sangat teratur dan suasana sangat seronok!"</p>
                </div>
                <div class="testimoni-rating">⭐⭐⭐⭐⭐</div>
            </div>

            <div class="testimoni-card">
                <div class="testimoni-header">
                    <img src="images/testimoni/siti.jpg" alt="Siti" class="testimoni-avatar" onerror="this.src='https://via.placeholder.com/60/ff6b6b/white?text=S'">
                    <div>
                        <h4>Naadhira</h4>
                        <p>Juara Kategori 18 Tahun</p>
                    </div>
                </div>
                <div class="testimoni-content">
                    <p>"Hadiah diberikan dengan pantas. Pihak penganjur sangat professional!"</p>
                </div>
                <div class="testimoni-rating">⭐⭐⭐⭐⭐</div>
            </div>

            <div class="testimoni-card">
                <div class="testimoni-header">
                    <img src="images/testimoni/muthu.jpg" alt="Muthu" class="testimoni-avatar" onerror="this.src='https://via.placeholder.com/60/4ecdc4/white?text=M'">
                    <div>
                        <h4>Wawa</h4>
                        <p>Penyokong</p>
                    </div>
                </div>
                <div class="testimoni-content">
                    <p>"Acara yang sangat menghiburkan! Tahniah kepada semua pemenang!"</p>
                </div>
                <div class="testimoni-rating">⭐⭐⭐⭐</div>
            </div>
        </div>
    </div>
</div>

<style>
/* TAB STYLES */
.tab-button {
    padding: 0.8rem 1.5rem;
    border: none;
    background: transparent;
    border-radius: 8px;
    cursor: pointer;
    font-size: 1rem;
    transition: all 0.3s ease;
}

.tab-button.active {
    background: #667eea;
    color: white;
    box-shadow: 0 2px 8px rgba(102, 126, 234, 0.3);
}

.filter-btn {
    padding: 0.5rem 1rem;
    border: 2px solid #667eea;
    background: white;
    color: #667eea;
    border-radius: 20px;
    cursor: pointer;
    transition: all 0.3s ease;
    margin: 0 0.3rem;
}

.filter-btn.active {
    background: #667eea;
    color: white;
}

/* GALLERY STYLES */
.gallery-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 1.5rem;
    margin-top: 1rem;
}

.gallery-item {
    position: relative;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    transition: transform 0.3s ease;
    cursor: pointer;
}

.gallery-item:hover {
    transform: translateY(-5px);
}

.gallery-item img {
    width: 100%;
    height: 250px;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.gallery-item:hover img {
    transform: scale(1.05);
}

.gallery-overlay {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    background: linear-gradient(transparent, rgba(0,0,0,0.8));
    color: white;
    padding: 1rem;
    transform: translateY(100%);
    transition: transform 0.3s ease;
}

.gallery-item:hover .gallery-overlay {
    transform: translateY(0);
}

/* TESTIMONI STYLES */
.testimoni-container {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
    gap: 1.5rem;
    margin-top: 1rem;
}

.testimoni-card {
    background: white;
    padding: 1.5rem;
    border-radius: 10px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    border-left: 4px solid #667eea;
    transition: transform 0.3s ease;
}

.testimoni-card:hover {
    transform: translateY(-3px);
}

.testimoni-header {
    display: flex;
    align-items: center;
    gap: 1rem;
    margin-bottom: 1rem;
}

.testimoni-avatar {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    object-fit: cover;
    border: 3px solid #667eea;
}

.testimoni-content p {
    font-style: italic;
    line-height: 1.6;
    color: #555;
    margin: 0;
}

.testimoni-rating {
    margin-top: 1rem;
    font-size: 1.2rem;
    color: #ffc107;
}

.tab-content {
    animation: fadeIn 0.5s ease;
}

@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

/* Responsive */
@media (max-width: 768px) {
    .gallery-grid {
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    }
    
    .testimoni-container {
        grid-template-columns: 1fr;
    }
    
    .filter-btn {
        display: block;
        margin: 0.3rem auto;
        width: 80%;
    }
}
</style>

<script>
function bukaTab(tabName) {
    // Hide all tab contents
    document.querySelectorAll('.tab-content').forEach(tab => {
        tab.style.display = 'none';
    });
    
    // Remove active class from all buttons
    document.querySelectorAll('.tab-button').forEach(btn => {
        btn.classList.remove('active');
    });
    
    // Show selected tab and activate button
    document.getElementById('content' + tabName.charAt(0).toUpperCase() + tabName.slice(1)).style.display = 'block';
    document.getElementById('tab' + tabName.charAt(0).toUpperCase() + tabName.slice(1)).classList.add('active');
}

function filterGaleri(kategori) {
    const items = document.querySelectorAll('.gallery-item');
    const buttons = document.querySelectorAll('.filter-btn');
    
    // Update active filter button
    buttons.forEach(btn => {
        btn.classList.remove('active');
        if (btn.textContent.toLowerCase().includes(kategori)) {
            btn.classList.add('active');
        }
    });
    
    // Filter gallery items
    items.forEach(item => {
        if (kategori === 'semua' || item.dataset.kategori === kategori) {
            item.style.display = 'block';
        } else {
            item.style.display = 'none';
        }
    });
}

// Initialize gallery
document.addEventListener('DOMContentLoaded', function() {
    bukaTab('galeri');
});
</script>