<?php
interface TransaksiInterface {
    public function hitungSubtotal(): int;
    public function hitungTotalModal(): int;
    public function hitungTotal(): int;
    public function getJenis(): string;
}