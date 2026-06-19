<?php
$kategoriler = tabloOku("kategoriler", $conn);

$kategoriID = @$_GET["kategoriID"];
if (isset($kategoriler[$kategoriID])) {
    $katAd = $kategoriler[$kategoriID]["kategori_ad"];
} else {
    $katAd = "Bilinmeyen Kategori";
}

$sql = "SELECT * FROM haberler WHERE kategori_id=$kategoriID ORDER BY haber_id DESC";
$ornek = mysqli_query($conn, $sql);

// Function to get image based on category (local version to avoid function redeclaration)
if (!function_exists('getKategoriHaberResim')) {
    function getKategoriHaberResim($katID) {
        switch ($katID) {
            case 1:
                return 'https://images.unsplash.com/photo-1504711434969-e33886168f5c?auto=format&fit=crop&w=800&q=80';
            case 2:
                return 'https://images.unsplash.com/photo-1461896836934-ffe607ba8211?auto=format&fit=crop&w=800&q=80';
            case 3:
                return 'https://images.unsplash.com/photo-1611974789855-9c2a0a7236a3?auto=format&fit=crop&w=800&q=80';
            case 4:
                return 'https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=800&q=80';
            case 5:
                return 'https://images.unsplash.com/photo-1492684223066-81342ee5ff30?auto=format&fit=crop&w=800&q=80';
            default:
                return 'https://images.unsplash.com/photo-1495020689067-958852a6565d?auto=format&fit=crop&w=800&q=80';
        }
    }
}
?>

<div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom border-danger border-2">
    <h3 class="m-0"><i class="bi bi-folder2-open text-danger"></i> <?php echo $katAd; ?> Haberleri</h3>
    <a href="?sayfa=main" class="btn btn-outline-danger btn-sm"><i class="bi bi-arrow-left"></i> Tüm Haberler</a>
</div>

<div class="row g-4">
    <?php
    $has_news = false;
    if ($ornek) {
        while ($row = mysqli_fetch_array($ornek, MYSQLI_BOTH)) {
            $has_news = true;
            $hID = $row["haber_id"];
            $baslik = $row["haber_baslik"];
            $icerik = $row["haber_icerik"];
            $okunma = $row["okunma_sayisi"];
            $kaynak = $row["haber_kaynagi"];
            $tarih = $row["haber_tarih"];
            $resim = getKategoriHaberResim($kategoriID);
            ?>
            <div class="col-md-6 col-lg-4">
                <div class="news-card">
                    <div class="news-card-img-wrap" style="background-image: url('<?php echo $resim; ?>');">
                        <span class="news-card-badge"><?php echo $katAd; ?></span>
                    </div>
                    <div class="news-card-body">
                        <div class="news-card-meta">
                            <span><i class="bi bi-person"></i> <?php echo $kaynak; ?></span>
                            <span><i class="bi bi-calendar"></i> <?php echo $tarih; ?></span>
                        </div>
                        <h4 class="news-card-title">
                            <a href="?sayfa=ilandetay&ilanID=<?php echo $hID; ?>"><?php echo $baslik; ?></a>
                        </h4>
                        <p class="news-card-desc"><?php echo $icerik; ?></p>
                        <hr>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted small"><i class="bi bi-eye"></i> <?php echo number_format($okunma); ?> Okuma</span>
                            <a href="?sayfa=ilandetay&ilanID=<?php echo $hID; ?>" class="btn btn-sm btn-outline-danger">Detaylar <i class="bi bi-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
            <?php
        }
    }
    
    if (!$has_news) {
        echo '<div class="col-12"><div class="alert alert-info py-4 text-center"><i class="bi bi-info-circle fs-3 mb-2 d-block"></i>Bu kategoride henüz haber eklenmemiş.</div></div>';
    }
    ?>
</div>
