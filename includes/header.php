<?php
$pageTitle = $pageTitle ?? 'PPDB — SMK PGRI 2 Ponorogo';
$activePage = $activePage ?? '';
require_once __DIR__ . '/bootstrap.php';
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#17252b">
    <meta name="description" content="Aplikasi Pendaftaran Peserta Didik Baru SMK PGRI 2 Ponorogo.">
    <title><?= e($pageTitle) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg site-nav">
    <div class="container">
        <a class="navbar-brand brand-lockup" href="index.php" aria-label="Beranda PPDB">
            <span class="brand-mark">P</span>
            <span><strong>PPDB</strong><small>SMK PGRI 2 PONOROGO</small></span>
        </a>
        <button class="navbar-toggler nav-toggle" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Buka navigasi">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                <li class="nav-item"><a class="nav-link <?= $activePage === 'home' ? 'active' : '' ?>" href="index.php">Beranda</a></li>
                <li class="nav-item"><a class="nav-link <?= $activePage === 'form' ? 'active' : '' ?>" href="form.php">Formulir</a></li>
                <li class="nav-item ms-lg-2"><a class="btn btn-nav" href="form.php">Daftar Sekarang <span aria-hidden="true">↗</span></a></li>
            </ul>
        </div>
    </div>
</nav>
<main>
