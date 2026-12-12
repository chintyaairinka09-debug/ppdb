<?php
require_once __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'Formulir Pendaftaran | PPDB';
$activePage = 'form';
$old = $_SESSION['form_old'] ?? [];
$errors = $_SESSION['form_errors'] ?? [];
unset($_SESSION['form_old'], $_SESSION['form_errors']);
require_once __DIR__ . '/includes/header.php';
function fieldValue(array $old, string $key): string { return e($old[$key] ?? ''); }
?>
<section class="form-hero">
    <div class="container form-hero-inner">
        <div class="section-kicker">FORMULIR / PPDB DIGITAL</div>
        <h1>Data dirimu,<br><em>cerita barumu.</em></h1>
        <p>Isi seluruh kolom dengan data yang benar. Periksa kembali sebelum menyetujui pengiriman.</p>
        <div class="form-progress"><span class="progress-step active">01 <small>ISI DATA</small></span><span class="progress-track"></span><span class="progress-step">02 <small>KONFIRMASI</small></span><span class="progress-track"></span><span class="progress-step">03 <small>SELESAI</small></span></div>
    </div>
</section>
<section class="form-section section-pad-sm">
    <div class="container">
        <div class="form-layout">
            <aside class="form-aside">
                <div class="aside-sticky">
                    <span class="aside-label">SEBELUM MENGISI</span>
                    <h2>Pastikan datamu tepat.</h2>
                    <p>NISN harus terdiri dari tepat 10 angka. Nomor HP diisi menggunakan angka saja.</p>
                    <div class="aside-rule"></div>
                    <div class="aside-info"><span class="aside-info-icon">◎</span><div><strong>Data pribadi</strong><small>Gunakan identitas calon siswa.</small></div></div>
                    <div class="aside-info"><span class="aside-info-icon">▤</span><div><strong>Periksa ulang</strong><small>Konfirmasi ditampilkan sebelum dikirim.</small></div></div>
                    <div class="aside-info"><span class="aside-info-icon">✓</span><div><strong>Tersimpan di database</strong><small>Data disimpan ke MySQL setelah disetujui.</small></div></div>
                </div>
            </aside>
            <div class="form-panel">
                <div class="form-panel-heading"><div><span class="section-kicker">IDENTITAS CALON SISWA</span><h2>Formulir pendaftaran</h2></div><span class="required-note">* Wajib diisi</span></div>
                <?php if ($errors): ?>
                    <div class="alert alert-danger custom-alert" role="alert"><strong>Periksa kembali data berikut:</strong><ul class="mb-0 mt-2"><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div>
                <?php endif; ?>
                <form id="registrationForm" action="save.php" method="post" novalidate>
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="confirmed" id="confirmed" value="0">
                    <div class="form-block-title"><span>01</span><h3>Informasi pribadi</h3></div>
                    <div class="row g-3">
                        <div class="col-12"><label for="nama_lengkap" class="form-label">Nama lengkap <b>*</b></label><input class="form-control" type="text" id="nama_lengkap" name="nama_lengkap" maxlength="100" placeholder="Contoh: Cintia Bella Ardiantari" value="<?= fieldValue($old, 'nama_lengkap') ?>" required><div class="field-hint">Tulis nama sesuai identitas.</div></div>
                        <div class="col-md-6"><label for="nisn" class="form-label">NISN <b>*</b></label><input class="form-control" type="text" id="nisn" name="nisn" inputmode="numeric" maxlength="10" minlength="10" pattern="[0-9]{10}" placeholder="10 digit NISN" value="<?= fieldValue($old, 'nisn') ?>" required><div class="field-hint" id="nisnHint">0/10 angka</div></div>
                        <div class="col-md-6"><label for="tempat_lahir" class="form-label">Tempat lahir <b>*</b></label><input class="form-control" type="text" id="tempat_lahir" name="tempat_lahir" maxlength="50" placeholder="Kota kelahiran" value="<?= fieldValue($old, 'tempat_lahir') ?>" required></div>
                        <div class="col-md-6"><label for="tanggal_lahir" class="form-label">Tanggal lahir <b>*</b></label><input class="form-control" type="date" id="tanggal_lahir" name="tanggal_lahir" value="<?= fieldValue($old, 'tanggal_lahir') ?>" required></div>
                        <div class="col-md-6"><span class="form-label d-block">Jenis kelamin <b>*</b></span><div class="gender-options"><label class="choice-card"><input type="radio" name="jenis_kelamin" value="Laki-laki" <?= ($old['jenis_kelamin'] ?? '') === 'Laki-laki' ? 'checked' : '' ?> required><span class="choice-dot"></span><span>Laki-laki</span></label><label class="choice-card"><input type="radio" name="jenis_kelamin" value="Perempuan" <?= ($old['jenis_kelamin'] ?? '') === 'Perempuan' ? 'checked' : '' ?>><span class="choice-dot"></span><span>Perempuan</span></label></div></div>
                        <div class="col-12"><label for="alamat" class="form-label">Alamat lengkap <b>*</b></label><textarea class="form-control" id="alamat" name="alamat" rows="3" placeholder="Nama jalan, desa/kelurahan, kecamatan, kabupaten" required><?= fieldValue($old, 'alamat') ?></textarea></div>
                    </div>
                    <div class="form-block-title mt-5"><span>02</span><h3>Informasi sekolah & kontak</h3></div>
                    <div class="row g-3">
                        <div class="col-md-6"><label for="asal_sekolah" class="form-label">Asal sekolah <b>*</b></label><input class="form-control" type="text" id="asal_sekolah" name="asal_sekolah" maxlength="100" placeholder="Nama SMP/MTs" value="<?= fieldValue($old, 'asal_sekolah') ?>" required></div>
                        <div class="col-md-6"><label for="no_hp" class="form-label">Nomor HP <b>*</b></label><input class="form-control" type="tel" id="no_hp" name="no_hp" inputmode="numeric" maxlength="15" pattern="[0-9]{8,15}" placeholder="Contoh: 081234567890" value="<?= fieldValue($old, 'no_hp') ?>" required><div class="field-hint">8–15 angka, tanpa spasi atau tanda baca.</div></div>
                        <div class="col-12"><label for="jurusan" class="form-label">Pilihan jurusan <b>*</b></label><select class="form-select" id="jurusan" name="jurusan" required><option value="">Pilih jurusan yang diminati</option><option value="RPL" <?= ($old['jurusan'] ?? '') === 'RPL' ? 'selected' : '' ?>>RPL — Rekayasa Perangkat Lunak</option><option value="TKJ" <?= ($old['jurusan'] ?? '') === 'TKJ' ? 'selected' : '' ?>>TKJ — Teknik Komputer dan Jaringan</option></select><div class="major-feedback" id="majorFeedback">Pilih jurusan untuk melihat keterangan singkat.</div></div>
                    </div>
                    <div class="form-submit-row"><p>Dengan melanjutkan, pastikan informasi yang kamu masukkan sudah benar.</p><button type="submit" class="btn btn-accent btn-lg">Periksa & Konfirmasi <span>↗</span></button></div>
                </form>
            </div>
        </div>
    </div>
</section>

<div class="modal fade confirm-modal" id="confirmModal" tabindex="-1" aria-labelledby="confirmModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg"><div class="modal-content">
        <div class="modal-header"><div><span class="section-kicker">LANGKAH TERAKHIR</span><h2 class="modal-title" id="confirmModalLabel">Periksa ringkasan data</h2></div><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button></div>
        <div class="modal-body"><p class="modal-intro">Pastikan semua informasi sudah benar sebelum dikirim ke sistem PPDB.</p><div class="review-grid" id="reviewGrid"></div><div class="review-warning">Periksa kembali NISN, tanggal lahir, dan nomor HP. Data akan disimpan ke database setelah kamu menyetujui.</div></div>
        <div class="modal-footer"><button type="button" class="btn btn-outline-dark" data-bs-dismiss="modal">Kembali edit</button><button type="button" class="btn btn-accent" id="confirmSubmit">Ya, kirim pendaftaran <span>↗</span></button></div>
    </div></div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
