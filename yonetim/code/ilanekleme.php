<?php
$edit = @$_GET["edit"];
$haberBaslik = temizle($_GET["haberBaslik"]);
$haberIcerik = temizle($_GET["haberIcerik"]);
$okunmaSayisi = temizle($_GET["okunmaSayisi"]);
$haberKaynak = temizle($_GET["haberKaynak"]);
$kategoriID = $_GET["kategoriID"];
$tarih = date("Y-m-d");

if ($edit == "True") {
    $haberID = $_GET["haberID"];
    kayitGuncelle("haberler", "haber_baslik = '$haberBaslik', haber_icerik = '$haberIcerik', okunma_sayisi = $okunmaSayisi, haber_kaynagi = '$haberKaynak', kategori_id = $kategoriID", "haber_id = $haberID", $conn);
} else {
    kayitEkle("haberler", "haber_id, haber_baslik, haber_icerik, okunma_sayisi, kategori_id, haber_kaynagi, haber_tarih", "NULL, '$haberBaslik', '$haberIcerik', $okunmaSayisi, $kategoriID, '$haberKaynak', '$tarih'", $conn);
}

yonlendir("ilanlar&islem=kaydedildi");
