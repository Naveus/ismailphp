<?php
$mesajID = @$_GET["mesajID"];
if (!is_null($mesajID) && trim($mesajID) !== "") {
    kayitSil("yorumlar", "yorum_id = $mesajID", $conn);
}

yonlendir("mesajlar&islem=silindi");
