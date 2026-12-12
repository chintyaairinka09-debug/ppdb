<?php
require_once __DIR__ . '/includes/bootstrap.php';
$id = (int)($_SESSION['last_registration_id'] ?? 0);
if ($id < 1) {
    header('Location: index.php');
    exit;
}
require_once __DIR__ . '/config/database.php';
$stmt = $pdo->prepare('SELECT id, nama_lengkap, nisn, jurusan, tanggal_daftar FROM pendaftaran WHERE id = :id LIMIT 1');
$stmt->execute(['id' => $id]);
$registration = $stmt->fetch();
if (!$registration) {
    unset($_SESSION['last_registration_id']);
    header('Location: index.php');
    exit;
}
$pageTitle = 'Pendaftaran Berhasil | PPDB';
$activePage = '';
require_once __DIR__ . '/includes/header.php';
$majorName = $registration['jurusan'] === 'RPL' ? 'Rekayasa Perangkat Lunak' : 'Teknik Komputer dan Jaringan';
?>
<section class="result-section section-pad">
    <div class="container result-container">
        <div class="success-mark"><span>✓</span><i></i></div>
        <span class="section-kicker">PENDAFTARAN TERSIMPAN</span>
        <h1>Berhasil dikirim,<br><em><?= e($registration['nama_lengkap']) ?>.</em></h1>
        <p class="result-lead">Data pendaftaranmu berhasil disimpan ke database MySQL. Simpan informasi ringkas berikut sebagai bukti bahwa proses pengiriman berhasil.</p>
        <div class="result-ticket">
            <div class="ticket-top"><span>BUKTI PENDAFTARAN / PPDB</span><span class="ticket-status">TERSIMPAN ✓</span></div>
            <div class="ticket-id-label">NOMOR DATA</div><div class="ticket-id">#<?= str_pad((string)$registration['id'], 5, '0', STR_PAD_LEFT) ?></div>
            <div class="ticket-divider"></div>
            <div class="ticket-details"><div><small>NAMA LENGKAP</small><strong><?= e($registration['nama_lengkap']) ?></strong></div><div><small>NISN</small><strong><?= e($registration['nisn']) ?></strong></div><div><small>PILIHAN JURUSAN</small><strong><?= e($registration['jurusan']) ?> — <?= e($majorName) ?></strong></div><div><small>WAKTU PENDAFTARAN</small><strong><?= e(date('d-m-Y H:i', strtotime($registration['tanggal_daftar']))) ?></strong></div></div>
            <div class="ticket-bottom"><span>SMK PGRI 2 PONOROGO</span><span>DATA TERSIMPAN DI MYSQL</span></div>
        </div>
        <div class="result-actions"><a class="btn btn-accent btn-lg" href="index.php">Kembali ke Beranda <span>↗</span></a><button class="btn btn-outline-dark btn-lg" type="button" onclick="window.print()">Cetak Bukti</button></div>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
