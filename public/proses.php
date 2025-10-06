<?php
include "../config/db.php";

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $nama  = trim($_POST['nama']);
    $email = trim($_POST['email']);
    $pesan = trim($_POST['pesan']);

    // Validasi sederhana (nama minimal 4 karakter & email valid)
    if (strlen($nama) < 4) {
        header("Location: ../index.php?status=namakurus");
        exit;
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header("Location: ../index.php?status=emailinvalid");
        exit;
    }

    // Gunakan prepared statement biar lebih aman
    $stmt = $conn->prepare("INSERT INTO buku_tamu (nama, email, pesan) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $nama, $email, $pesan);

    if ($stmt->execute()) {
        // redirect dengan status sukses
        header("Location: ../index.php?status=sukses");
        exit;
    } else {
        // redirect dengan status error
        header("Location: ../index.php?status=error");
        exit;
    }

    $stmt->close();
}
