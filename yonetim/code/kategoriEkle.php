<?php
$kategoriID = @$_GET["kategoriID"];
$isEdit = !is_null($kategoriID) && trim($kategoriID) !== "";

if ($isEdit) {
    $sql = "SELECT * FROM kategoriler WHERE kategori_id=$kategoriID";
    $ornek = mysqli_query($conn, $sql);
    $row = mysqli_fetch_array($ornek, MYSQLI_BOTH);
    if ($row) {
        $kategoriAd = $row["kategori_ad"];
    }
}
?>

<div class="card admin-card mt-3">
    <div class="card-header bg-dark text-white py-3">
        <h4 class="mb-0"><?php if ($isEdit) echo "<i class=\"bi bi-pencil-square\"></i> Kategori Düzenle"; else echo "<i class=\"bi bi-plus-circle\"></i> Yeni Kategori Ekle"; ?></h4>
    </div>
    <div class="card-body p-4">
        <form action="index.php" method="get">
            <input type="hidden" name="sayfa" value="kategoriekleme">
            <?php if ($isEdit) {
                echo '<input type="hidden" name="edit" value="True">';
                echo '<input type="hidden" name="kategoriID" value="' . $kategoriID . '">';
            } ?>
            <div class="mb-4">
                <label class="form-label font-weight-bold">Kategori Adı</label>
                <input type="text" name="kategoriAd" id="kategoriAd" class="form-control" required placeholder="Örn: Teknoloji, Finans vb."
                    value="<?php if ($isEdit) echo htmlspecialchars($kategoriAd); ?>">
            </div>
            <button type="submit" class="btn btn-danger px-4"><i class="bi bi-save-fill"></i> Kaydet</button>
            <a href="?sayfa=kategoriler" class="btn btn-secondary px-4">İptal</a>
        </form>
    </div>
</div>
