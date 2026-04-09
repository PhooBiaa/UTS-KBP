<?php
require 'functions.php';
cekLogin(); 

$absensi = query("SELECT * FROM kehadiran ORDER BY id DESC");
$total = count($absensi);


$hadir = count(array_filter($absensi, function($k) { return $k['status'] == 'Hadir'; }));
$izin_sakit = count(array_filter($absensi, function($k) { return $k['status'] == 'Izin' || $k['status'] == 'Sakit'; }));
$alpha = count(array_filter($absensi, function($k) { return $k['status'] == 'Alpha'; }));

function get_offset($val, $total) {
    if ($total == 0) return 301.6;
    return 301.6 - (($val / $total) * 301.6);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard — AuRevoir</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<aside class="sidebar">
    <div class="logo">
        <span class="logo-text">Au<span>Revoir</span></span>
    </div>
    <nav class="nav-section">
        <a class="nav-item active" href="index.php">Menu Utama</a>
        <a class="nav-item" href="add.php">Manajemen Anggota</a>
        <a class="nav-item" href="history.php">Riwayat Absensi</a>
        
        <a 
        class="nav-item logout-btn" href="logout.php">Logout

        </a>
    </nav>
</aside>

<main class="main">
    <div class="topbar">
        <div>
            <div class="page-title">Selamat Datang!</div>
            <div style="color:var(--muted); font-size:0.85rem;">Sistem Absensi Organisasi AuRevoir</div>
        </div>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="donut-svg-wrap">
                <svg viewBox="0 0 120 120"><circle cx="60" cy="60" r="48" fill="none" stroke="var(--border)" stroke-width="12"/><circle cx="60" cy="60" r="48" fill="none" stroke="var(--accent)" stroke-width="12" stroke-dasharray="301.6" stroke-dashoffset="0" stroke-linecap="round"/></svg>
                <div class="donut-center"><?= $total; ?></div>
            </div>
            <div class="stat-label">Total Absensi</div>
        </div>
        <div class="stat-card">
            <div class="donut-svg-wrap">
                <svg viewBox="0 0 120 120"><circle cx="60" cy="60" r="48" fill="none" stroke="var(--border)" stroke-width="12"/><circle cx="60" cy="60" r="48" fill="none" stroke="var(--green)" stroke-width="12" stroke-dasharray="301.6" stroke-dashoffset="<?= get_offset($hadir, $total); ?>" stroke-linecap="round"/></svg>
                <div class="donut-center"><?= $hadir; ?></div>
            </div>
            <div class="stat-label">Hadir</div>
        </div>
        <div class="stat-card">
            <div class="donut-svg-wrap">
                <svg viewBox="0 0 120 120"><circle cx="60" cy="60" r="48" fill="none" stroke="var(--border)" stroke-width="12"/><circle cx="60" cy="60" r="48" fill="none" stroke="var(--amber)" stroke-width="12" stroke-dasharray="301.6" stroke-dashoffset="<?= get_offset($izin_sakit, $total); ?>" stroke-linecap="round"/></svg>
                <div class="donut-center"><?= $izin_sakit; ?></div>
            </div>
            <div class="stat-label">Izin / Sakit</div>
        </div>
        <div class="stat-card">
            <div class="donut-svg-wrap">
                <svg viewBox="0 0 120 120"><circle cx="60" cy="60" r="48" fill="none" stroke="var(--border)" stroke-width="12"/><circle cx="60" cy="60" r="48" fill="none" stroke="var(--red)" stroke-width="12" stroke-dasharray="301.6" stroke-dashoffset="<?= get_offset($alpha, $total); ?>" stroke-linecap="round"/></svg>
                <div class="donut-center"><?= $alpha; ?></div>
            </div>
            <div class="stat-label">Alpha</div>
        </div>
    </div>

    <div class="panel">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Divisi</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($absensi as $row) : ?>
                    <tr>
                        <td><strong><?= $row["nama"]; ?></strong></td>
                        <td style="color:var(--muted)"><?= $row["divisi"]; ?></td>
                        <td><?= date('d M Y', strtotime($row["tanggal"])); ?></td>
                        <td><span class="badge badge-<?= $row["status"]; ?>"><?= $row["status"]; ?></span></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

</body>
</html>