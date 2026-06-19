<?php
$kategoriler = tabloOku("kategoriler", $conn);

$ilanID = @$_GET["ilanID"];

// Increment read count (okunma_sayisi) on view
if (!is_null($ilanID)) {
    kayitGuncelle("haberler", "okunma_sayisi = okunma_sayisi + 1", "haber_id = $ilanID", $conn);
}

$sql = "SELECT * FROM haberler WHERE haber_id=$ilanID";
$ornek = mysqli_query($conn, $sql);
$row = mysqli_fetch_array($ornek, MYSQLI_BOTH);

if ($row) {
    $baslik = $row["haber_baslik"];
    $icerik = $row["haber_icerik"];
    $okunma = $row["okunma_sayisi"];
    $kaynak = $row["haber_kaynagi"];
    $tarih = $row["haber_tarih"];
    $katID = $row["kategori_id"];
    $katAd = $kategoriler[$katID]["kategori_ad"];
} else {
    echo "<div class='alert alert-danger'>Haber bulunamadı.</div>";
    return;
}

$mesajDurum = @$_GET["mesaj"];

// Function to get image based on category
if (!function_exists('getDetailHaberResim')) {
    function getDetailHaberResim($katID) {
        switch ($katID) {
            case 1:
                return 'https://images.unsplash.com/photo-1504711434969-e33886168f5c?auto=format&fit=crop&w=1200&q=80';
            case 2:
                return 'https://images.unsplash.com/photo-1461896836934-ffe607ba8211?auto=format&fit=crop&w=1200&q=80';
            case 3:
                return 'https://images.unsplash.com/photo-1611974789855-9c2a0a7236a3?auto=format&fit=crop&w=1200&q=80';
            case 4:
                return 'https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=1200&q=80';
            case 5:
                return 'https://images.unsplash.com/photo-1492684223066-81342ee5ff30?auto=format&fit=crop&w=1200&q=80';
            default:
                return 'https://images.unsplash.com/photo-1495020689067-958852a6565d?auto=format&fit=crop&w=1200&q=80';
        }
    }
}

$resim = getDetailHaberResim($katID);
?>

<div class="news-detail-container mt-3">
    <!-- Category Badge & Header Title -->
    <div class="mb-3">
        <span class="badge bg-danger px-3 py-2 text-uppercase mb-2" style="font-size: 0.8rem;"><?php echo $katAd; ?></span>
        <h1 class="display-5 font-weight-bold" style="font-weight: 800; line-height: 1.25;"><?php echo $baslik; ?></h1>
    </div>

    <!-- Metadata Row -->
    <div class="news-detail-meta d-flex flex-wrap align-items-center">
        <span class="news-detail-meta-item"><i class="bi bi-person-circle"></i> Kaynak: <strong><?php echo $kaynak; ?></strong></span>
        <span class="news-detail-meta-item"><i class="bi bi-clock"></i> Tarih: <strong><?php echo $tarih; ?></strong></span>
        <span class="news-detail-meta-item"><i class="bi bi-eye"></i> Okunma: <strong><?php echo number_format($okunma); ?> kez</strong></span>
    </div>

    <!-- Article Large Image Banner -->
    <div class="mb-4">
        <img src="<?php echo $resim; ?>" class="img-fluid rounded-3 w-100" style="max-height: 500px; object-fit: cover;" alt="<?php echo $baslik; ?>">
    </div>

    <!-- Article Content -->
    <div class="news-detail-content mb-5">
        <p class="lead" style="font-size: 1.2rem; line-height: 1.8; color: #212529; font-weight: 500;">
            <?php echo nl2br($icerik); ?>
        </p>
    </div>

    <div class="border-top pt-4">
        <a href="?sayfa=main" class="btn btn-outline-danger"><i class="bi bi-arrow-left"></i> Haber Akışına Geri Dön</a>
    </div>
</div>

<!-- Success Alerts for comment submissions -->
<?php if ($mesajDurum == "ok"): ?>
    <div class="alert alert-success mt-4"><i class="bi bi-check-circle-fill"></i> Yorumunuz başarıyla gönderildi ve incelemeye alındı.</div>
<?php endif; ?>

<!-- Comments Section (Yorumlar) -->
<div class="mt-5">
    <h3 class="mb-4 pb-2 border-bottom border-danger border-2"><i class="bi bi-chat-left-text-fill text-danger"></i> Okuyucu Yorumları</h3>
    
    <div class="mb-4">
        <?php
        $yorumlar_sql = "SELECT * FROM yorumlar WHERE haber_id=$ilanID ORDER BY yorum_id DESC";
        $yorumlar_query = mysqli_query($conn, $yorumlar_sql);
        $yorum_sayisi = 0;
        
        if ($yorumlar_query) {
            while ($yorum = mysqli_fetch_array($yorumlar_query, MYSQLI_BOTH)) {
                $yorum_sayisi++;
                $yazar = $yorum["yazar_ad"];
                $y_icerik = $yorum["yorum_icerik"];
                $y_tarih = $yorum["yorum_tarih"];
                $cevap = $yorum["cevap"];
                ?>
                <div class="comment-bubble">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="comment-author"><i class="bi bi-person-fill text-secondary"></i> <?php echo $yazar; ?></span>
                        <span class="comment-date"><i class="bi bi-calendar3"></i> <?php echo $y_tarih; ?></span>
                    </div>
                    <p class="comment-text"><?php echo nl2br(htmlspecialchars($y_icerik)); ?></p>
                    
                    <?php if (!is_null($cevap) && trim($cevap) !== ""): ?>
                        <div class="comment-reply">
                            <div class="comment-reply-author"><i class="bi bi-reply-fill"></i> Editörün Cevabı</div>
                            <p class="m-0 font-italic small" style="color: #495057;"><?php echo nl2br(htmlspecialchars($cevap)); ?></p>
                        </div>
                    <?php endif; ?>
                </div>
                <?php
            }
        }
        
        if ($yorum_sayisi == 0) {
            echo '<div class="alert alert-light text-muted border py-4 text-center"><i class="bi bi-chat-dots fs-3 mb-2 d-block"></i>Bu habere henüz yorum yapılmamış. İlk yorumu siz yazın!</div>';
        }
        ?>
    </div>
</div>

<!-- Yorum Yap Form Section -->
<div class="card border-light shadow-sm mt-4 mb-5">
    <div class="card-header bg-dark text-white py-3">
        <h4 class="mb-0"><i class="bi bi-pencil-square"></i> Bu Habere Yorum Yap</h4>
    </div>
    <div class="card-body p-4">
        <form action="index.php" method="get">
            <input type="hidden" name="sayfa" value="mesajgonder">
            <input type="hidden" name="ilanID" value="<?php echo $ilanID; ?>">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label font-weight-bold">Adınız Soyadınız</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-person"></i></span>
                        <input type="text" name="gonderenAd" id="gonderenAd" class="form-control" placeholder="Örn: Ahmet Yılmaz" required>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">E-posta Adresiniz</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                        <input type="email" name="gonderenEmail" id="gonderenEmail" class="form-control" placeholder="Örn: ahmet@example.com" required>
                    </div>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Yorumunuz</label>
                <textarea name="mesajIcerik" id="mesajIcerik" class="form-control" rows="4" placeholder="Haber hakkındaki düşüncelerinizi yazın..." required></textarea>
            </div>
            <button type="submit" class="btn btn-danger px-4 py-2"><i class="bi bi-send-fill"></i> Yorumu Gönder</button>
        </form>
    </div>
</div>
