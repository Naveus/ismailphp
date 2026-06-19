<?php
$sayfa = @$_GET["sayfa"];

switch ($sayfa) {
    case "main":
        $dosya = "main.php";
        $title = "Anasayfa - Mynet Blog";
        break;
    default:
        $dosya = "main.php";
        $title = "Anasayfa - Mynet Blog";
        break;
    case "ilandetay":
        $dosya = "ilandetay.php";
        $title = "Haber Detayı - Mynet Blog";
        break;
    case "kategori":
        $dosya = "kategori.php";
        $title = "Kategori - Mynet Blog";
        break;
    case "mesajgonder":
        $dosya = "mesajgonder.php";
        $title = "Yorum Gönder - Mynet Blog";
        break;
}
