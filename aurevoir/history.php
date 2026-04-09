<?php
require 'functions.php';
cekLogin();

$is_admin = ($_SESSION["role"] === 'admin');

// Hanya ambil data dari database jika yang login adalah admin
if ($is_admin) {
    $riwayat_data = query("SELECT * FROM riwayat ORDER BY id DESC LIMIT 50");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat — AuRevoir</title>
    <link rel="stylesheet" href="assets/style.css">
    <style>
        /* === STYLE TIMELINE (BAWAAN) === */
        .timeline-item { display: flex; gap: 20px; padding: 20px 0; border-bottom: 1px solid var(--border); align-items: center; }
        .timeline-item:last-child { border-bottom: none; }
        .t-icon { width: 45px; height: 45px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.1rem; flex-shrink: 0; }
        .t-icon.tambah { background: rgba(34,211,160,0.1); color: var(--green); }
        .t-icon.ubah { background: rgba(79,142,247,0.1); color: var(--accent); }
        .t-icon.hapus { background: rgba(242,92,122,0.1); color: var(--red); }
        .t-content { flex: 1; }
        .t-title { font-weight: 700; color: #fff; margin-bottom: 4px; font-size: 0.95rem; }
        .t-desc { font-size: 0.85rem; color: var(--muted); }
        .t-time { text-align: right; }
        .t-time-hour { font-weight: 700; color: #fff; font-size: 0.9rem; margin-bottom: 2px; }
        .t-time-date { font-size: 0.75rem; color: var(--muted); text-transform: uppercase; font-weight: 600; letter-spacing: 0.5px; }

        /* === STYLE POPUP MODAL === */
        .modal-overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100vh; background: rgba(13, 15, 20, 0.85); backdrop-filter: blur(5px); display: flex; align-items: center; justify-content: center; z-index: 9999; opacity: 0; visibility: hidden; transition: 0.3s ease; }
        .modal-overlay.show { opacity: 1; visibility: visible; }
        .modal-box { background: var(--card); border: 1px solid var(--border); border-radius: 24px; padding: 40px 30px; width: 90%; max-width: 340px; text-align: center; transform: scale(0.9); transition: 0.3s ease; box-shadow: 0 25px 50px rgba(0,0,0,0.5); }
        .modal-overlay.show .modal-box { transform: scale(1); }
        .m-icon { width: 75px; height: 75px; border-radius: 50%; margin: 0 auto 20px; display: flex; align-items: center; justify-content: center; font-size: 35px; }
        .m-title { font-size: 1.4rem; font-weight: 800; color: #fff; margin-bottom: 30px; line-height: 1.4; }
        .m-btn { width: 100%; padding: 14px; border-radius: 14px; border: none; font-weight: 700; font-size: 1rem; cursor: pointer; transition: 0.2s; }
        .modal-error .m-icon { background: rgba(242,92,122,0.15); color: var(--red); }
        .modal-error .m-btn { background: var(--red); color: #fff; }
        .modal-error .m-btn:hover { background: #d94a65; }
    </style>
</head>
<body>

<aside class="sidebar">
    <div class="logo">
        <span class="logo-text">Au<span>Revoir</span></span>
    </div>
    <nav class="nav-section">
        <a class="nav-item" href="index.php">Menu Utama</a>
        <a class="nav-item" href="add.php">Manajemen Anggota</a>
        <a class="nav-item active" href="history.php">Riwayat Absensi</a>
        <a class="nav-item logout-btn" href="logout.php">Logout</a>
    </nav>
</aside>

<main class="main">
    <div class="topbar">
        <div>
            <div class="page-title">Riwayat Sistem</div>
            <div style="color:var(--muted); font-size:0.85rem;">Log aktivitas penambahan, perubahan, dan penghapusan data</div>
        </div>
    </div>

    <?php if ($is_admin) : ?>
        <div class="panel">
            <div class="table-wrap">
                <?php if (empty($riwayat_data)) : ?>
                    <div style="text-align: center; padding: 50px 0; color: var(--muted);">
                        <div style="font-size: 40px; margin-bottom: 15px;">📂</div>
                        Belum ada riwayat aktivitas yang tercatat.
                    </div>
                <?php else : ?>
                    <?php foreach ($riwayat_data as $row) : 
                        $aksi = strtolower($row["aksi"]);
                        $icon = '📌';
                        $class = '';
                        
                        if ($aksi == 'tambah') { $icon = '➕'; $class = 'tambah'; }
                        elseif ($aksi == 'ubah') { $icon = '✏️'; $class = 'ubah'; }
                        elseif ($aksi == 'hapus') { $icon = '🗑️'; $class = 'hapus'; }

                        $jam = empty($row["waktu"]) ? "--:--" : date('H:i', strtotime($row["waktu"]));
                        $tgl = empty($row["waktu"]) ? "Tidak Diketahui" : date('d M Y', strtotime($row["waktu"]));
                    ?>
                    <div class="timeline-item">
                        <div class="t-icon <?= $class; ?>"><?= $icon; ?></div>
                        <div class="t-content">
                            <div class="t-title">Data Di<?= ucfirst($aksi); ?></div>
                            <div class="t-desc"><?= $row["deskripsi"]; ?></div>
                        </div>
                        <div class="t-time">
                            <div class="t-time-hour"><?= $jam; ?> WIB</div>
                            <div class="t-time-date"><?= $tgl; ?></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    <?php else : ?>
        <div class="modal-overlay show" id="modalOverlay">
            <div class="modal-box modal-error">
                <div class="m-icon">😔</div>
                <div class="m-title">Maaf anda tidak<br>memiliki akses</div>
                <button class="m-btn" onclick="window.location.href='index.php'">Kembali ke Menu</button>
            </div>
        </div>
    <?php endif; ?>

</main>

</body>
</html>