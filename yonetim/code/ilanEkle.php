<?php
$kategoriler = tabloOku("kategoriler", $conn);

$haberID = @$_GET["haberID"];
$isEdit = !is_null($haberID) && trim($haberID) !== "";

if ($isEdit) {
    $sql = "SELECT * FROM haberler WHERE haber_id=$haberID";
    $ornek = mysqli_query($conn, $sql);
    $row = mysqli_fetch_array($ornek, MYSQLI_BOTH);
    if ($row) {
        $haberBaslik = $row["haber_baslik"];
        $haberIcerik = $row["haber_icerik"];
        $okunmaSayisi = $row["okunma_sayisi"];
        $haberKaynak = $row["haber_kaynagi"];
        $haberKategori = $row["kategori_id"];
    }
}
?>

<div class="card admin-card mt-3">
    <div class="card-header bg-dark text-white py-3">
        <h4 class="mb-0"><?php if ($isEdit) echo "<i class=\"bi bi-pencil-square\"></i> Haberi Düzenle"; else echo "<i class=\"bi bi-plus-circle\"></i> Yeni Haber Ekle"; ?></h4>
    </div>
    <div class="card-body p-4">
        <form action="index.php" method="get">
            <input type="hidden" name="sayfa" value="ilanekleme">
            <?php if ($isEdit) {
                echo '<input type="hidden" name="edit" value="True">';
                echo '<input type="hidden" name="haberID" value="' . $haberID . '">';
            } ?>
            
            <div class="mb-3">
                <label class="form-label font-weight-bold">Haber Başlığı</label>
                <input type="text" name="haberBaslik" id="haberBaslik" class="form-control" required
                    value="<?php if ($isEdit) echo htmlspecialchars($haberBaslik); ?>">
            </div>
            
            <div class="mb-3">
                <label class="form-label font-weight-bold">Haber İçeriği</label>
                <textarea name="haberIcerik" id="haberIcerik" class="form-control" rows="8" required><?php if ($isEdit) echo htmlspecialchars($haberIcerik); ?></textarea>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label font-weight-bold">Okunma Sayısı (Başlangıç)</label>
                    <input type="number" name="okunmaSayisi" id="okunmaSayisi" class="form-control" required
                        value="<?php if ($isEdit) echo $okunmaSayisi; else echo "0"; ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label font-weight-bold">Kaynak / Yazar</label>
                    <input type="text" name="haberKaynak" id="haberKaynak" class="form-control" required placeholder="Örn: AA - Ankara"
                        value="<?php if ($isEdit) echo htmlspecialchars($haberKaynak); ?>">
                </div>
            </div>
            
            <div class="mb-4">
                <label class="form-label font-weight-bold">Kategori</label>
                <select name="kategoriID" id="kategoriID" class="form-select">
                    <?php
                    foreach ($kategoriler as $kat) {
                        $katID = $kat["kategori_id"];
                        $katAd = $kat["kategori_ad"];
                        if ($isEdit && $haberKategori == $katID)
                            echo "<option value=\"$katID\" selected>$katAd</option>";
                        else
                            echo "<option value=\"$katID\">$katAd</option>";
                    }
                    ?>
                </select>
            </div>
            
            <button type="submit" class="btn btn-danger px-4"><i class="bi bi-save-fill"></i> Kaydet</button>
            <a href="?sayfa=ilanlar" class="btn btn-secondary px-4">İptal</a>
        </form>
    </div>
</div>
