<?php
$kategoriler = tabloOku("kategoriler", $conn);
?>
<nav class="navbar navbar-expand-lg navbar-mynet">
    <div class="container">
        <a class="navbar-brand" href="?sayfa=main">MYNET<span>BLOG</span></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link" href="?sayfa=main">Tüm Haberler</a>
                </li>
                <?php
                foreach ($kategoriler as $kat) {
                    $katID = $kat["kategori_id"];
                    $katAd = $kat["kategori_ad"];
                    echo "<li class=\"nav-item\"><a class=\"nav-link\" href=\"?sayfa=kategori&kategoriID=$katID\">$katAd</a></li>";
                }
                ?>
            </ul>
            <div class="d-flex align-items-center">
                <a href="yonetim/" class="btn btn-danger btn-sm text-white px-3 font-weight-bold" style="border-radius: 20px;">
                    <i class="bi bi-gear-fill"></i> Yönetim Paneli
                </a>
            </div>
        </div>
    </div>
</nav>
