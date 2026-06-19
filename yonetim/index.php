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
    <title><?php echo $title; ?> - Yönetim Paneli</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css">
    <!-- Custom Style Sheet from root -->
    <link rel="stylesheet" href="../style.css">
</head>

<body class="bg-light">
    <div class="d-flex">
        <?php
        include("code/links.php");
        ?>
        <div class="flex-grow-1 p-4" style="min-height: 100vh; overflow-y: auto;">
            <!-- Top Navbar in Admin Area -->
            <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
                <h2 class="h4 mb-0 text-dark"><i class="bi bi-shield-lock-fill text-danger"></i> Portal Kontrol Paneli</h2>
                <div class="text-muted small">
                    <i class="bi bi-clock"></i> Sunucu Saati: <?php echo date("H:i"); ?>
                </div>
            </div>
            
            <!-- Dynamic Content -->
            <?php
            include("code/$dosya");
            ?>
            
            <footer class="text-center text-muted mt-5 pt-3 border-top">
                <small>Mynet Blog Yönetim Paneli &copy; 2026</small>
            </footer>
        </div>
    </div>

    <!-- Bootstrap Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

    <?php
    mysqli_close($conn);
    ?>
</body>

</html>
