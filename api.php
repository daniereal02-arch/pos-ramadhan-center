<?php
// Pastikan output selalu JSON murni (tidak pernah muncul HTML <br /><b>Fatal error)
ini_set('display_errors', '0');
error_reporting(E_ALL);
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/models/User.php';
require_once __DIR__ . '/models/Produk.php';
require_once __DIR__ . '/models/Transaksi.php';
require_once __DIR__ . '/dao/ProdukDAO.php';

$action = $_GET['action'] ?? '';
$rawInput = file_get_contents('php://input');
$body = json_decode($rawInput, true) ?? [];

try {
    $pdo       = Database::getConnection();
    $produkDAO = new ProdukDAO();

    // Ambil settings dari database dengan nilai default aman
    $settingsMap = [
        'tokoNama'      => 'RAMADHAN CENTER',
        'tokoAlamat'    => 'Kotalon, Batah Timur, Kwanyar, Bangkalan',
        'codOngkirJauh' => '5000',
        'codBiaya'      => '0',
    ];
    try {
        $rowsSet = $pdo->query("SELECT kunci, nilai FROM settings")->fetchAll();
        foreach ($rowsSet as $rs) {
            if (isset($rs['kunci'])) $settingsMap[$rs['kunci']] = $rs['nilai'];
        }
    } catch (Throwable $ignore) {}

    switch ($action) {
        case 'getCustomerCatalog':
            echo json_encode([
                'tokoNama'      => $settingsMap['tokoNama'],
                'tokoAlamat'    => $settingsMap['tokoAlamat'],
                'codOngkirJauh' => (int)$settingsMap['codOngkirJauh'],
                'codBiaya'      => (int)$settingsMap['codBiaya'],
                'barangList'    => $produkDAO->getAll(),
            ]);
            break;

        case 'verifyPin':
            $pin = trim((string)($body['pin'] ?? ''));
            if ($pin === '131005') {
                $user = new Owner('USR-1', 'Riski Ramadani');
                echo json_encode(['valid' => true, 'role' => $user->getRole()]);
            } elseif ($pin === '131313') {
                $user = new Kasir('USR-2', 'Kasir Toko');
                echo json_encode(['valid' => true, 'role' => $user->getRole()]);
            } else {
                echo json_encode(['valid' => false]);
            }
            break;

        case 'getDashboardData':
            $barangList = $produkDAO->getAll();
            $trxList    = $pdo->query("SELECT * FROM transaksi ORDER BY id DESC")->fetchAll();
            $codList    = $pdo->query("SELECT * FROM pesanan_cod ORDER BY id DESC")->fetchAll();
            $supList    = $pdo->query("SELECT * FROM supplier ORDER BY nama ASC")->fetchAll();
            $pelList    = $pdo->query("SELECT * FROM pelanggan ORDER BY nama ASC")->fetchAll();
            $htgList    = $pdo->query("SELECT * FROM hutang ORDER BY id DESC")->fetchAll();
            $saldoAwal  = $pdo->query("SELECT * FROM saldo_awal")->fetchAll();

            // Normalisasi nama kolom saldo (aman untuk kolom 'saldo' maupun 'saldoAwal')
            $akunDefault = ['Cash', 'BRI', 'BSI', 'Nobu', 'DANA', 'Sidiva', 'MP Store', 'Simpel', 'Digipos', 'Lainnya'];
            $saldoMap = [];
            foreach ($akunDefault as $ak) $saldoMap[$ak] = 0;

            foreach ($saldoAwal as $s) {
                $ak = $s['akun'] ?? '';
                if ($ak !== '') {
                    $saldoMap[$ak] = (int)($s['saldo'] ?? $s['saldoAwal'] ?? 0);
                }
            }

            $today = date('Y-m-d');
            $omzetHariIni = 0; $trxHariIni = 0; $feeHariIni = 0; $totalFeeSemua = 0;
            foreach ($trxList as $t) {
                $jual  = (int)($t['totalJual'] ?? 0);
                $modal = (int)($t['totalModal'] ?? 0);
                $fee   = isset($t['fee']) ? (int)$t['fee'] : ($jual - $modal);
                $aMasuk = $t['akunMasuk'] ?? '';
                $aModal = $t['akunModal'] ?? '';

                if ($aMasuk !== '') {
                    if (!isset($saldoMap[$aMasuk])) $saldoMap[$aMasuk] = 0;
                    $saldoMap[$aMasuk] += $jual;
                }
                if ($aModal !== '') {
                    if (!isset($saldoMap[$aModal])) $saldoMap[$aModal] = 0;
                    $saldoMap[$aModal] -= $modal;
                }

                if (($t['mode'] ?? '') !== 'Mutasi') {
                    $totalFeeSemua += $fee;
                    if (($t['tanggal'] ?? '') === $today) {
                        $omzetHariIni += $jual;
                        $trxHariIni++;
                        $feeHariIni += $fee;
                    }
                }
            }

            $saldoList = [];
            $totalSaldo = 0;
            foreach ($saldoMap as $akun => $saldo) {
                $saldoList[] = ['akun' => $akun, 'saldo' => $saldo];
                $totalSaldo += $saldo;
            }

            $totalModalStok = 0;
            foreach ($barangList as $b) {
                $totalModalStok += ((int)($b['hargaModal'] ?? 0)) * ((int)($b['stok'] ?? 0));
            }
            $totalHutangAktif = 0;
            foreach ($htgList as $h) {
                $totalHutangAktif += (int)($h['sisa'] ?? 0);
            }

            echo json_encode([
                'barangList'       => $barangList,
                'trxList'          => $trxList,
                'codList'          => $codList,
                'supplierList'     => $supList,
                'pelangganList'    => $pelList,
                'hutangList'       => $htgList,
                'saldoList'        => $saldoList,
                'omzetHariIni'     => $omzetHariIni,
                'trxHariIni'       => $trxHariIni,
                'feeHariIni'       => $feeHariIni,
                'totalSaldo'       => $totalSaldo,
                'totalModalStok'   => $totalModalStok,
                'totalHutangAktif' => $totalHutangAktif,
                'totalFeeSemua'    => $totalFeeSemua,
                'settings'         => $settingsMap,
            ]);
            break;

        case 'saveBarang':
            $produk = new Produk($body);
            $produkDAO->save($produk);
            echo json_encode(['ok' => true, 'id' => $produk->getId()]);
            break;

        case 'deleteBarang':
            $produkDAO->delete($body['id'] ?? '');
            echo json_encode(['ok' => true]);
            break;

        case 'saveTransaksi':
            $items     = $body['items'] ?? [];
            $diskon    = (int)($body['diskon'] ?? 0);
            $akunMasuk = $body['akunMasuk'] ?? 'Cash';

            $trx = new TransaksiKasir($items, $diskon, 0);
            $totalJual  = $trx->hitungTotal();
            $totalModal = $trx->hitungTotalModal();

            $pdo->beginTransaction();
            try {
                foreach ($items as $it) {
                    if (!empty($it['idBarang'])) {
                        $upd = $pdo->prepare("UPDATE barang SET stok = stok - ? WHERE id = ? AND stok >= ?");
                        $upd->execute([(int)$it['qty'], $it['idBarang'], (int)$it['qty']]);
                        if ($upd->rowCount() === 0) {
                            throw new RuntimeException("Stok {$it['nama']} tidak mencukupi.");
                        }
                    }
                }
                $id = 'TRX-' . date('ymdHis');
                $namaRingkas = implode(', ', array_map(fn($x) => $x['nama'] . ' (' . $x['qty'] . 'x)', $items));
                $ins = $pdo->prepare("INSERT INTO transaksi (id, tanggal, jam, mode, nama, totalModal, totalJual, akunMasuk, akunModal)
                                      VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
                $ins->execute([$id, date('Y-m-d'), date('H:i:s'), $trx->getJenis(), $namaRingkas, $totalModal, $totalJual, $akunMasuk, '']);
                $pdo->commit();
                echo json_encode(['ok' => true, 'id' => $id]);
            } catch (Throwable $e) {
                $pdo->rollBack();
                throw $e;
            }
            break;

        case 'createCodOrder':
            $items  = $body['items'] ?? [];
            $ongkir = ($body['zonaPengiriman'] ?? 'dekat') === 'jauh' ? (int)$settingsMap['codOngkirJauh'] : 0;
            $codObj = new TransaksiCOD($items, $ongkir, (int)$settingsMap['codBiaya']);
            $totalBayar = $codObj->hitungTotal();

            $pdo->beginTransaction();
            try {
                foreach ($items as $it) {
                    if (!empty($it['idBarang'])) {
                        $upd = $pdo->prepare("UPDATE barang SET stok = stok - ? WHERE id = ? AND stok >= ?");
                        $upd->execute([(int)$it['qty'], $it['idBarang'], (int)$it['qty']]);
                        if ($upd->rowCount() === 0) {
                            throw new RuntimeException("Stok {$it['nama']} tidak mencukupi.");
                        }
                    }
                }
                $id = 'COD-' . date('ymdHis');
                $ins = $pdo->prepare("INSERT INTO pesanan_cod (id, tanggal, namaCustomer, waCustomer, alamat, itemsJson, ongkir, totalBayar, status)
                                      VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
                $ins->execute([
                    $id, date('Y-m-d'),
                    $body['namaCustomer'] ?? '', $body['waCustomer'] ?? '', $body['alamat'] ?? '',
                    json_encode($items), $ongkir, $totalBayar, 'Menunggu Konfirmasi Kasir / Owner'
                ]);
                $pdo->commit();
                echo json_encode(['ok' => true, 'id' => $id]);
            } catch (Throwable $e) {
                $pdo->rollBack();
                throw $e;
            }
            break;

        case 'updateCodStatus':
            $id     = $body['id'] ?? '';
            $status = $body['status'] ?? '';
            $upd = $pdo->prepare("UPDATE pesanan_cod SET status = ? WHERE id = ?");
            $upd->execute([$status, $id]);

            if ($status === 'Selesai') {
                $stmt = $pdo->prepare("SELECT * FROM pesanan_cod WHERE id = ?");
                $stmt->execute([$id]);
                $c = $stmt->fetch();
                if ($c) {
                    $trxId = 'TRX-COD-' . date('ymdHis');
                    $ins = $pdo->prepare("INSERT INTO transaksi (id, tanggal, jam, mode, nama, totalModal, totalJual, akunMasuk, akunModal)
                                          VALUES (?, ?, ?, 'COD', ?, 0, ?, 'Cash', '')");
                    $ins->execute([$trxId, date('Y-m-d'), date('H:i:s'), "COD: {$c['namaCustomer']}", (int)$c['totalBayar']]);
                }
            }
            echo json_encode(['ok' => true]);
            break;

        case 'saveSupplier':
            $id = !empty($body['id']) ? $body['id'] : ('SUP-' . date('ymdHis'));
            $stmt = $pdo->prepare("INSERT INTO supplier (id, nama, kontak, alamat) VALUES (?, ?, ?, ?)
                                   ON DUPLICATE KEY UPDATE nama = VALUES(nama), kontak = VALUES(kontak), alamat = VALUES(alamat)");
            $stmt->execute([$id, $body['nama'] ?? '', $body['kontak'] ?? '', $body['alamat'] ?? '']);
            echo json_encode(['ok' => true, 'id' => $id]);
            break;

        case 'deleteSupplier':
            $stmt = $pdo->prepare("DELETE FROM supplier WHERE id = ?");
            $stmt->execute([$body['id'] ?? '']);
            echo json_encode(['ok' => true]);
            break;

        case 'savePelanggan':
            $id = !empty($body['id']) ? $body['id'] : ('PEL-' . date('ymdHis'));
            $belanjaAwal = (int)($body['totalBelanjaAwal'] ?? 0);
            $poin = (int) floor($belanjaAwal / 10000);
            $stmt = $pdo->prepare("INSERT INTO pelanggan (id, nama, hp, totalBelanja, poin) VALUES (?, ?, ?, ?, ?)
                                   ON DUPLICATE KEY UPDATE nama = VALUES(nama), totalBelanja = VALUES(totalBelanja), poin = VALUES(poin)");
            $stmt->execute([$id, $body['nama'] ?? '', $body['hp'] ?? '', $belanjaAwal, $poin]);
            echo json_encode(['ok' => true, 'id' => $id]);
            break;

        case 'cekPoinMember':
            $wa = trim($body['wa'] ?? '');
            $stmt = $pdo->prepare("SELECT * FROM pelanggan WHERE hp = ? LIMIT 1");
            $stmt->execute([$wa]);
            $p = $stmt->fetch();
            if ($p) {
                echo json_encode([
                    'found' => true,
                    'nama' => $p['nama'],
                    'poin' => (int)$p['poin'],
                    'nilaiRupiah' => (int)$p['poin'] * 100
                ]);
            } else {
                echo json_encode(['found' => false, 'pesan' => 'Nomor WhatsApp belum terdaftar sebagai member.']);
            }
            break;

        case 'saveHutang':
            $id = 'HTG-' . date('ymdHis');
            $nom = (int)($body['nominal'] ?? 0);
            $stmt = $pdo->prepare("INSERT INTO hutang (id, tanggal, nama, wa, nominal, terbayar, sisa, status)
                                   VALUES (?, ?, ?, ?, ?, 0, ?, 'Belum Lunas')");
            $stmt->execute([$id, date('Y-m-d'), $body['nama'] ?? '', $body['wa'] ?? '', $nom, $nom]);
            echo json_encode(['ok' => true, 'id' => $id]);
            break;

        case 'bayarHutang':
            $id = $body['id'] ?? '';
            $bayar = (int)($body['nominal'] ?? 0);
            $stmt = $pdo->prepare("SELECT * FROM hutang WHERE id = ?");
            $stmt->execute([$id]);
            $h = $stmt->fetch();
            if (!$h) throw new RuntimeException('Data hutang tidak ditemukan.');
            $terbayar = (int)$h['terbayar'] + $bayar;
            $sisa = max(0, (int)$h['nominal'] - $terbayar);
            $status = $sisa <= 0 ? 'Lunas' : 'Cicilan';
            $upd = $pdo->prepare("UPDATE hutang SET terbayar = ?, sisa = ?, status = ? WHERE id = ?");
            $upd->execute([$terbayar, $sisa, $status, $id]);
            echo json_encode(['ok' => true, 'sisa' => $sisa, 'status' => $status]);
            break;

        case 'saveMutasi':
            $id = 'MTS-' . date('ymdHis');
            $nom = (int)($body['nominal'] ?? 0);
            $dari = $body['dariAkun'] ?? '';
            $ke = $body['keAkun'] ?? '';
            if ($dari === '' || $ke === '' || $dari === $ke) {
                throw new RuntimeException('Akun asal dan tujuan harus berbeda.');
            }
            $ins = $pdo->prepare("INSERT INTO transaksi (id, tanggal, jam, mode, nama, totalModal, totalJual, akunMasuk, akunModal)
                                  VALUES (?, ?, ?, 'Mutasi', ?, ?, ?, ?, ?)");
            $ins->execute([$id, date('Y-m-d'), date('H:i:s'), "Mutasi $dari -> $ke", $nom, $nom, $ke, $dari]);
            echo json_encode(['ok' => true, 'id' => $id]);
            break;

        case 'saveSaldoAwal':
            $akun = trim($body['akun'] ?? '');
            $nom = (int)($body['saldoAwal'] ?? 0);
            if ($akun === '') throw new RuntimeException('Pilih akun terlebih dahulu.');
            $stmt = $pdo->prepare("INSERT INTO saldo_awal (akun, saldo) VALUES (?, ?) ON DUPLICATE KEY UPDATE saldo = VALUES(saldo)");
            $stmt->execute([$akun, $nom]);
            echo json_encode(['ok' => true]);
            break;

        case 'saveSettings':
            $stmt = $pdo->prepare("INSERT INTO settings (kunci, nilai) VALUES (?, ?) ON DUPLICATE KEY UPDATE nilai = VALUES(nilai)");
            foreach (['tokoNama', 'tokoAlamat', 'codOngkirJauh'] as $k) {
                if (isset($body[$k])) $stmt->execute([$k, (string)$body[$k]]);
            }
            echo json_encode(['ok' => true]);
            break;

        default:
            http_response_code(400);
            echo json_encode(['error' => 'Aksi tidak dikenali: ' . $action]);
    }
} catch (Throwable $e) {
    http_response_code(400);
    echo json_encode(['error' => $e->getMessage()]);
}