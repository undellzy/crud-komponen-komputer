TUGAS AKHIR CRUD - ABSEN 19
Aplikasi Manajemen Data Komponen Komputer
Teknologi: PHP Native, MySQLi, MySQL, Bootstrap 5.

CARA MENJALANKAN:
1. Ekstrak folder crud_komponen_komputer ke dalam folder htdocs XAMPP.
2. Jalankan Apache dan MySQL dari XAMPP.
3. Buka http://localhost/phpmyadmin
4. Pilih menu Import, lalu impor file database.sql dari folder proyek.
   File tersebut akan membuat database db_komponen_komputer beserta tabel users dan komponen.
5. Jika konfigurasi MySQL berbeda, sesuaikan host, user, password, dan database di config/koneksi.php.
6. Buka http://localhost/crud_komponen_komputer/login.php

LOGIN AWAL:
Username: admin
Password: password

FITUR:
- Login dan logout
- Dashboard jumlah komponen dan total nilai harga
- Read dan pencarian data
- Tambah komponen
- Edit komponen
- Hapus komponen dengan konfirmasi
- Validasi input, prepared statement, output escaping, dan token CSRF

FIELD DATA KOMPONEN:
- Kode komponen
- Nama komponen
- Jenis komponen
- Harga

CATATAN:
Bootstrap dimuat melalui CDN sehingga koneksi internet diperlukan untuk tampilan Bootstrap.
Ganti password akun awal setelah login jika aplikasi akan digunakan lebih lanjut.
