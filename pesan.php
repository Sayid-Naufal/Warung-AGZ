<?php
header('Content-Type: application/json; charset=utf-8');
require 'config/koneksi.php';

$data = json_decode(file_get_contents('php://input'), true);

if (!$data || empty($data['nama']) || empty($data['no_hp']) || empty($data['items']) || !is_array($data['items'])) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'message' => 'Data pesanan belum lengkap.']);
    exit;
}

$nama = trim($data['nama']);
$hp = trim($data['no_hp']);

mysqli_begin_transaction($conn);

try {
    // simpan pelanggan
    $st = mysqli_prepare($conn, 'INSERT INTO pelanggan(nama_pelanggan, no_hp) VALUES(?, ?)');
    mysqli_stmt_bind_param($st, 'ss', $nama, $hp);
    mysqli_stmt_execute($st);
    $pelanggan = (int) mysqli_insert_id($conn);

    // hitung pakai harga dari database
    $subtotal = 0;
    $valid = [];
    foreach ($data['items'] as $it) {
        $id = (int) ($it['id'] ?? 0);
        $jumlah = max(1, (int) ($it['jumlah'] ?? 1));
        $q = mysqli_query($conn, "SELECT id, harga FROM menu WHERE id = $id AND status = 'tersedia'");
        $m = mysqli_fetch_assoc($q);
        if (!$m) continue;

        $line = (int) $m['harga'] * $jumlah;
        $subtotal += $line;
        $valid[] = ['id' => $id, 'jumlah' => $jumlah, 'harga' => (int) $m['harga'], 'subtotal' => $line];
    }

    if (!$valid) throw new Exception('Menu tidak tersedia.');

    // diskon, sama dengan aturan di script.js
    $kupon = ['AGZ10' => [50, 5000, 10000], 'HEMAT5' => [5, 15000, 5000]];
    $kode = strtoupper($data['kupon'] ?? '');
    $diskon = 0;
    if (isset($kupon[$kode]) && $subtotal >= $kupon[$kode][1]) {
        $diskon = (int) min($subtotal * $kupon[$kode][0] / 100, $kupon[$kode][2]);
    }
    $total = $subtotal - $diskon;

    // simpan pesanan
    $st = mysqli_prepare($conn, 'INSERT INTO pesanan(pelanggan_id, subtotal, diskon, total) VALUES(?, ?, ?, ?)');
    mysqli_stmt_bind_param($st, 'iiii', $pelanggan, $subtotal, $diskon, $total);
    mysqli_stmt_execute($st);
    $pesanan = (int) mysqli_insert_id($conn);

    // simpan detail
    $st = mysqli_prepare($conn, 'INSERT INTO detail_pesanan(pesanan_id, menu_id, jumlah, harga, subtotal) VALUES(?, ?, ?, ?, ?)');
    foreach ($valid as $v) {
        mysqli_stmt_bind_param($st, 'iiiii', $pesanan, $v['id'], $v['jumlah'], $v['harga'], $v['subtotal']);
        mysqli_stmt_execute($st);
    }

    mysqli_commit($conn);
    echo json_encode(['ok' => true, 'pesanan_id' => $pesanan, 'total' => $total]);
} catch (Throwable $e) {
    mysqli_rollback($conn);
    http_response_code(400);
    echo json_encode(['ok' => false, 'message' => $e->getMessage()]);
}