<?php 
$page_title = "Promosi & Klip Video";
include 'header.php'; 
?>

<div class="main-content">
    <h1 class="page-title">Promosi & Klip Video</h1>
    
    <!-- PROMOSI MUDAH -->
    <div class="simple-promo">
        <h2>🔥 Promosi Terkini</h2>
        
        <div class="promo-list">
            <div class="promo-item">
                <div class="promo-badge">HOT</div>
                <h3>🎁 Pendaftaran Awal</h3>
                <p class="promo-price">RM 10 DISKAUN</p>
                <p>Sehingga 30 November 2025</p>
            </div>
            
            <div class="promo-item">
                <div class="promo-badge">POPULAR</div>
                <h3>👥 Kumpulan 5 Orang</h3>
                <p class="promo-price">PERCUMA 1</p>
                <p>Daftar 4, yang ke-5 percuma!</p>
            </div>
            
            <div class="promo-item">
                <h3>🏆 Bonus Juara</h3>
                <p class="promo-price">+RM 200</p>
                <p>Untuk pemenang setiap kategori</p>
            </div>
        </div>
        
        <a href="pendaftaran.php" class="simple-btn">📝 Daftar Sekarang</a>
    </div>

    <!-- VIDEO MUDAH -->
    <div class="simple-video">
        <h2>🎬 Klip Video</h2>
        
        <div class="video-main">
            <div class="video-player">
                <iframe src="https://www.youtube.com/embed/qz00NmjZW7s" 
                        frameborder="0" allowfullscreen>
                </iframe>
            </div>
            <div class="video-title">Highlight E-Sports Tournament 2024</div>
        </div>
        
        <!-- Video Thumbnails -->
        <div class="video-thumbs">
            <div class="thumb" onclick="tukarVideo('qz00NmjZW7s', 'Highlight E-Sports Tournament')">
                <img src="https://img.youtube.com/vi/qz00NmjZW7s/mqdefault.jpg" alt="Tournament Highlights">
                <span>Tournament Highlights</span>
            </div>
            <div class="thumb" onclick="tukarVideo('VIDEO_2', 'Player Spotlight')">
                <img src="https://via.placeholder.com/100x75/667eea/white?text=Video+2" alt="Player Spotlight">
                <span>Player Spotlight</span>
            </div>
            <div class="thumb" onclick="tukarVideo('VIDEO_3', 'Behind The Scenes')">
                <img src="https://via.placeholder.com/100x75/ff6b6b/white?text=Video+3" alt="Behind The Scenes">
                <span>Behind The Scenes</span>
            </div>
        </div>
    </div>
</div>

<style>
/* PROMOSI MUDAH */
.simple-promo {
    background: #f8f9fa;
    padding: 2rem;
    border-radius: 10px;
    margin-bottom: 2rem;
    text-align: center;
}

.simple-promo h2 {
    color: #333;
    margin-bottom: 1.5rem;
}

.promo-list {
    display: flex;
    justify-content: center;
    gap: 1rem;
    margin-bottom: 2rem;
    flex-wrap: wrap;
}

.promo-item {
    background: white;
    padding: 1.5rem;
    border-radius: 8px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    min-width: 200px;
    position: relative;
}

.promo-badge {
    position: absolute;
    top: -8px;
    right: 10px;
    background: #ff6b6b;
    color: white;
    padding: 3px 8px;
    border-radius: 10px;
    font-size: 0.8rem;
}

.promo-item h3 {
    margin: 0 0 1rem 0;
    color: #333;
}

.promo-price {
    font-size: 1.3rem;
    font-weight: bold;
    color: #667eea;
    margin: 0.5rem 0;
}

.promo-item p {
    margin: 0.3rem 0;
    color: #666;
}

.simple-btn {
    display: inline-block;
    background: #667eea;
    color: white;
    padding: 1rem 2rem;
    border-radius: 5px;
    text-decoration: none;
    font-weight: bold;
    transition: background 0.3s;
}

.simple-btn:hover {
    background: #5a6fd8;
}

/* VIDEO MUDAH */
.simple-video {
    margin-bottom: 2rem;
}

.simple-video h2 {
    text-align: center;
    color: #333;
    margin-bottom: 1.5rem;
}

.video-main {
    max-width: 800px;
    margin: 0 auto 2rem auto;
}

.video-player {
    position: relative;
    padding-top: 56.25%; /* 16:9 aspect ratio */
    background: #000;
    border-radius: 8px;
    overflow: hidden;
}

.video-player iframe {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    border: none;
}

.video-title {
    text-align: center;
    margin-top: 1rem;
    font-weight: bold;
    color: #333;
}

.video-thumbs {
    display: flex;
    justify-content: center;
    gap: 1rem;
    flex-wrap: wrap;
}

.thumb {
    display: flex;
    flex-direction: column;
    align-items: center;
    cursor: pointer;
    transition: transform 0.2s;
}

.thumb:hover {
    transform: scale(1.05);
}

.thumb img {
    width: 100px;
    height: 75px;
    border-radius: 5px;
    object-fit: cover;
}

.thumb span {
    margin-top: 0.5rem;
    font-size: 0.9rem;
    color: #333;
}

/* SOSIAL MEDIA MUDAH */
.simple-social {
    text-align: center;
    padding: 1.5rem;
    background: #f8f9fa;
    border-radius: 10px;
}

.simple-social h3 {
    margin-bottom: 1rem;
    color: #333;
}

.social-links {
    display: flex;
    justify-content: center;
    gap: 2rem;
    flex-wrap: wrap;
}

.social-links span {
    padding: 0.5rem 1rem;
    background: white;
    border-radius: 20px;
    cursor: pointer;
    transition: background 0.3s;
}

.social-links span:hover {
    background: #e9ecef;
}

/* RESPONSIVE */
@media (max-width: 768px) {
    .promo-list {
        flex-direction: column;
        align-items: center;
    }
    
    .promo-item {
        width: 100%;
        max-width: 300px;
    }
    
    .video-thumbs {
        gap: 0.5rem;
    }
    
    .social-links {
        gap: 1rem;
    }
}
</style>

<script>
function tukarVideo(videoId, title) {
    // Tukar video utama
    const iframe = document.querySelector('.video-player iframe');
    iframe.src = `https://www.youtube.com/embed/${videoId}`;
    
    // Tukar tajuk video
    document.querySelector('.video-title').textContent = title;
}
</script>

<?php include 'footer.php'; ?>