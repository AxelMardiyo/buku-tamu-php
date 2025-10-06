<?php
session_start();
include "../config/db.php";

// Cek login
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

// Hapus pesan
if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);
    if ($conn->query("DELETE FROM buku_tamu WHERE id=$id")) {
        header("Location: dashboard.php?status=hapus_sukses");
        exit;
    } else {
        header("Location: dashboard.php?status=hapus_error");
        exit;
    }
}

// Ambil semua pesan
$result = $conn->query("SELECT * FROM buku_tamu ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- SweetAlert -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body class="bg-gray-100 min-h-screen">
    <div class="max-w-5xl mx-auto py-8 px-4">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-gray-800">📋 Dashboard Admin</h1>
            <a href="logout.php" class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600">Logout</a>
        </div>

        <div class="space-y-4">
            <?php while ($row = $result->fetch_assoc()): ?>
                <div class="bg-white shadow rounded-lg p-4 flex justify-between items-start">
                    <div>
                        <p class="font-semibold text-lg"><?= htmlspecialchars($row['nama']) ?></p>
                        <p class="text-sm text-gray-500"><?= htmlspecialchars($row['email']) ?></p>
                        <p class="mt-2 text-gray-700"><?= nl2br(htmlspecialchars($row['pesan'])) ?></p>
                        <small class="text-gray-400 text-xs block mt-2"><?= $row['created_at'] ?></small>
                    </div>
                    <button 
                        onclick="hapusPesan(<?= $row['id'] ?>)" 
                        class="ml-4 bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600">
                        Hapus
                    </button>
                </div>
            <?php endwhile; ?>
        </div>
    </div>

    <script>
        // Konfirmasi hapus dengan Swal
        function hapusPesan(id) {
            Swal.fire({
                title: 'Yakin hapus pesan ini?',
                text: "Data yang dihapus tidak bisa dikembalikan.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "dashboard.php?hapus=" + id;
                }
            });
        }

        // Tampilkan notifikasi sukses/error
        const urlParams = new URLSearchParams(window.location.search);
        const status = urlParams.get('status');
        if (status === "hapus_sukses") {
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: 'Pesan berhasil dihapus.',
                timer: 2000,
                showConfirmButton: false
            });
            window.history.replaceState({}, document.title, "dashboard.php");
        } else if (status === "hapus_error") {
            Swal.fire({
                icon: 'error',
                title: 'Gagal',
                text: 'Pesan gagal dihapus.'
            });
            window.history.replaceState({}, document.title, "dashboard.php");
        }
    </script>
</body>
</html>
