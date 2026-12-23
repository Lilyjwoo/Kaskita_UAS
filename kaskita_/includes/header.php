<?php
// Header dan sidebar dipakai ulang oleh seluruh halaman agar navigasi selalu seragam.
$basePath = str_contains((string) ($_SERVER['SCRIPT_NAME'] ?? ''), '/pages/') ? '../' : '';

$menuNavigasi = [
    ['id' => 'dashboard', 'label' => 'Dashboard', 'icon' => '▦', 'url' => $basePath . 'index.php'],
    ['id' => 'mahasiswa', 'label' => 'Data Mahasiswa', 'icon' => '♙', 'url' => $basePath . 'pages/mahasiswa.php'],
    ['id' => 'tagihan', 'label' => 'Tagihan Kas', 'icon' => '▤', 'url' => $basePath . 'pages/tagihan.php'],
    ['id' => 'pembayaran', 'label' => 'Input Pembayaran', 'icon' => '＋', 'url' => $basePath . 'pages/pembayaran.php'],
    ['id' => 'riwayat', 'label' => 'Riwayat Pembayaran', 'icon' => '◷', 'url' => $basePath . 'pages/riwayat.php'],
];

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? 'KasKita') ?> — KasKita</title>
    <link rel="stylesheet" href="<?= e($basePath) ?>assets/style.css">
</head>
<body>
<div class="app-layout">
    <aside class="sidebar">
        <a class="brand" href="<?= e($basePath) ?>index.php">
            <span class="brand-mark">K</span>
            <span><strong>KASKITA</strong><small>Pengelolaan Kas Mahasiswa</small></span>
        </a>

        <div class="sidebar-caption">MENU UTAMA</div>
        <nav class="side-nav" aria-label="Navigasi utama">
            <?php foreach ($menuNavigasi as $menu): ?>
                <a class="nav-link <?= ($currentPage ?? '') === $menu['id'] ? 'active' : '' ?>"
                   href="<?= e($menu['url']) ?>" <?= ($currentPage ?? '') === $menu['id'] ? 'aria-current="page"' : '' ?>>
                    <span class="nav-icon" aria-hidden="true"><?= e($menu['icon']) ?></span>
                    <span><?= e($menu['label']) ?></span>
                </a>
            <?php endforeach; ?>
        </nav>

        <div class="sidebar-bottom">
            <div class="user-avatar">B</div>
            <div class="user-info"><strong>Bendahara</strong><small>Kelompok 6 · Kelas 3A</small></div>
        </div>
    </aside>

    <div class="main-area">
        <header class="topbar">
            <div>
                <div class="breadcrumb">KasKita <span>/</span> <?= e($pageTitle ?? 'Dashboard') ?></div>
                <h1><?= e($pageTitle ?? 'Dashboard') ?></h1>
            </div>
            <?php if (($currentPage ?? '') === 'demo'): ?>
                <a class="btn btn-outline" href="<?= e($basePath) ?>index.php">Kembali ke Dashboard</a>
            <?php else: ?>
                <a class="btn btn-outline" href="<?= e($basePath) ?>demo_konsep.php">Lihat Demo PBO</a>
            <?php endif; ?>
        </header>

        <main class="page-container">
            <?php if (($pesanSukses ?? '') !== ''): ?>
                <div class="alert alert-success" role="status"><?= e($pesanSukses) ?></div>
            <?php endif; ?>
            <?php if (($pesanError ?? '') !== ''): ?>
                <div class="alert alert-error" role="alert"><?= e($pesanError) ?></div>
            <?php endif; ?>
