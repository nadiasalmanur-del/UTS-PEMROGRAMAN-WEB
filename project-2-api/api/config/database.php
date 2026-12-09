<?php
$host = "sql201.infinityfree.com";
$user = "if0_43652464";
$pass = "Nadiacantik05";
$db   = "if0_43652464_fourtime";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die(json_encode([
        "status" => false,
        "message" => "Koneksi database gagal"
    ]));
}
?>
