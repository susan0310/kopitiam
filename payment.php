<?php
session_start();
$page_title = "Bayaran Pendaftaran"; 
?>

<div class="main-content">
    <h1 class="page-title">Bukti Pembayaran</h1>
    
    <div style="display: flex; gap: 2rem; max-width: 900px; margin: 0 auto;">
        <!-- Sidebar dengan butang kembali -->
        <div style="flex: 0 0 250px;">
            <div style="background: white; padding: 1.5rem; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
                <button onclick="window.location.href='pendaftaran.php'" 
                        style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); 
                               color: white; 
                               border: none; 
                               padding: 1rem 1.5rem; 
                               border-radius: 8px; 
                               cursor: pointer; 
                               width: 100%;
                               font-weight: bold;
                               font-size: 1rem;
                               display: flex; 
                               align-items: center; 
                               justify-content: center;
                               gap: 0.8rem;
                               transition: all 0.3s ease;
                               box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);">
                    Kembali 
                </button>
                
                <!-- Info tambahan -->
                <div style="margin-top: 1.5rem; padding: 1rem; background: #f8f9fa; border-radius: 8px; border-left: 4px solid #667eea;">
                    <h4 style="color: #333; margin-bottom: 0.5rem; font-size: 0.9rem;">💡 Perhatian</h4>
                    <p style="color: #666; font-size: 0.8rem; line-height: 1.4;">
                        Pastikan anda telah membuat bayaran sebelum mengisi borang ini.
                    </p>
                </div>
            </div>
        </div>

        <!-- Borang Bayaran -->
        <div style="flex: 1;">
            <div style="background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
                <h3 style="color: #333; margin-bottom: 1.5rem;">💰 Maklumat Bayaran</h3>

                <form id="formBayaran" method="POST" action="process_payment.php">
                    <div style="margin-bottom: 1rem;">
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Nama Penuh</label>
                        <input type="text" name="nama" style="width: 100%; padding: 0.8rem; border: 2px solid #ddd; border-radius: 5px;" required>
                    </div>
                    
                    <div style="margin-bottom: 1rem;">
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Email</label>
                        <input type="email" name="email" style="width: 100%; padding: 0.8rem; border: 2px solid #ddd; border-radius: 5px;" required>
                    </div>
                    
                    <div style="margin-bottom: 1.5rem;">
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: bold;">No. Telefon</label>
                        <input type="tel" name="telefon" style="width: 100%; padding: 0.8rem; border: 2px solid #ddd; border-radius: 5px;" required>
                    </div>

                    <div style="margin-bottom: 1.5rem;">
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: bold;">No. Rujukan Bayaran</label>
                        <input type="text" name="rujukan" placeholder="Contoh: TRX123456789" style="width: 100%; padding: 0.8rem; border: 2px solid #ddd; border-radius: 5px;" required>
                        <small style="color: #666;">Masukkan no. rujukan dari resit bank/eWallet anda</small>
                    </div>

                    <button type="submit" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); 
                                                color: white; 
                                                border: none; 
                                                padding: 1rem 2rem; 
                                                font-size: 1.1rem; 
                                                border-radius: 8px; 
                                                width: 100%; 
                                                cursor: pointer; 
                                                font-weight: bold;
                                                transition: all 0.3s ease;
                                                box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);">
                        📤 Hantar Maklumat Bayaran
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('formBayaran').addEventListener('submit', function(e) {
    e.preventDefault();
    
    // Validation
    const rujukan = document.querySelector('input[name="rujukan"]').value;
    if (!rujukan.trim()) {
        alert('Sila masukkan no. rujukan bayaran.');
        return;
    }
    
    alert('Maklumat bayaran telah dihantar! Sila tunggu pengesahan dalam masa 24 jam.');
    this.submit();
});

// Tambah efek hover untuk butang
document.addEventListener('DOMContentLoaded', function() {
    const buttons = document.querySelectorAll('button');
    buttons.forEach(button => {
        button.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-2px)';
            this.style.boxShadow = '0 6px 20px rgba(102, 126, 234, 0.4)';
        });
        button.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
            this.style.boxShadow = '0 4px 12px rgba(102, 126, 234, 0.3)';
        });
    });
});
</script>