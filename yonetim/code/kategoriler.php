<a href="?sayfa=kategoriEkle" class="btn btn-danger btn-sm mb-3"><i class="bi bi-plus-circle"></i> Yeni Kategori Ekle</a>

<?php
$islem = @$_GET["islem"];
if ($islem == "kaydedildi") {
    echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill"></i> Kategori başarıyla kaydedildi.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>';
} else if ($islem == "silindi") {
    echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-trash3-fill"></i> Kategori başarıyla silindi.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>';
}

$sql = "SELECT * FROM kategoriler";
$ornek = mysqli_query($conn, $sql);

echo "<table class=\"table table-striped table-hover align-middle\" >
    <thead class=\"table-dark\">
    <tr>
      <th scope=\"col\" style=\"width: 80px;\">ID</th>
      <th scope=\"col\">Kategori Adı</th>
      <th scope=\"col\" style=\"width: 100px;\">Düzenle</th>
      <th scope=\"col\" style=\"width: 100px;\">Sil</th>
      </tr>
  </thead>";

if ($ornek) {
    while ($row = mysqli_fetch_array($ornek, MYSQLI_BOTH)) {
        $id = $row[0];
        $ad = $row["kategori_ad"];

        echo "<tr>";
        echo "<td>$id</td>";
        echo "<td><strong>$ad</strong></td>";
        echo "<td><a href=\"?sayfa=kategoriEkle&kategoriID=$id\" class=\"btn btn-warning btn-sm text-dark\"><i class=\"bi bi-pencil-fill\"></i> Düzenle</a></td>";
        echo "<td><a href=\"?sayfa=kategoriSil&kategoriID=$id\" class=\"btn btn-danger btn-sm\" onclick=\"return confirm('Bu kategoriyi silmek istediğinize emin misiniz?');\"><i class=\"bi bi-trash3-fill\"></i> Sil</a></td>";
        echo "</tr>";
    }
}
echo "</table>";
?>
