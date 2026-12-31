<?php
abstract class User {
    private string $id;
    private string $nama;

    public function __construct(string $id, string $nama) {
        $this->id = $id;
        $this->nama = $nama;
    }

    public function getId(): string { return $this->id; }
    public function getNama(): string { return $this->nama; }

    // Abstract method yang wajib diimplementasikan kelas anak
    abstract public function getRole(): string;

    // Polimorfisme hak akses
    public function bolehHapusData(): bool {
        return false;
    }
    public function bolehAturSaldo(): bool {
        return false;
    }
}

class Owner extends User {
    public function getRole(): string { return 'owner'; }
    public function bolehHapusData(): bool { return true; }
    public function bolehAturSaldo(): bool { return true; }
}

class Kasir extends User {
    public function getRole(): string { return 'kasir'; }
}

class Pelanggan extends User {
    public function getRole(): string { return 'pelanggan'; }
}