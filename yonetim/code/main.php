<?php
// Retrieve data arrays using custom functions already present in functions.php
$kategoriler = tabloOku("kategoriler", $conn);
$haberler = tabloOku("haberler", $conn);
$yorumlar = tabloOku("yorumlar", $conn);

$total_haber = count($haberler);
$total_kategori = count($kategoriler);
$total_yorum = count($yorumlar);
?>

<div class="row g-4 mb-4">
    <!-- Stat Card 1 -->
    <div class="col-md-4">
        <div class="card admin-card bg-primary text-white p-3 d-flex flex-row align-items-center justify-content-between">
            <div>
                <h6 class="text-white-50 text-uppercase mb-1 small font-weight-bold">Toplam Haber</h6>
                <h2 class="mb-0 font-weight-bold"><?php echo $total_haber; ?></h2>
            </div>
            <div class="fs-1 opacity-50"><i class="bi bi-newspaper"></i></div>
        </div>
    </div>
    <!-- Stat Card 2 -->
    <div class="col-md-4">
        <div class="card admin-card bg-success text-white p-3 d-flex flex-row align-items-center justify-content-between">
            <div>
                <h6 class="text-white-50 text-uppercase mb-1 small font-weight-bold">Kategoriler</h6>
                <h2 class="mb-0 font-weight-bold"><?php echo $total_kategori; ?></h2>
            </div>
            <div class="fs-1 opacity-50"><i class="bi bi-folder-fill"></i></div>
        </div>
    </div>
    <!-- Stat Card 3 -->
    <div class="col-md-4">
        <div class="card admin-card bg-warning text-white p-3 d-flex flex-row align-items-center justify-content-between">
            <div>
                <h6 class="text-white-50 text-uppercase mb-1 small font-weight-bold">Okuyucu Yorumları</h6>
                <h2 class="mb-0 font-weight-bold"><?php echo $total_yorum; ?></h2>
            </div>
            <div class="fs-1 opacity-50"><i class="bi bi-chat-left-text-fill"></i></div>
        </div>
    </div>
</div>

<div class="card admin-card p-4">
    <h4 class="mb-3"><i class="bi bi-speedometer2 text-danger"></i> Sistem Durumu</h4>
    <p class="text-muted">Bu panel üzerinden sitenizdeki haberleri, haber kategorilerini düzenleyebilir ve okuyuculardan gelen yorumları onaylayıp yanıtlayabilirsiniz.</p>
</div>

<div class="row mt-4">
    <div class="col-12">
        <div class="card admin-card p-4">
            <h4 class="mb-3"><i class="bi bi-newspaper text-danger"></i> Son Eklenen Haberler</h4>
            <?php include("code/ilanlar.php"); ?>
        </div>
    </div>
</div>
