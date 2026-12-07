# Jawaban Latihan Pertemuan 9 & 10  Web Service dan REST API

## Latihan 1: Konsep

**1. Perbedaan web service dan API**
Web service adalah layanan yang berjalan lewat jaringan (biasanya HTTP) sehingga dua aplikasi yang berbeda perangkat, lokasi, atau bahasa pemrograman bisa bertukar data. API adalah aturan dan antarmuka yang menentukan cara sebuah aplikasi meminta data atau fungsi dari aplikasi lain. Jadi API itu "pintu dan aturan mainnya", sedangkan web service adalah salah satu cara mewujudkannya lewat jaringan. Semua web service memiliki API, tetapi tidak semua API berupa web service (misalnya API sebuah library lokal).

**2. Tiga contoh API sehari-hari**
- Cuaca: aplikasi cuaca di ponsel mengambil suhu dan prakiraan dari API penyedia data cuaca (misalnya OpenWeatherMap).
- Peta: Google Maps API dipakai aplikasi ojek online untuk menampilkan peta dan menghitung rute.
- Pembayaran: toko online memakai API payment gateway (misalnya Midtrans) untuk memproses pembayaran QRIS atau transfer.

**3. Alur aplikasi mobile toko online mengambil data produk**
1. Pengguna membuka halaman produk di aplikasi mobile.
2. Aplikasi mengirim request `GET /produk.php` beserta API key/token ke server.
3. Server (PHP) memeriksa API key. Jika salah, server membalas 401.
4. Jika valid, PHP menjalankan query ke basis data MySQL.
5. MySQL mengembalikan data produk ke PHP.
6. PHP mengubah data menjadi JSON dengan `json_encode` lalu mengirim response `200 OK`.
7. Aplikasi mobile membaca JSON tersebut dan menampilkannya sebagai daftar produk.

Alurnya: Aplikasi Mobile → (HTTP request) → REST API PHP → MySQL → REST API PHP → (HTTP response JSON) → Aplikasi Mobile.

**4. Kapan memilih REST dan kapan SOAP**
Pilih REST untuk aplikasi web dan mobile modern karena sederhana, ringan, mendukung JSON, dan hanya bergantung pada HTTP sehingga cepat dibuat dan mudah dipelajari. Pilih SOAP untuk sistem enterprise formal yang membutuhkan kontrak layanan yang ketat (WSDL), format XML baku, dukungan protokol selain HTTP seperti SMTP, serta standar keamanan dan transaksi yang lebih lengkap, misalnya integrasi perbankan atau layanan pemerintah.

## Latihan 2: HTTP

| Kebutuhan | Metode | Endpoint | Status sukses |
|---|---|---|---|
| Menampilkan daftar buku | GET | `/buku.php` | 200 |
| Menambah anggota baru | POST | `/anggota.php` (body JSON) | 201 |
| Mengubah alamat anggota id 5 | PUT | `/anggota.php?id=5` (body JSON) | 200 |
| Menghapus peminjaman id 12 | DELETE | `/peminjaman.php?id=12` | 200 |

Mengakses data tanpa API key menghasilkan **401 Unauthorized**.

Catatan: tabel `anggota` pada soal hanya punya kolom `id, nama, email`, tidak ada kolom alamat. Pada implementasi, PUT yang diuji mengubah `nama` atau `email`. Jika kolom alamat ingin dipakai, tambahkan dengan `ALTER TABLE anggota ADD alamat VARCHAR(200);` dan masukkan `alamat` ke daftar kolom di `anggota.php`.

## Latihan 3: JSON

**JSON objek 1 buku**
```json
{"judul":"Laskar Pelangi","penulis":"Andrea Hirata","tahun":2005,"tersedia":true}
```

**JSON array 2 buku**
```json
[
  {"judul":"Laskar Pelangi","penulis":"Andrea Hirata","tahun":2005,"tersedia":true},
  {"judul":"Bumi Manusia","penulis":"Pramoedya Ananta Toer","tahun":1980,"tersedia":false}
]
```

**json_encode dan json_decode di PHP** (simpan sebagai `latihan_json.php`)
```php
<?php
$buku = [
    "judul"    => "Laskar Pelangi",
    "penulis"  => "Andrea Hirata",
    "tahun"    => 2005,
    "tersedia" => true
];

$json = json_encode($buku);
echo $json . "<br>";
// {"judul":"Laskar Pelangi","penulis":"Andrea Hirata","tahun":2005,"tersedia":true}

$data = json_decode($json, true);   // true = array asosiatif
echo $data["judul"];                // Laskar Pelangi
```

## Latihan 4: Rancang Endpoint

| Metode | URL | Aksi |
|---|---|---|
| GET | `/buku.php` | Daftar semua buku |
| GET | `/buku.php?id=1` | Detail satu buku |
| POST | `/buku.php` | Tambah buku (body JSON) |
| PUT | `/buku.php?id=1` | Ubah buku |
| DELETE | `/buku.php?id=1` | Hapus buku |
| GET | `/anggota.php` | Daftar semua anggota |
| GET | `/anggota.php?id=1` | Detail satu anggota |
| POST | `/anggota.php` | Tambah anggota (body JSON) |
| PUT | `/anggota.php?id=1` | Ubah anggota |
| DELETE | `/anggota.php?id=1` | Hapus anggota |
| GET | `/peminjaman.php` | Daftar semua peminjaman |
| GET | `/peminjaman.php?id=1` | Detail satu peminjaman |
| POST | `/peminjaman.php` | Tambah peminjaman (body JSON) |
| PUT | `/peminjaman.php?id=1` | Ubah peminjaman |
| DELETE | `/peminjaman.php?id=1` | Hapus peminjaman |

**Tambahan: riwayat peminjaman seorang anggota**

| Metode | URL | Aksi |
|---|---|---|
| GET | `/peminjaman.php?anggota_id=1` | Riwayat peminjaman anggota id 1 (judul buku, tanggal pinjam) |

Resource tetap `peminjaman` karena yang dikembalikan adalah data peminjaman, sedangkan `anggota_id` bertindak sebagai filter.
