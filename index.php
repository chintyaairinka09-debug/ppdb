<?php
$pageTitle = 'PPDB | SMK PGRI 2 Ponorogo';
$activePage = 'home';
require_once __DIR__ . '/includes/header.php';
?>
<section class="hero-section">
    <div class="hero-orbit orbit-one"></div><div class="hero-orbit orbit-two"></div>
    <div class="container hero-content">
        <div class="row align-items-center g-5">
            <div class="col-lg-7 reveal-up">
                <span class="eyebrow"><span class="eyebrow-dot"></span> PORTAL PENDAFTARAN PESERTA DIDIK BARU</span>
                <h1>Mulai langkahmu.<br><span class="text-highlight">Bangun masa depan.</span></h1>
                <p class="hero-copy">Kenali pilihan jurusan, lengkapi data diri, lalu kirim pendaftaran melalui satu portal yang praktis.</p>
                <div class="d-flex flex-wrap gap-3 hero-actions">
                    <a class="btn btn-accent btn-lg" href="form.php">Isi Formulir <span aria-hidden="true">↗</span></a>
                    <a class="btn btn-ghost-light btn-lg" href="#jurusan">Lihat Jurusan</a>
                </div>
                <div class="hero-meta"><span class="meta-line"></span><span>Formulir digital · Validasi data · Konfirmasi sebelum kirim</span></div>
            </div>
            <div class="col-lg-5 reveal-up delay-2">
                <div class="hero-art-card">
                    <div class="art-topline"><span>YOUR NEXT CHAPTER</span><span class="art-star">✳</span></div>
                    <div class="art-big-type">GROW<br><span>WITH</span><br>SKILL<span class="art-period">.</span></div>
                    <div class="art-bottom"><span class="art-chip">LEARN / CREATE / LEAD</span><span class="art-arrow">↗</span></div>
                    <div class="art-sticker">Masa depan<br>dimulai di sini.</div>
                </div>
            </div>
        </div>
    </div>
    <div class="hero-bottom-band"><div class="container band-inner"><span>SIAP UNTUK LANGKAH BERIKUTNYA?</span><span class="band-symbol">✳</span><span>PPDB DIGITAL / SMK PGRI 2 PONOROGO</span></div></div>
</section>

<section class="intro-section section-pad">
    <div class="container">
        <div class="section-kicker">01 / KENALI PROSESNYA</div>
        <div class="row align-items-end g-4 mb-5">
            <div class="col-lg-7"><h2 class="section-title">Pendaftaran yang jelas,<br><em>langkah yang lebih mudah.</em></h2></div>
            <div class="col-lg-5"><p class="section-copy">Isi data dengan teliti. Sistem akan memeriksa kelengkapan dan format data sebelum kamu menyetujui pengiriman.</p></div>
        </div>
        <div class="row g-3 process-grid">
            <div class="col-md-4"><article class="process-card"><span class="process-number">01</span><div class="process-icon">✎</div><h3>Isi data diri</h3><p>Lengkapi identitas, asal sekolah, nomor HP, dan pilihan jurusan.</p></article></div>
            <div class="col-md-4"><article class="process-card process-card-dark"><span class="process-number">02</span><div class="process-icon">✓</div><h3>Periksa & konfirmasi</h3><p>Tinjau kembali ringkasan data sebelum mengirim formulir.</p></article></div>
            <div class="col-md-4"><article class="process-card process-card-accent"><span class="process-number">03</span><div class="process-icon">↗</div><h3>Simpan pendaftaran</h3><p>Data yang berhasil disimpan akan ditampilkan pada halaman hasil.</p></article></div>
        </div>
    </div>
</section>

<section class="major-section section-pad" id="jurusan">
    <div class="container">
        <div class="section-kicker">02 / PILIH BIDANGMU</div>
        <div class="d-flex justify-content-between align-items-end flex-wrap gap-3 mb-4"><h2 class="section-title mb-0">Dua jalur.<br><em>Banyak kemungkinan.</em></h2><span class="major-caption">PILIHAN JURUSAN PPDB</span></div>
        <div class="row g-3">
            <div class="col-md-6"><article class="major-card major-rpl"><div class="major-card-top"><span>01 / DIGITAL CREATION</span><span>↗</span></div><div class="major-code">RPL</div><h3>Rekayasa Perangkat Lunak</h3><p>Mengenal pengembangan aplikasi, website, basis data, dan solusi digital.</p><a href="form.php" class="text-link">Pilih RPL <span>→</span></a><div class="major-shape shape-rpl"></div></article></div>
            <div class="col-md-6"><article class="major-card major-tkj"><div class="major-card-top"><span>02 / NETWORK TECHNOLOGY</span><span>↗</span></div><div class="major-code">TKJ</div><h3>Teknik Komputer dan Jaringan</h3><p>Mengenal komputer, jaringan, infrastruktur, dan teknologi komunikasi.</p><a href="form.php" class="text-link">Pilih TKJ <span>→</span></a><div class="major-shape shape-tkj"></div></article></div>
        </div>
    </div>
</section>

<section class="cta-section">
    <div class="container cta-wrap"><div><span class="section-kicker">03 / SAATNYA MEMULAI</span><h2>Setiap perjalanan<br>punya <em>langkah pertama.</em></h2></div><a href="form.php" class="btn btn-dark-custom btn-lg">Daftar Sekarang <span>↗</span></a><span class="cta-spark">✳</span></div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
