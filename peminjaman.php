<?php
require 'config.php';

// GET /peminjaman.php?anggota_id=1 -> riwayat peminjaman satu anggota (dengan JOIN)
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    cekApiKey();
    $sql = "SELECT p.id, p.tgl_pinjam, b.judul, b.penulis, a.nama AS peminjam
            FROM peminjaman p
            JOIN buku b    ON b.id = p.buku_id
            JOIN anggota a ON a.id = p.anggota_id";
    $param = [];
    if (isset($_GET['id'])) {
        $sql .= " WHERE p.id = ?";
        $param[] = (int)$_GET['id'];
    } elseif (isset($_GET['anggota_id'])) {
        $sql .= " WHERE p.anggota_id = ?";
        $param[] = (int)$_GET['anggota_id'];
    }
    $sql .= " ORDER BY p.tgl_pinjam DESC";
    $st = db()->prepare($sql);
    $st->execute($param);
    $hasil = $st->fetchAll();

    if (isset($_GET['id'])) {
        $hasil ? respond(200, $hasil[0]) : respond(404, ['error' => 'Data tidak ditemukan']);
    }
    if (isset($_GET['anggota_id']) && !$hasil) {
        respond(404, ['error' => 'Belum ada riwayat peminjaman untuk anggota ini']);
    }
    respond(200, $hasil);
}

crud('peminjaman', ['buku_id', 'anggota_id', 'tgl_pinjam'], ['buku_id', 'anggota_id', 'tgl_pinjam']);
