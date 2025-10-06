<?php

$host = "localhost";
$user = "root";      // default user MySQL di Laragon
$pass = "";          // default password kosong
$db   = "bukutamu_kompak2";  // nama database kamu

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
