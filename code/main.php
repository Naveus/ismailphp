<?php
$kategoriler = tabloOku("kategoriler", $conn);

// Fetch all news
$sql = "SELECT * FROM haberler ORDER BY haber_id DESC";
$ornek = mysqli_query($conn, $sql);

$haberler = [];
if ($ornek) {
    while ($row = mysqli_fetch_array($ornek, MYSQLI_BOTH)) {
        $haberler[] = $row;
    }
}

// Function to get image based on category
function getHaberResim($katID) {
    switch ($katID) {
        case 1: // Gündem
            return 'https://images.unsplash.com/photo-1504711434969-e33886168f5c?auto=format&fit=crop&w=800&q=80';
        case 2: // Spor
            return 'https://images.unsplash.com/photo-1461896836934-ffe607ba8211?auto=format&fit=crop&w=800&q=80';
        case 3: // Finans
            return 'https://images.unsplash.com/photo-1611974789855-9c2a0a7236a3?auto=format&fit=crop&w=800&q=80';
        case 4: // Teknoloji
            return 'https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=800&q=80';
        case 5: // Magazin
            return 'https://images.unsplash.com/photo-1492684223066-81342ee5ff30?auto=format&fit=crop&w=800&q=80';
        default:
            return 'https://images.unsplash.com/photo-1495020689067-958852a6565d?auto=format&fit=crop&w=800&q=80';
    }
}
?>

<!-- Headline Carousel (Manşet Slider) -->
<?php if (count($haberler) > 0): ?>
<div id="headlineCarousel" class="carousel slide headline-carousel" data-bs-ride="carousel">
    <div class="carousel-indicators">
        <?php
        $manset_sayisi = min(3, count($haberler));
        for ($i = 0; $i < $manset_sayisi; $i++) {
            $active_class = ($i === 0) ? 'class="active"' : '';
            echo '<button type="button" data-bs-target="#headlineCarousel" data-bs-slide-to="' . $i . '" ' . $active_class . '></button>';
        }
        ?>
    </div>
    <div class="carousel-inner">
        <?php
        for ($i = 0; $i < $manset_sayisi; $i++) {
            $h = $haberler[$i];
            $hID = $h["haber_id"];
            $hBaslik = $h["haber_baslik"];
            $hIcerik = $h["haber_icerik"];
            $katID = $h["kategori_id"];
            $katAd = $kategoriler[$katID]["kategori_ad"];
            $resim = getHaberResim($katID);
            $active_class = ($i === 0) ? 'active' : '';
            ?>
            <div class="carousel-item <?php echo $active_class; ?>">
                <div class="headline-item" style="background-image: url('<?php echo $resim; ?>');">
                    <div class="headline-overlay">
                        <div>
                            <span class="headline-badge"><?php echo $katAd; ?></span>
                            <h2 class="headline-title">
                                <a href="?sayfa=ilandetay&ilanID=<?php echo $hID; ?>" class="text-white text-decoration-none"><?php echo $hBaslik; ?></a>
                            </h2>
                            <p class="headline-desc d-none d-md-block"><?php echo $hIcerik; ?></p>
                        </div>
                    </div>
                </div>
            </div>
            <?php
        }
        ?>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#headlineCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#headlineCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
    </button>
</div>
<?php endif; ?>

<!-- Main Grid Layout -->
<div class="row">
    <!-- Left Column: News Grid (Haber Akışı) -->
    <div class="col-lg-8">
        <h3 class="mb-4 pb-2 border-bottom border-danger border-2"><i class="bi bi-newspaper"></i> Güncel Haberler</h3>
        <div class="row g-4">
            <?php
            // Skip the slider news on main grid to avoid duplication, or display all
            $start_index = 0; // Show all news in grid
            $count = count($haberler);
            if ($count > 0) {
                for ($i = $start_index; $i < $count; $i++) {
                    $h = $haberler[$i];
                    $hID = $h["haber_id"];
                    $hBaslik = $h["haber_baslik"];
                    $hIcerik = $h["haber_icerik"];
                    $okunma = $h["okunma_sayisi"];
                    $kaynak = $h["haber_kaynagi"];
                    $tarih = $h["haber_tarih"];
                    $katID = $h["kategori_id"];
                    $katAd = $kategoriler[$katID]["kategori_ad"];
                    $resim = getHaberResim($katID);
                    ?>
                    <div class="col-md-6">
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
                                    <a href="?sayfa=ilandetay&ilanID=<?php echo $hID; ?>"><?php echo $hBaslik; ?></a>
                                </h4>
                                <p class="news-card-desc"><?php echo $hIcerik; ?></p>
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
            } else {
                echo '<div class="col-12"><div class="alert alert-info">Henüz eklenmiş haber bulunmamaktadır.</div></div>';
            }
            ?>
        </div>
    </div>

    <!-- Right Column: Sidebar (Canlı Akış & En Çok Okunanlar) -->
    <div class="col-lg-4 mt-4 mt-lg-0">
        <!-- Live Stream Widget (Zaman Tüneli / Canlı Akış) -->
        <div class="live-stream-card mb-4">
            <div class="live-stream-header">
                <h4 class="m-0"><span class="live-indicator-dot"></span> Canlı Haber Akışı</h4>
            </div>
            <ul class="timeline">
                <?php
                // Show latest 6 news in timeline
                $timeline_count = min(6, count($haberler));
                for ($i = 0; $i < $timeline_count; $i++) {
                    $h = $haberler[$i];
                    $hID = $h["haber_id"];
                    $hBaslik = $h["haber_baslik"];
                    $tarih = $h["haber_tarih"];
                    // Create a simulated time based on ID or date
                    $time_str = substr($tarih, 5) . " - " . sprintf("%02d:00", (24 - $i * 2) % 24);
                    ?>
                    <li class="timeline-item">
                        <div class="timeline-time"><?php echo $time_str; ?></div>
                        <h5 class="timeline-title">
                            <a href="?sayfa=ilandetay&ilanID=<?php echo $hID; ?>"><?php echo $hBaslik; ?></a>
                        </h5>
                    </li>
                    <?php
                }
                ?>
            </ul>
        </div>

        <!-- Popular News Widget (En Çok Okunanlar) -->
        <div class="popular-news-card">
            <h4 class="mb-3 pb-2 border-bottom border-danger border-2"><i class="bi bi-graph-up-arrow text-danger"></i> En Çok Okunanlar</h4>
            <ul class="popular-news-list">
                <?php
                // Query database directly for most read
                $populer_sql = "SELECT * FROM haberler ORDER BY okunma_sayisi DESC LIMIT 5";
                $populer_query = mysqli_query($conn, $populer_sql);
                $index = 1;
                if ($populer_query) {
                    while ($pop = mysqli_fetch_array($populer_query, MYSQLI_BOTH)) {
                        $pID = $pop["haber_id"];
                        $pBaslik = $pop["haber_baslik"];
                        $pReads = $pop["okunma_sayisi"];
                        ?>
                        <li class="popular-news-item">
                            <div class="popular-news-number"><?php echo $index++; ?></div>
                            <div class="popular-news-content">
                                <h5 class="popular-news-title">
                                    <a href="?sayfa=ilandetay&ilanID=<?php echo $pID; ?>"><?php echo $pBaslik; ?></a>
                                </h5>
                                <span class="popular-news-reads"><i class="bi bi-eye"></i> <?php echo number_format($pReads); ?> okuma</span>
                            </div>
                        </li>
                        <?php
                    }
                }
                ?>
            </ul>
        </div>
    </div>
</div>
