<?php
require_once __DIR__ . '/../interfaces/TransaksiInterface.php';

abstract class BaseTransaksi implements TransaksiInterface {
    /** @var array Collection item dalam keranjang */
    protected array $items;

    public function __construct(array $items) {
        if (empty($items)) {
            throw new InvalidArgumentException('Keranjang transaksi tidak boleh kosong.');
        }
        $this->items = $items;
    }

    public function hitungSubtotal(): int {
        $total = 0;
        foreach ($this->items as $item) {
            $total += ((int)($item['hargaJual'] ?? 0)) * ((int)($item['qty'] ?? 1));
        }
        return $total;
    }

    public function hitungTotalModal(): int {
        $total = 0;
        foreach ($this->items as $item) {
            $total += ((int)($item['hargaModal'] ?? 0)) * ((int)($item['qty'] ?? 1));
        }
        return $total;
    }

    abstract public function hitungTotal(): int;
    abstract public function getJenis(): string;
}

class TransaksiKasir extends BaseTransaksi {
    private int $diskon;
    private float $ppnPersen;

    public function __construct(array $items, int $diskon = 0, float $ppnPersen = 0) {
        parent::__construct($items);
        $this->diskon = max(0, $diskon);
        $this->ppnPersen = max(0, $ppnPersen);
    }

    public function hitungTotal(): int {
        $dpp = max(0, $this->hitungSubtotal() - $this->diskon);
        $ppn = (int) round($dpp * ($this->ppnPersen / 100));
        return $dpp + $ppn;
    }

    public function getJenis(): string {
        return 'Kasir';
    }
}

class TransaksiCOD extends BaseTransaksi {
    private int $ongkir;
    private int $biayaCod;
    private int $maxNominal;

    public function __construct(array $items, int $ongkir = 0, int $biayaCod = 0, int $maxNominal = 5000000) {
        parent::__construct($items);
        $this->ongkir = max(0, $ongkir);
        $this->biayaCod = max(0, $biayaCod);
        $this->maxNominal = $maxNominal;
    }

    public function hitungTotal(): int {
        $total = $this->hitungSubtotal() + $this->ongkir + $this->biayaCod;
        if ($total > $this->maxNominal) {
            throw new RuntimeException('Nominal COD melebihi batas maksimal yang diizinkan.');
        }
        return $total;
    }

    public function getJenis(): string {
        return 'COD';
    }
}