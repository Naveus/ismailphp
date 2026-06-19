<?php

$kategoriID = @$_GET["kategoriID"];
kayitSil("kategoriler", "kategori_id = $kategoriID", $conn);

yonlendir("kategoriler&islem=silindi");
