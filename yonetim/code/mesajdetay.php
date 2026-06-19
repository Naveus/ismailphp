<?php
$haberler = tabloOku("haberler", $conn);

$mesajID = @$_GET["mesajID"];
$sql = "SELECT * FROM yorumlar WHERE yorum_id=$mesajID";
$ornek = mysqli_query($conn, $sql);
$row = mysqli_fetch_array($ornek, MYSQLI_BOTH);

if ($row) {
    $ilanID = $row["haber_id"];
    $gonderenAd = $row["yazar_ad"];
    $gonderenEmail = $row["yazar_email"];
    $mesajIcerik = $row["yorum_icerik"];
    $tarih = $row["yorum_tarih"];
    $cevap = $row["cevap"];
} else {
    echo "<div class='alert alert-danger'>Yorum bulunamadı.</div>";
    return;
}

if (isset($haberler[$ilanID])) {
    $ilanBaslik = $haberler[$ilanID]["haber_baslik"];
} else {
    $ilanBaslik = "<span class='text-muted'>Silinmiş Haber</span>";
}
?>

<div class="card admin-card mt-3">
    <div class="card-header bg-dark text-white py-3">
        <h4 class="mb-0"><i class="bi bi-chat-left-dots-fill"></i> Yorum Detayı</h4>
    </div>
    <div class="card-body p-4">
        <table class="table table-bordered">
            <tr>
                <td style="width: 200px;"><strong><i class="bi bi-newspaper"></i> İlgili Haber</strong></td>
                <td><?php echo $ilanBaslik; ?></td>
            </tr>
            <tr>
                <td><strong><i class="bi bi-person-fill"></i> Gönderen Adı</strong></td>
                <td><?php echo htmlspecialchars($gonderenAd); ?></td>
            </tr>
            <tr>
                <td><strong><i class="bi bi-envelope-fill"></i> E-posta</strong></td>
                <td><a href="mailto:<?php echo $gonderenEmail; ?>"><?php echo htmlspecialchars($gonderenEmail); ?></a></td>
            </tr>
            <tr>
                <td><strong><i class="bi bi-calendar3"></i> Gönderim Tarihi</strong></td>
                <td><?php echo $tarih; ?></td>
            </tr>
            <tr>
                <td><strong><i class="bi bi-chat-left-quote-fill"></i> Yorum İçeriği</strong></td>
                <td><?php echo nl2br(htmlspecialchars($mesajIcerik)); ?></td>
            </tr>
        </table>
    </div>
</div>

<?php if (!is_null($cevap) && trim($cevap) !== "") { ?>
<div class="card admin-card mt-4 border-success">
    <div class="card-header bg-success text-white py-2">
        <h5 class="mb-0 fs-6"><i class="bi bi-check-circle-fill"></i> Mevcut Yanıt</h5>
    </div>
    <div class="card-body p-3">
        <p class="mb-0 text-dark"><?php echo nl2br(htmlspecialchars($cevap)); ?></p>
    </div>
</div>
<?php } ?>

<div class="card admin-card mt-4 mb-5">
    <div class="card-header bg-danger text-white py-3">
        <h5 class="mb-0"><i class="bi bi-reply-fill"></i> Editör Yanıtı Yaz / Düzenle</h5>
    </div>
    <div class="card-body p-4">
        <form action="index.php" method="get">
            <input type="hidden" name="sayfa" value="mesajcevapla">
            <input type="hidden" name="mesajID" value="<?php echo $mesajID; ?>">
            <div class="mb-3">
                <label class="form-label font-weight-bold">Yanıtınız</label>
                <textarea name="cevapIcerik" id="cevapIcerik" class="form-control" rows="5" placeholder="Okuyucunun yorumuna verilecek resmi cevabı buraya yazın..." required><?php if (!is_null($cevap)) echo htmlspecialchars($cevap); ?></textarea>
            </div>
            <button type="submit" class="btn btn-danger px-4"><i class="bi bi-send-fill"></i> Yanıtı Gönder / Güncelle</button>
            <a href="?sayfa=mesajlar" class="btn btn-secondary px-4">Geri Dön</a>
        </form>
    </div>
</div>
