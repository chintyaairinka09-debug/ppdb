<?php
require_once __DIR__ . '/includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: form.php');
    exit;
}

$token = $_POST['csrf_token'] ?? '';
if (!is_string($token) || !hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
    $_SESSION['form_errors'] = ['Sesi formulir tidak valid. Silakan isi ulang formulir.'];
    header('Location: form.php');
    exit;
}

$fields = ['nama_lengkap', 'nisn', 'tempat_lahir', 'tanggal_lahir', 'jenis_kelamin', 'alamat', 'asal_sekolah', 'no_hp', 'jurusan'];
$data = [];
foreach ($fields as $field) {
    $data[$field] = trim((string)($_POST[$field] ?? ''));
}
$errors = [];
$charLength = static function (string $value): int {
    return function_exists('mb_strlen') ? mb_strlen($value, 'UTF-8') : strlen($value);
};

foreach (['nama_lengkap' => 'Nama lengkap', 'nisn' => 'NISN', 'tempat_lahir' => 'Tempat lahir', 'tanggal_lahir' => 'Tanggal lahir', 'jenis_kelamin' => 'Jenis kelamin', 'alamat' => 'Alamat', 'asal_sekolah' => 'Asal sekolah', 'no_hp' => 'Nomor HP', 'jurusan' => 'Pilihan jurusan'] as $key => $label) {
    if ($data[$key] === '') {
        $errors[] = $label . ' wajib diisi.';
    }
}

if ($data['nama_lengkap'] !== '' && $charLength($data['nama_lengkap']) > 100) $errors[] = 'Nama lengkap maksimal 100 karakter.';
if ($data['nisn'] !== '' && !preg_match('/^[0-9]{10}$/', $data['nisn'])) $errors[] = 'NISN harus terdiri dari tepat 10 angka.';
if ($data['tempat_lahir'] !== '' && $charLength($data['tempat_lahir']) > 50) $errors[] = 'Tempat lahir maksimal 50 karakter.';
if ($data['tanggal_lahir'] !== '') {
    $date = DateTime::createFromFormat('!Y-m-d', $data['tanggal_lahir']);
    if (!$date || $date->format('Y-m-d') !== $data['tanggal_lahir']) $errors[] = 'Format tanggal lahir tidak valid.';
}
if ($data['jenis_kelamin'] !== '' && !in_array($data['jenis_kelamin'], ['Laki-laki', 'Perempuan'], true)) $errors[] = 'Pilihan jenis kelamin tidak valid.';
if ($data['asal_sekolah'] !== '' && $charLength($data['asal_sekolah']) > 100) $errors[] = 'Asal sekolah maksimal 100 karakter.';
if ($data['no_hp'] !== '' && !preg_match('/^[0-9]{8,15}$/', $data['no_hp'])) $errors[] = 'Nomor HP harus berisi 8–15 angka saja.';
if ($data['jurusan'] !== '' && !in_array($data['jurusan'], ['RPL', 'TKJ'], true)) $errors[] = 'Pilihan jurusan harus RPL atau TKJ.';
if (($_POST['confirmed'] ?? '') !== '1') $errors[] = 'Kamu harus menyetujui konfirmasi sebelum mengirim pendaftaran.';

if ($errors) {
    $_SESSION['form_old'] = $data;
    $_SESSION['form_errors'] = $errors;
    header('Location: form.php');
    exit;
}

require_once __DIR__ . '/config/database.php';
try {
    $check = $pdo->prepare('SELECT id FROM pendaftaran WHERE nisn = :nisn LIMIT 1');
    $check->execute(['nisn' => $data['nisn']]);
    if ($check->fetch()) {
        $_SESSION['form_old'] = $data;
        $_SESSION['form_errors'] = ['NISN tersebut sudah terdaftar. Periksa kembali NISN yang kamu masukkan.'];
        header('Location: form.php');
        exit;
    }

    $sql = 'INSERT INTO pendaftaran (nama_lengkap, nisn, tempat_lahir, tanggal_lahir, jenis_kelamin, alamat, asal_sekolah, no_hp, jurusan) VALUES (:nama_lengkap, :nisn, :tempat_lahir, :tanggal_lahir, :jenis_kelamin, :alamat, :asal_sekolah, :no_hp, :jurusan)';
    $stmt = $pdo->prepare($sql);
    $stmt->execute($data);
    $newId = (int)$pdo->lastInsertId();
    $_SESSION['last_registration_id'] = $newId;
    unset($_SESSION['form_old'], $_SESSION['form_errors']);
    header('Location: result.php');
    exit;
} catch (PDOException $e) {
    if ($e->getCode() === '23000') {
        $_SESSION['form_old'] = $data;
        $_SESSION['form_errors'] = ['NISN tersebut sudah terdaftar. Gunakan NISN yang belum pernah didaftarkan.'];
        header('Location: form.php');
        exit;
    }
    http_response_code(500);
    exit('Terjadi kesalahan saat menyimpan data. Periksa koneksi database lalu coba kembali.');
}
