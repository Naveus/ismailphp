<?php
$mesajID = $_GET["mesajID"];
$cevapIcerik = temizle($_GET["cevapIcerik"]);

// Update comment reply in the 'yorumlar' table with news schema columns
kayitGuncelle("yorumlar", "cevap = '$cevapIcerik'", "yorum_id = $mesajID", $conn);

yonlendir("mesajlar&islem=cevaplandi");
