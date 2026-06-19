<?php
$ilanID = $_GET["ilanID"];
$gonderenAd = temizle($_GET["gonderenAd"]);
$gonderenEmail = temizle($_GET["gonderenEmail"]);
$mesajIcerik = temizle($_GET["mesajIcerik"]);
$tarih = date("Y-m-d");

// Save comments into 'yorumlar' table with news schema columns
kayitEkle("yorumlar", "yorum_id, haber_id, yazar_ad, yazar_email, yorum_icerik, yorum_tarih", "NULL, $ilanID, '$gonderenAd', '$gonderenEmail', '$mesajIcerik', '$tarih'", $conn);

header("Location: index.php?sayfa=ilandetay&ilanID=$ilanID&mesaj=ok");
exit;
