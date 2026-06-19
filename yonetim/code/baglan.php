<?php
$host = "sql104.infinityfree.com";
$user = "if0_42208386";
$pass = "160724Asay";
$db = "if0_42208386_MynetTest";

$conn = mysqli_connect($host, $user, $pass, $db);
mysqli_set_charset($conn, "utf8mb4");

if (!$conn) {
    print('Connection error: ' . mysqli_connect_error());
}
