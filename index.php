<?php include "./config/db.php"; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buku Tamu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- SweetAlert -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body class="bg-gray-100 font-sans">
    <div class="max-w-3xl mx-auto py-10 px-4">
        <a href="index.php">
            <h2 class="text-3xl font-bold text-center text-gray-800 mb-6">📖 Buku Tamu</h2>
        </a>

        <!-- Form -->
        <form id="bukuTamuForm" action="./public/proses.php" method="POST"
            class="bg-white shadow-md rounded-lg p-6 mb-8">

            <input type="text" name="nama" id="nama" placeholder="Nama" required
                class="w-full mb-4 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none">

            <input type="email" name="email" id="email" placeholder="Email" required
                class="w-full mb-4 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none">

            <textarea name="pesan" id="pesan" placeholder="Tulis pesan..." required rows="4"
                class="w-full mb-4 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none"></textarea>

            <button type="submit"
                class="w-full bg-blue-500 text-white font-semibold py-2 px-4 rounded-lg hover:bg-blue-600 transition duration-200">
                Kirim
            </button>
        </form>

    </div>

    <script>
        // Validasi input sebelum submit
        document.getElementById("bukuTamuForm").addEventListener("submit", function(e) {
            const nama = document.getElementById("nama").value.trim();
            const email = document.getElementById("email").value.trim();
            const pesan = document.getElementById("pesan").value.trim();

            // Cek field kosong
            if (!nama || !email || !pesan) {
                e.preventDefault();
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: 'Semua field wajib diisi!'
                });
                return;
            }

            // Validasi minimal nama 4 huruf
            if (nama.length < 4) {
                e.preventDefault();
                Swal.fire({
                    icon: 'warning',
                    title: 'Nama terlalu pendek',
                    text: 'Nama harus memiliki minimal 4 huruf!'
                });
                return;
            }

            // Regex email sederhana
            const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailPattern.test(email)) {
                e.preventDefault();
                Swal.fire({
                    icon: 'warning',
                    title: 'Email tidak valid',
                    text: 'Masukkan alamat email yang benar!'
                });
                return;
            }
        });

        // Cek parameter URL
        const urlParams = new URLSearchParams(window.location.search);
        const status = urlParams.get('status');

        if (status === "sukses") {
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: 'Pesan berhasil dikirim.',
                timer: 2000,
                showConfirmButton: false
            });
            // Hapus query string dari URL
            window.history.replaceState({}, document.title, window.location.pathname);
        } else if (status === "error") {
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: 'Terjadi kesalahan saat mengirim pesan.',
            });
            // Hapus query string juga
            window.history.replaceState({}, document.title, window.location.pathname);
        }
    </script>
</body>

</html>