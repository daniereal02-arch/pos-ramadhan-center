POS Ramadhan Center (PHP OOP & MySQL)
Aplikasi Point of Sale (POS) Ramadhan Center berbasis web yang dikembangkan sebagai proyek akhir mata kuliah Pemrograman Berorientasi Objek (Bab 1–15) di Universitas Sunan Gresik. Proyek ini memigrasikan sistem kasir ritel dan layanan konter yang sebelumnya berjalan di Google Apps Script & Google Sheets ke arsitektur PHP OOP + MySQL dengan menerapkan pola MVC (Model–View–Controller), DAO (Data Access Object), Singleton Pattern, Interface, dan Exception Handling.

Identitas Mahasiswa
Nama: Riski Ramadani
NIM: 25120062
Program Studi: Sistem Informasi
Kelas: B
Perguruan Tinggi: Universitas Sunan Gresik
Tahun Akademik: 2026–2027
Mata Kuliah: Pemrograman Berorientasi Objek (PBO) — Integrasi Konsep dalam Proyek (Bab 15)

Latar Belakang & Tujuan
Ramadhan Center adalah usaha ritel dan layanan konter di Desa Batah Timur, Kecamatan Kwanyar, Kabupaten Bangkalan, yang melayani penjualan barang fisik (ATK, aksesori gawai, perlengkapan sekolah) serta transaksi layanan digital/keuangan (pulsa, paket data, tarik tunai, transfer, dan agen BRILink/BSI Smart).
Tujuan pengembangan proyek ini:
Mengintegrasikan seluruh konsep PBO (Bab 1–14) ke dalam satu aplikasi kasir yang nyata dan berjalan penuh.
Memisahkan lapisan logika bisnis, kontrak antarmuka, akses basis data, controller API, dan tampilan web agar kode terstruktur dan mudah dirawat.
Menjamin konsistensi stok dan saldo menggunakan transaksi basis data (beginTransaction(), commit(), rollBack()).
Menyediakan dokumentasi lengkap beserta panduan instalasi agar proyek mudah dijalankan dan dinilai.

Fitur Utama Berdasarkan Peran (Role)

1. Mode Pelanggan (Publik — Tanpa Login)
Katalog produk dilengkapi badge kategori dan informasi sisa stok real-time.
Fitur pencarian barang cepat.
Keranjang belanja Cash on Delivery (COD) dengan pilihan zona pengiriman (area dekat gratis ongkir / area jauh sesuai tarif toko).
Fitur Cek Poin Member menggunakan nomor WhatsApp.

2. Mode Kasir 
Transaksi penjualan barang fisik dan layanan konter (Pulsa, Paket Data, Tarik Tunai, Transfer, dan transaksi Manual).
Manajemen pesanan COD: menerima (ACC), memproses, menyelesaikan (otomatis masuk ke riwayat transaksi & saldo), atau menolak pesanan.
Input dan edit data produk.
Pendaftaran member baru (perhitungan poin otomatis setiap kelipatan belanja Rp10.000).
Pencatatan dan pelunasan/cicilan hutang pelanggan.

3. Mode Owner 
Seluruh hak akses Kasir.
Hapus data produk dan manajemen Supplier.
Pengaturan identitas toko (nama toko, alamat, dan tarif ongkir COD area jauh).
Pemantauan Saldo 10 Akun Keuangan secara real-time: Cash, BRI, BSI, Nobu, DANA, Sidiva, MP Store, Simpel, Digipos, dan Lainnya.
Pengaturan saldo awal per akun dan fitur Mutasi Saldo antar akun.

4. Pengelolaan File CSV Produk
Download template CSV baku berisi 10 kolom (id, nama, kategori, satuan, hargaModal, hargaJual, hargaKhusus, barcode, stok, gambar).
Import CSV otomatis dengan deteksi delimiter koma (,) dan titik koma (;) agar kompatibel dengan Microsoft Excel Indonesia.
Export seluruh data produk ke format CSV.
Struktur Folder (Arsitektur MVC + DAO)

pos-ramadhan-center/
├── config/
│   └── Database.php             # Singleton Pattern & koneksi PDO MySQL
├── Interfaces/
│   └── TransaksiInterface.php   # Kontrak interface transaksi (subtotal, modal, total, jenis)
├── models/
│   ├── User.php                 # Abstract class User serta subclass Owner, Kasir, Pelanggan
│   ├── Produk.php               # Enkapsulasi data produk & validasi kurangiStok()
│   └── Transaksi.php            # BaseTransaksi, TransaksiKasir, dan TransaksiCOD
├── dao/
│   └── ProdukDAO.php            # Data Access Object (CRUD) dengan PreparedStatement
├── api.php                      # Controller REST API & global JSON exception handler
├── database.sql                 # Skema 8 tabel basis data db_ramadhan_center
└── index.html                   # View: antarmuka web responsif (Pelanggan, Kasir, Owner)



Pemetaan Konsep PBO (Bab 1–14) ke Kode Proyek
Bab
Konsep PBO
Implementasi Nyata pada POS Ramadhan Center
Bab 1–2
Kelas & Objek
Instansiasi objek Produk, Owner, Kasir, TransaksiKasir, TransaksiCOD, dan ProdukDAO.

Bab 3
Enkapsulasi
Atribut private pada models/Produk.php dengan getter/setter dan validasi stok pada method kurangiStok().

Bab 4–5
Pewarisan (Inheritance)
Owner, Kasir, dan Pelanggan mewarisi abstract class User; TransaksiKasir & TransaksiCOD mewarisi BaseTransaksi.

Bab 6
Polimorfisme
Implementasi hitungTotal() berbeda antara TransaksiKasir (diskon + PPN) dan TransaksiCOD (ongkir + biaya COD + batas maksimal).

