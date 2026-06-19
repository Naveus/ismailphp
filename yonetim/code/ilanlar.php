<a href="?sayfa=ilanEkle" class="btn btn-danger btn-sm mb-3"><i class="bi bi-plus-circle"></i> Yeni Haber Ekle</a>

<?php
$islem = @$_GET["islem"];
if ($islem == "kaydedildi") {
    echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill"></i> Haber başarıyla kaydedildi.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>';
} else if ($islem == "silindi") {
    echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-trash3-fill"></i> Haber başarıyla silindi.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>';
}

$kategoriler = tabloOku("kategoriler", $conn);

// Fetch all news articles from the new database table
$sql = "SELECT * FROM haberler ORDER BY haber_id DESC";
$ornek = mysqli_query($conn, $sql);

echo "<table class=\"table table-striped table-hover align-middle\" >
    <thead class=\"table-dark\">
    <tr>
      <th scope=\"col\">Haber Başlığı</th>
      <th scope=\"col\">Kategori</th>
      <th scope=\"col\">Kaynak / Yazar</th>
      <th scope=\"col\">Okunma Sayısı</th>
      <th scope=\"col\">Yayın Tarihi</th>
      <th scope=\"col\" style=\"width: 80px;\">Düzenle</th>
      <th scope=\"col\" style=\"width: 80px;\">Sil</th>
      </tr>
  </thead>";

if ($ornek) {
    while ($row = mysqli_fetch_array($ornek, MYSQLI_BOTH)) {
        $id = $row["haber_id"];
        $baslik = $row["haber_baslik"];
        $okunma = $row["okunma_sayisi"];
        $kaynak = $row["haber_kaynagi"];
        $tarih = $row["haber_tarih"];
        $katID = $row["kategori_id"];
        
        if (isset($kategoriler[$katID])) {
            $katAd = $kategoriler[$katID]["kategori_ad"];
        } else {
            $katAd = "Bilinmiyor";
        }

        echo "<tr>";
        echo "<td><strong>$baslik</strong></td>";
        echo "<td><span class=\"badge bg-secondary\">$katAd</span></td>";
        echo "<td>$kaynak</td>";
        echo "<td>" . number_format($okunma) . " okuma</td>";
        echo "<td>$tarih</td>";
        echo "<td><a href=\"?sayfa=ilanEkle&haberID=$id\" class=\"btn btn-warning btn-sm text-dark\"><i class=\"bi bi-pencil-fill\"></i></a></td>";
        echo "<td><a href=\"?sayfa=ilanSil&haberID=$id\" class=\"btn btn-danger btn-sm\" onclick=\"return confirm('Bu haberi silmek istediğinize emin misiniz?');\"><i class=\"bi bi-trash3-fill\"></i></a></td>";
        echo "</tr>";
    }
}
echo "</table>";
?>
