<?php
// Simulasi Data (Nanti diganti Query Database)
$id = isset($_GET['id']) ? $_GET['id'] : 0;

$judul = "Artikel Tidak Ditemukan";
$konten = "Maaf, konten yang Anda cari belum tersedia.";
$author = ""; $tanggal = "";

if($id == 1) {
    $judul = "Tren Terbaru dalam Perawatan Neuroscience";
    $author = "Dr. Budi Santoso, M.Kep";
    $tanggal = "15 Februari 2026";
    $konten = "Di sini isi lengkap artikel tentang neuroscience... (Teks panjang sesuai riset)";
} else if($id == 2) {
    $judul = "Protokol Penanganan Pasien Stroke Akut";
    $author = "Ns. Siti Nurhaliza, S.Kep";
    $tanggal = "10 Februari 2026";
    $konten = "Di sini isi lengkap protokol penanganan stroke... (Teks panjang sesuai riset)";
}
?>

<section class="detail-artikel">
    <div class="container-small">
        <a href="index.php?page=artikel" class="btn-back"><i class="ri-arrow-left-line"></i> Kembali ke Daftar</a>
        
        <header class="detail-header">
            <h1><?php echo $judul; ?></h1>
            <div class="meta-info">
                <span>By <strong><?php echo $author; ?></strong></span> | 
                <span><?php echo $tanggal; ?></span>
            </div>
        </header>

        <div class="detail-content tebal">
            <img src="https://images.unsplash.com/photo-1576091160550-2173dba999ef?auto=format&fit=crop&w=800" class="img-main">
            <p><?php echo $konten; ?></p>
        </div>
    </div>
</section>

<style>
/* CSS Tambahan Khusus Detail */
.container-small { max-width: 800px; margin: 0 auto; padding: 40px 20px; }
.btn-back { display: inline-block; margin-bottom: 20px; color: #007bff; text-decoration: none; font-weight: 500; }
.detail-header h1 { font-size: 32px; color: #333; margin-bottom: 10px; line-height: 1.3; }
.meta-info { color: #888; margin-bottom: 30px; font-size: 14px; }
.img-main { width: 100%; border-radius: 15px; margin-bottom: 30px; }
.detail-content p { font-size: 18px; line-height: 1.8; color: #444; }
</style>