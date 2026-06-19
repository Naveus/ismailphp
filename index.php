<?php
include("code/yonlendirme.php");
include("code/baglan.php");
include("code/fonksiyonlar.php");
?>
<!DOCTYPE html>
<html lang="tr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title; ?></title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css">
    <!-- Custom Style Sheet -->
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <!-- Top News Ticker (Son Dakika Bandı) -->
    <div class="top-ticker-bar">
        <div class="container d-flex align-items-center">
            <span class="ticker-title"><i class="bi bi-lightning-fill"></i> SON DAKİKA</span>
            <div class="ticker-wrap ms-3">
                <div class="ticker-content">
                    <?php
                    // Fetch latest news titles for the ticker bar
                    $ticker_sql = "SELECT haber_id, haber_baslik FROM haberler ORDER BY haber_id DESC LIMIT 5";
                    $ticker_query = mysqli_query($conn, $ticker_sql);
                    if ($ticker_query) {
                        while ($ticker_row = mysqli_fetch_array($ticker_query, MYSQLI_BOTH)) {
                            echo '<a href="?sayfa=ilandetay&ilanID=' . $ticker_row['haber_id'] . '" class="ticker-item"><i class="bi bi-chevron-right text-danger"></i> ' . $ticker_row['haber_baslik'] . '</a>';
                        }
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>

    <?php
    include("code/links.php");
    ?>

    <div class="container mt-4">
        <?php
        include("code/$dosya");
        ?>
    </div>

    <!-- Premium Footer -->
    <footer class="bg-dark text-light mt-5 py-4 border-top border-danger border-3">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start">
                    <h5 class="font-weight-bold mb-1 text-white">MYNET<span>BLOG</span></h5>
                    <small class="text-muted">En güncel gelişmeler, spor haberleri, finans dünyası ve teknoloji trendleri.</small>
                </div>
                <div class="col-md-6 text-center text-md-end mt-3 mt-md-0">
                    <small class="text-muted">Mynet Blog &copy; 2026 | Tüm Hakları Saklıdır.</small>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

    <?php
    mysqli_close($conn);
    ?>
</body>

</html>
