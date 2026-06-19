<?php
$haberID = @$_GET["haberID"];
if (!is_null($haberID) && trim($haberID) !== "") {
    kayitSil("haberler", "haber_id = $haberID", $conn);
}

yonlendir("ilanlar&islem=silindi");