Bab 7
Abstraksi
Kontrak Interfaces/TransaksiInterface.php dan abstract class User di models/User.php.

Bab 8
Penanganan Eksepsi
Penggunaan throw new InvalidArgumentException/RuntimeException, blok try-catch(Throwable), dan rollBack() di api.php.

Bab 9
Collection & Array
Pengelolaan array keranjang belanja ($items, staffCart, custCart) dan pemetaan saldo akun ($saldoMap).

Bab 10
Operasi Berkas (Persistence)
Fitur Download Template CSV, Import CSV otomatis, dan Export CSV 10 kolom pada index.html.

Bab 11
Basis Data & CRUD
Koneksi PDO MySQL pada config/Database.php dan pola DAO dengan PreparedStatement di dao/ProdukDAO.php.

Bab 12
Antarmuka Grafis & Event
Antarmuka interaktif index.html dengan event onclick, onsubmit, oninput, serta notifikasi toast.

Bab 13
Prinsip Desain SOLID
Single Responsibility Principle: pemisahan tugas ke folder config/, Interfaces/, models/, dao/, api.php, dan index.html.

Bab 14
Design Pattern
Singleton Pattern pada Database::getConnection() untuk memastikan hanya ada satu koneksi PDO aktif.
Ringkasan Basis Data (db_ramadhan_center)
Aplikasi menggunakan 8 tabel relasional yang didefinisikan di database.sql:
barang — Menyimpan katalog produk, harga modal/jual/khusus, barcode, stok, dan tautan gambar.
transaksi — Mencatat riwayat transaksi kasir, layanan konter, COD selesai, dan mutasi saldo.
pesanan_cod — Menyimpan pesanan COD pelanggan beserta status konfirmasi dan rincian item JSON.
supplier — Menyimpan data pemasok barang toko.
pelanggan — Menyimpan data member, nomor WhatsApp, total belanja, dan poin loyalti.
hutang — Mencatat kasbon/hutang pelanggan, cicilan terbayar, sisa hutang, dan status pelunasan.
saldo_awal — Menyimpan saldo awal masing-masing dari 10 akun keuangan.
settings — Menyimpan konfigurasi toko (tokoNama, tokoAlamat, codOngkirJauh, codBiaya).

Daftar Endpoint Utama (api.php)
Seluruh komunikasi antara index.html dan server menggunakan fetch() berformat JSON ke api.php?action=<nama_aksi>:
Action
Method
Fungsi
getCustomerCatalog
GET

Mengambil daftar produk & konfigurasi toko untuk tampilan publik.
verifyPin
POST
Memvalidasi PIN login dan mengembalikan role (owner atau kasir).
getDashboardData
GET
Mengambil seluruh data dashboard, omzet harian, stok, hutang, dan saldo 10 akun.
saveBarang / deleteBarang
POST
Menambah, memperbarui (ON DUPLICATE KEY UPDATE), atau menghapus produk.
saveTransaksi
POST
Menyimpan transaksi kasir/konter sekaligus memotong stok dalam satu transaksi DB.
createCodOrder / updateCodStatus
POST
Membuat pesanan COD baru dan memperbarui status (ACC/Selesai/Tolak).
saveSupplier / deleteSupplier
POST
Mengelola data supplier toko.
savePelanggan / cekPoinMember
POST
Mendaftarkan member baru dan mengecek poin berdasarkan nomor WhatsApp.
saveHutang / bayarHutang
POST
Mencatat hutang baru dan memproses cicilan/pelunasan hutang.
saveSaldoAwal / saveMutasi
POST
Mengatur saldo awal akun dan melakukan mutasi saldo antar akun.
saveSettings
POST
Memperbarui nama toko, alamat, dan tarif ongkir COD.
Panduan Instalasi & Cara Menjalankan (XAMPP)
Salin folder proyek ke dalam direktori htdocs XAMPP:

C:\xampp1\htdocs\pos-ramadhan-center\


Jalankan layanan XAMPP: Buka XAMPP Control Panel, lalu klik Start pada Apache dan MySQL hingga keduanya berwarna hijau.
Impor basis data:
Buka browser dan akses http://localhost/phpmyadmin.
Buat database baru dengan nama db_ramadhan_center.
Pilih database tersebut → buka tab Import → pilih file database.sql → klik Go / Import.
Jalankan aplikasi:
Buka browser dan akses:
http://localhost/pos-ramadhan-center/index.html

(Tidak perlu menjalankan npm run dev karena aplikasi berbasis PHP + MySQL yang dilayani langsung oleh Apache XAMPP.)

Kredensial Login Demo

Peran (Role)
Owner
Kasir

Pengujian & Kendala Teknis yang Telah Diselesaikan
Migrasi dari Google Apps Script ke XAMPP: Struktur logika dan penyimpanan yang semula menggunakan Google Sheets dimigrasikan penuh ke PHP OOP + MySQL.
Perintah curl di PowerShell VS Code: Menggunakan curl.exe agar tidak bentrok dengan alias Invoke-WebRequest bawaan PowerShell.
Error Failed opening required 'TransaksiInterface.php': Menyesuaikan nama folder menjadi Interfaces/ agar cocok dengan jalur require_once di models/Transaksi.php.
Error Unexpected token '<' is not valid JSON: Menambahkan ini_set('display_errors', '0'), global try-catch(Throwable) yang selalu mengembalikan JSON murni, serta normalisasi pembacaan kolom saldo / saldoAwal pada tabel saldo_awal.
Perbedaan Pemisah CSV di Excel: Menambahkan deteksi delimiter otomatis (, dan ;) pada fungsi import CSV di index.html.
