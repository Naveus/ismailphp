<?php
// Retrieve news list using custom function to map comment to its article title
$haberler = tabloOku("haberler", $conn);

// Fetch comments from 'yorumlar' table ordered by newest first
$sql = "SELECT * FROM yorumlar ORDER BY yorum_id DESC";
$ornek = mysqli_query($conn, $sql);
?>

<h4 class="mb-3"><i class="bi bi-chat-left-text-fill text-danger"></i> Okuyucu Yorumları</h4>

<?php
$islem = @$_GET["islem"];
if ($islem == "cevaplandi") {
    echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-reply-fill"></i> Yorum başarıyla yanıtlandı.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>';
} else if ($islem == "silindi") {
    echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-trash3-fill"></i> Yorum başarıyla silindi.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>';
}
?>

<?php
echo "<table class=\"table table-striped table-hover align-middle\" >
    <thead class=\"table-dark\">
    <tr>
      <th scope=\"col\">Haber</th>
      <th scope=\"col\">Yazan</th>
      <th scope=\"col\">E-posta</th>
      <th scope=\"col\">Tarih</th>
      <th scope=\"col\">Durum</th>
      <th scope=\"col\" style=\"width: 100px;\">Cevap Yaz</th>
      <th scope=\"col\" style=\"width: 80px;\">Sil</th>
      </tr>
  </thead>";

if ($ornek) {
    while ($row = mysqli_fetch_array($ornek, MYSQLI_BOTH)) {
        $mesajID = $row["yorum_id"];
        $ilanID = $row["haber_id"];
        $gonderenAd = $row["yazar_ad"];
        $gonderenEmail = $row["yazar_email"];
        $tarih = $row["yorum_tarih"];
        $cevap = $row["cevap"];

        if (isset($haberler[$ilanID])) {
            $ilanBaslik = $haberler[$ilanID]["haber_baslik"];
        } else {
            $ilanBaslik = "<span class=\"text-muted\">Silinmiş Haber</span>";
        }

        if (is_null($cevap) || trim($cevap) === "") {
            $durum = "<span class=\"badge bg-warning text-dark\"><i class=\"bi bi-hourglass-split\"></i> Cevaplanmadı</span>";
        } else {
            $durum = "<span class=\"badge bg-success\"><i class=\"bi bi-check-circle-fill\"></i> Cevaplandı</span>";
        }

        echo "<tr>";
        echo "<td><small><strong>$ilanBaslik</strong></small></td>";
        echo "<td><strong>$gonderenAd</strong></td>";
        echo "<td>$gonderenEmail</td>";
        echo "<td>$tarih</td>";
        echo "<td>$durum</td>";
        echo "<td><a href=\"?sayfa=mesajdetay&mesajID=$mesajID\" class=\"btn btn-sm btn-primary\"><i class=\"bi bi-reply-fill\"></i> Detay</a></td>";
        echo "<td><a href=\"?sayfa=mesajSil&mesajID=$mesajID\" class=\"btn btn-sm btn-danger\" onclick=\"return confirm('Bu yorumu silmek istediğinize emin misiniz?');\"><i class=\"bi bi-trash3-fill\"></i></a></td>";
        echo "</tr>";
    }
}
echo "</table>";
?>
