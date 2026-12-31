<?php
class Produk {
    private string $id;
    private string $nama;
    private string $kategori;
    private string $satuan;
    private int $hargaModal;
    private int $hargaJual;
    private int $hargaKhusus;
    private string $barcode;
    private int $stok;
    private string $gambar;

    public function __construct(array $data) {
        $this->id          = $data['id'] ?? ('BRG-' . date('ymdHis'));
        $this->nama        = trim($data['nama'] ?? '');
        $this->kategori    = trim($data['kategori'] ?? 'Umum');
        $this->satuan      = trim($data['satuan'] ?? 'pcs');
        $this->hargaModal  = max(0, (int)($data['hargaModal'] ?? 0));
        $this->hargaJual   = max(0, (int)($data['hargaJual'] ?? 0));
        $this->hargaKhusus = max(0, (int)($data['hargaKhusus'] ?? 0));
        $this->barcode     = trim($data['barcode'] ?? '');
        $this->stok        = max(0, (int)($data['stok'] ?? 0));
        $this->gambar      = trim($data['gambar'] ?? '');

        if ($this->nama === '') {
            throw new InvalidArgumentException('Nama produk tidak boleh kosong.');
        }
    }

    // Getter
    public function getId(): string { return $this->id; }
    public function getNama(): string { return $this->nama; }
    public function getKategori(): string { return $this->kategori; }
    public function getSatuan(): string { return $this->satuan; }
    public function getHargaModal(): int { return $this->hargaModal; }
    public function getHargaJual(): int { return $this->hargaJual; }
    public function getHargaKhusus(): int { return $this->hargaKhusus; }
    public function getBarcode(): string { return $this->barcode; }
    public function getStok(): int { return $this->stok; }
    public function getGambar(): string { return $this->gambar; }

    // Enkapsulasi perubahan stok dengan validasi eksepsi
    public function kurangiStok(int $qty): void {
        if ($qty <= 0) {
            throw new InvalidArgumentException('Jumlah pembelian harus lebih dari 0.');
        }
        if ($qty > $this->stok) {
            throw new RuntimeException("Stok {$this->nama} tidak mencukupi (sisa: {$this->stok}).");
        }
        $this->stok -= $qty;
    }

    public function toArray(): array {
        return [
            'id'          => $this->id,
            'nama'        => $this->nama,
            'kategori'    => $this->kategori,
            'satuan'      => $this->satuan,
            'hargaModal'  => $this->hargaModal,
            'hargaJual'   => $this->hargaJual,
            'hargaKhusus' => $this->hargaKhusus,
            'barcode'     => $this->barcode,
            'stok'        => $this->stok,
            'gambar'      => $this->gambar,
        ];
    }
}