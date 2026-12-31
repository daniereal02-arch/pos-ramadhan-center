CREATE DATABASE IF NOT EXISTS db_ramadhan_center;
USE db_ramadhan_center;

CREATE TABLE IF NOT EXISTS settings (
  `key` VARCHAR(50) PRIMARY KEY,
  `value` TEXT
);

INSERT IGNORE INTO settings (`key`, `value`) VALUES
('tokoNama', 'RAMADHAN CENTER'),
('tokoAlamat', 'Kotalon, Batah Timur, Kwanyar, Bangkalan'),
('tokoTelp', '085931031500'),
('strukFooter', 'Terima kasih atas kunjungan Anda! Barang yang sudah dibeli tidak dapat ditukar.'),
('qrisInfo', 'Scan QRIS Ramadhan Center di kasir / atur info di menu Pengaturan'),
('rekeningInfo', 'Cash | BRI: 610401044408539 | BSI: 7284220646 | DANA: 081515164306'),
('pinOwner', '131005'),
('pinKasir', '131313'),
('ppnAktif', 'false'),
('ppnPersen', '11'),
('loyaltyAktif', 'true'),
('loyaltyKelipatan', '10000'),
('loyaltyNilaiPoin', '100'),
('memberMinBelanjaAwal', '100000'),
('codAktif', 'true'),
('codOngkirJauh', '5000'),
('codBiaya', '0'),
('codMaxNominal', '500000');

CREATE TABLE IF NOT EXISTS barang (
  id VARCHAR(40) PRIMARY KEY,
  nama VARCHAR(120) NOT NULL,
  hargaModal INT DEFAULT 0,
  hargaJual INT DEFAULT 0,
  barcode VARCHAR(50) DEFAULT '',
  stok INT DEFAULT 0,
  gambar TEXT,
  kategori VARCHAR(50) DEFAULT 'Umum',
  satuan VARCHAR(20) DEFAULT 'pcs',
  hargaKhusus INT DEFAULT 0
);

CREATE TABLE IF NOT EXISTS supplier (
  id VARCHAR(40) PRIMARY KEY,
  nama VARCHAR(120) NOT NULL,
  kontak VARCHAR(50),
  alamat TEXT,
  catatan TEXT
);

CREATE TABLE IF NOT EXISTS pelanggan (
  id VARCHAR(40) PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  hp VARCHAR(20) UNIQUE NOT NULL,
  poin INT DEFAULT 0,
  totalBelanja INT DEFAULT 0
);

CREATE TABLE IF NOT EXISTS hutang (
  id VARCHAR(40) PRIMARY KEY,
  tanggal DATE,
  jam TIME,
  nama VARCHAR(100),
  wa VARCHAR(20),
  nominal INT DEFAULT 0,
  terbayar INT DEFAULT 0,
  sisa INT DEFAULT 0,
  status VARCHAR(30) DEFAULT 'Belum Lunas',
  catatan TEXT
);

CREATE TABLE IF NOT EXISTS saldo_awal (
  akun VARCHAR(30) PRIMARY KEY,
  saldoAwal INT DEFAULT 0
);

INSERT IGNORE INTO saldo_awal (akun, saldoAwal) VALUES
('Cash', 0), ('BRI', 0), ('BSI', 0), ('Nobu', 0), ('DANA', 0),
('Sidiva', 0), ('MP Store', 0), ('Simpel', 0), ('Digipos', 0), ('Lainnya', 0);

CREATE TABLE IF NOT EXISTS transaksi (
  id VARCHAR(40) PRIMARY KEY,
  tanggal DATE,
  jam TIME,
  inputOleh VARCHAR(30),
  mode VARCHAR(30),
  nama TEXT,
  qty INT DEFAULT 0,
  totalModal INT DEFAULT 0,
  diskon INT DEFAULT 0,
  ppn INT DEFAULT 0,
  totalJual INT DEFAULT 0,
  fee INT DEFAULT 0,
  akunMasuk VARCHAR(30),
  akunModal VARCHAR(30),
  statusFee VARCHAR(20) DEFAULT 'Gabung',
  catatan TEXT,
  idPelanggan VARCHAR(40) DEFAULT '',
  poinPakai INT DEFAULT 0,
  poinDapat INT DEFAULT 0,
  itemsJson LONGTEXT
);

CREATE TABLE IF NOT EXISTS pesanan_cod (
  id VARCHAR(40) PRIMARY KEY,
  tanggal DATE,
  jam TIME,
  status VARCHAR(60) DEFAULT 'Menunggu Konfirmasi Kasir / Owner',
  namaCustomer VARCHAR(100),
  waCustomer VARCHAR(20),
  alamat TEXT,
  itemsJson LONGTEXT,
  subtotal INT DEFAULT 0,
  ongkir INT DEFAULT 0,
  biayaCod INT DEFAULT 0,
  totalBayar INT DEFAULT 0,
  alasanBatal TEXT,
  catatanInternal TEXT,
  penerimaUang VARCHAR(50),
  nominalDiterima INT DEFAULT 0,
  waktuBayar VARCHAR(30),
  statusSetoran VARCHAR(20) DEFAULT 'Belum',
  idPelanggan VARCHAR(40) DEFAULT ''
);

UPDATE pesanan_cod SET status = 'Menunggu Konfirmasi Kasir / Owner' WHERE status = 'Menunggu konfirmasi admin';