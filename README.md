# 📘 Website Buku Tamu

Website Buku Tamu sederhana berbasis **PHP & MySQL** yang memungkinkan pengunjung mengirimkan pesan, dan admin dapat mengelola pesan melalui halaman dashboard.

---  

## ✨ Fitur

- 📝 Form buku tamu untuk menulis nama, email, dan pesan  
- 📋 Dashboard admin untuk melihat semua pesan  
- 🗑️ Fitur hapus pesan dengan konfirmasi SweetAlert  
- 🔐 Login & Logout admin (menggunakan session PHP)  

---

## 🔑 Login Admin

Akses halaman admin melalui:

```
/admin/login.php
```

### Default akun admin:
- **Username:** admin  
- **Password:** 123456

Setelah login, admin akan diarahkan ke:
```
/admin/dashboard.php
```

Untuk logout:
```
/admin/logout.php
```

---
## 🔗 Demo Website
https://buku-tamu-php.free.nf/?i=1
## 🧱 Teknologi
- PHP 8+
- MySQL
- Tailwind CSS
- SweetAlert2
