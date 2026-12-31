<?php
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../models/Produk.php';

class ProdukDAO {
    private PDO $pdo;

    public function __construct() {
        $this->pdo = Database::getConnection();
    }

    public function getAll(): array {
        $stmt = $this->pdo->query("SELECT * FROM barang ORDER BY nama ASC");
        return $stmt->fetchAll();
    }

    public function save(Produk $produk): void {
        $sql = "INSERT INTO barang (id, nama, kategori, satuan, hargaModal, hargaJual, hargaKhusus, barcode, stok, gambar)
                VALUES (:id, :nama, :kategori, :satuan, :hargaModal, :hargaJual, :hargaKhusus, :barcode, :stok, :gambar)
                ON DUPLICATE KEY UPDATE
                    nama = VALUES(nama),
                    kategori = VALUES(kategori),
                    satuan = VALUES(satuan),
                    hargaModal = VALUES(hargaModal),
                    hargaJual = VALUES(hargaJual),
                    hargaKhusus = VALUES(hargaKhusus),
                    barcode = VALUES(barcode),
                    stok = VALUES(stok),
                    gambar = VALUES(gambar)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($produk->toArray());
    }

    public function delete(string $id): void {
        $stmt = $this->pdo->prepare("DELETE FROM barang WHERE id = ?");
        $stmt->execute([$id]);
    }
}