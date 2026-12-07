<?php
// Konfigurasi XAMPP default: user root, tanpa password
const DB_HOST = 'localhost';
const DB_NAME = 'perpustakaan';
const DB_USER = 'root';
const DB_PASS = '';
const API_KEY = 'abc123';

header('Content-Type: application/json; charset=UTF-8');

function respond(int $kode, $data): void {
    http_response_code($kode);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function db(): PDO {
    try {
        return new PDO(
            'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
            DB_USER, DB_PASS,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
             PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
        );
    } catch (PDOException $e) {
        respond(500, ['error' => 'Koneksi database gagal']);
    }
}

function cekApiKey(): void {
    $key = $_SERVER['HTTP_X_API_KEY'] ?? '';
    if (!hash_equals(API_KEY, $key)) {
        respond(401, ['error' => 'API key salah atau tidak ada']);
    }
}

function getBody(): array {
    $data = json_decode(file_get_contents('php://input'), true);
    return is_array($data) ? $data : [];
}

// Handler CRUD generik untuk satu tabel (nama tabel/kolom dari kode, bukan input user)
function crud(string $tabel, array $kolom, array $wajib): void {
    cekApiKey();
    $pdo    = db();
    $method = $_SERVER['REQUEST_METHOD'];
    $id     = isset($_GET['id']) ? (int)$_GET['id'] : null;

    try {
        switch ($method) {
            case 'GET':
                if ($id) {
                    $st = $pdo->prepare("SELECT * FROM $tabel WHERE id = ?");
                    $st->execute([$id]);
                    $row = $st->fetch();
                    $row ? respond(200, $row) : respond(404, ['error' => 'Data tidak ditemukan']);
                }
                respond(200, $pdo->query("SELECT * FROM $tabel ORDER BY id")->fetchAll());

            case 'POST':
                $body = getBody();
                foreach ($wajib as $k) {
                    if (!isset($body[$k]) || trim((string)$body[$k]) === '') {
                        respond(400, ['error' => "Field '$k' wajib diisi"]);
                    }
                }
                $isi = array_intersect_key($body, array_flip($kolom));
                $sql = "INSERT INTO $tabel (" . implode(',', array_keys($isi)) . ") VALUES ("
                     . implode(',', array_fill(0, count($isi), '?')) . ")";
                $pdo->prepare($sql)->execute(array_values($isi));
                respond(201, ['pesan' => 'Data dibuat', 'id' => (int)$pdo->lastInsertId()]);

            case 'PUT':
                if (!$id) respond(400, ['error' => 'Parameter id wajib']);
                $cek = $pdo->prepare("SELECT id FROM $tabel WHERE id = ?");
                $cek->execute([$id]);
                if (!$cek->fetch()) respond(404, ['error' => 'Data tidak ditemukan']);

                $isi = array_intersect_key(getBody(), array_flip($kolom));
                if (!$isi) respond(400, ['error' => 'Tidak ada data untuk diubah']);
                $set = implode(',', array_map(fn($k) => "$k = ?", array_keys($isi)));
                $pdo->prepare("UPDATE $tabel SET $set WHERE id = ?")
                    ->execute([...array_values($isi), $id]);
                respond(200, ['pesan' => 'Data diubah']);

            case 'DELETE':
                if (!$id) respond(400, ['error' => 'Parameter id wajib']);
                $st = $pdo->prepare("DELETE FROM $tabel WHERE id = ?");
                $st->execute([$id]);
                $st->rowCount() ? respond(200, ['pesan' => 'Data dihapus'])
                                : respond(404, ['error' => 'Data tidak ditemukan']);

            default:
                respond(405, ['error' => 'Metode tidak didukung']);
        }
    } catch (PDOException $e) {
        // 23000 = pelanggaran constraint (email dobel, FK tidak valid, dst.)
        if ($e->getCode() === '23000') {
            respond(400, ['error' => 'Data melanggar constraint (duplikat atau relasi tidak valid)']);
        }
        respond(500, ['error' => 'Kesalahan server']);
    }
}
