<?php

function diziYaz($dizi)
{
    echo "<pre>";
    print_r($dizi);
    echo "</pre>";
}

function tabloOku($tablo, $conn)
{
    $sql = "SELECT * FROM $tablo";
    $ornek = mysqli_query($conn, $sql);
    $dizi=[];
    while ($row = mysqli_fetch_array($ornek, MYSQLI_BOTH)) {
        $dizi[$row[0]]=$row;
    }
    return $dizi;
}

function temizle($veri)
{
    $veri = trim($veri);
    $veri = htmlspecialchars($veri);
    return $veri;
}

function kayitEkle($tablo, $kolonlar, $degerler, $conn)
{
    $sql = "INSERT INTO $tablo ($kolonlar) VALUES ($degerler)";
    $ornek = mysqli_query($conn, $sql);
    return $ornek;
}

function kayitGuncelle($tablo, $set, $kosul, $conn)
{
    $sql = "UPDATE $tablo SET $set WHERE $kosul";
    $ornek = mysqli_query($conn, $sql);
    return $ornek;
}

function kayitSil($tablo, $kosul, $conn)
{
    $sql = "DELETE FROM $tablo WHERE $kosul";
    $ornek = mysqli_query($conn, $sql);
    return $ornek;
}

function yonlendir($sayfa)
{
    header("Location: index.php?sayfa=$sayfa");
    exit;
}
