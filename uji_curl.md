# Pengujian dengan cURL (ganti localhost jika perlu)
# Di Windows CMD, pakai tanda kutip ganda dan escape: -d "{\"judul\":\"X\"}"

BASE=http://localhost/perpustakaan_api

# 1. Tanpa API key -> 401
curl -i $BASE/buku.php

# 2. Daftar buku -> 200
curl -i -H "X-API-Key: abc123" $BASE/buku.php

# 3. Satu buku -> 200 ; id tidak ada -> 404
curl -i -H "X-API-Key: abc123" "$BASE/buku.php?id=1"
curl -i -H "X-API-Key: abc123" "$BASE/buku.php?id=999"

# 4. Tambah buku -> 201 ; judul kosong -> 400
curl -i -X POST -H "X-API-Key: abc123" -H "Content-Type: application/json" \
  -d '{"judul":"Cantik Itu Luka","penulis":"Eka Kurniawan","tahun":2002}' $BASE/buku.php
curl -i -X POST -H "X-API-Key: abc123" -H "Content-Type: application/json" \
  -d '{"penulis":"Tanpa Judul"}' $BASE/buku.php

# 5. Ubah -> 200
curl -i -X PUT -H "X-API-Key: abc123" -H "Content-Type: application/json" \
  -d '{"tahun":2006}' "$BASE/buku.php?id=1"

# 6. Hapus -> 200
curl -i -X DELETE -H "X-API-Key: abc123" "$BASE/buku.php?id=4"

# 7. Anggota baru -> 201
curl -i -X POST -H "X-API-Key: abc123" -H "Content-Type: application/json" \
  -d '{"nama":"Citra","email":"citra@mail.com"}' $BASE/anggota.php

# 8. Peminjaman baru -> 201
curl -i -X POST -H "X-API-Key: abc123" -H "Content-Type: application/json" \
  -d '{"buku_id":2,"anggota_id":1,"tgl_pinjam":"2026-12-01"}' $BASE/peminjaman.php

# 9. Riwayat peminjaman anggota id 1 -> 200
curl -i -H "X-API-Key: abc123" "$BASE/peminjaman.php?anggota_id=1"
