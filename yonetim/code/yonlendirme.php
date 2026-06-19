<?php
$sayfa = @$_GET["sayfa"];

switch ($sayfa) {
    case "main":
        $dosya = "main.php";
        $title = "Yönetim Paneli";
        break;
    default:
        $dosya = "main.php";
        $title = "Yönetim Paneli";
        break;
    case "ilanlar":
        $dosya = "ilanlar.php";
        $title = "Haber Yönetimi";
        break;
    case "ilanEkle":
        $dosya = "ilanEkle.php";
        $title = "Haber Düzenle";
        break;
    case "ilanekleme":
        $dosya = "ilanekleme.php";
        $title = "Haber Kaydet";
        break;
    case "ilanSil":
        $dosya = "ilanSil.php";
        $title = "Haber Sil";
        break;
    case "kategoriler":
        $dosya = "kategoriler.php";
        $title = "Kategori Yönetimi";
        break;
    case "kategoriEkle":
        $dosya = "kategoriEkle.php";
        $title = "Kategori Düzenle";
        break;
    case "kategoriekleme":
        $dosya = "kategoriekleme.php";
        $title = "Kategori Kaydet";
        break;
    case "kategoriSil":
        $dosya = "kategoriSil.php";
        $title = "Kategori Sil";
        break;
    case "mesajlar":
        $dosya = "mesajlar.php";
        $title = "Yorum Yönetimi";
        break;
    case "mesajdetay":
        $dosya = "mesajdetay.php";
        $title = "Yorum Detayı";
        break;
    case "mesajcevapla":
        $dosya = "mesajcevapla.php";
        $title = "Yorum Cevapla";
        break;
    case "mesajSil":
        $dosya = "mesajSil.php";
        $title = "Yorum Sil";
        break;
}
