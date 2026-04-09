<?php
require 'functions.php';
cekLogin();

$success = false;
if (isset($_POST["submit"])) {
    if (add_data($_POST) > 0) {
        $success = true;
    }
}

$deleted = isset($_GET['deleted']) ? true : false;
$absensi = query("SELECT * FROM kehadiran ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen — AuRevoir</title>
    <link rel="stylesheet" href="assets/style.css">
    <style>
        .modal-overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100vh; background: rgba(13, 15, 20, 0.85); backdrop-filter: blur(5px); display: flex; align-items: center; justify-content: center; z-index: 9999; opacity: 0; visibility: hidden; transition: 0.3s ease; }
        .modal-overlay.show { opacity: 1; visibility: visible; }
        .modal-box { background: var(--card); border: 1px solid var(--border); border-radius: 24px; padding: 40px 30px; width: 90%; max-width: 340px; text-align: center; transform: scale(0.9); transition: 0.3s ease; box-shadow: 0 25px 50px rgba(0,0,0,0.5); }
        .modal-overlay.show .modal-box { transform: scale(1); }
        .m-icon { width: 75px; height: 75px; border-radius: 50%; margin: 0 auto 20px; display: flex; align-items: center; justify-content: center; font-size: 35px; }
        .m-title { font-size: 1.4rem; font-weight: 800; color: #fff; margin-bottom: 20px; }
        .m-desc { font-size: 0.85rem; color: var(--muted); margin-bottom: 30px; line-height: 1.5; }
        .m-btn-group { display: flex; gap: 10px; width: 100%; }
        .m-btn { width: 100%; padding: 14px; border-radius: 14px; border: none; font-weight: 700; font-size: 1rem; cursor: pointer; transition: 0.2s; }
        .m-btn-secondary { background: var(--surface); color: var(--text); }
        .m-btn-secondary:hover { background: var(--border); }
        .modal-success .m-icon { background: rgba(34,211,160,0.15); color: var(--green); }
        .modal-success .m-btn { background: var(--green); color: #0d0f14; }
        .modal-success .m-btn:hover { background: #1eb98c; }
        .modal-error .m-icon { background: rgba(242,92,122,0.15); color: var(--red); }
        .modal-error .m-btn { background: var(--red); color: #fff; }
        .modal-error .m-btn:hover { background: #d94a65; }
        .modal-warning .m-icon { background: rgba(246,185,59,0.15); color: var(--amber); }
        .modal-warning .m-btn.confirm { background: var(--red); color: #fff; }
        .modal-warning .m-btn.confirm:hover { background: #d94a65; }
    </style>
</head>
<body>

<div id="modal-container"></div>

<aside class="sidebar">
    <div class="logo">
        <span class="logo-text">Au<span>Revoir</span></span>
    </div>
    <nav class="nav-section">
        <a class="nav-item" href="index.php">Menu Utama</a>
        <a class="nav-item active" href="add.php">Manajemen Anggota</a>
        <a class="nav-item" href="history.php">Riwayat Absensi</a>
        
        <a class="nav-item logout-btn" href="logout.php">Logout</a>
    </nav>
</aside>

<main class="main">
    <div class="topbar">
        <div style="width:100%; text-align:left;">
            <div class="page-title">Manajemen Anggota</div>
            <div style="color:var(--muted); font-size:0.85rem;">Login sebagai: <strong><?= ucfirst($_SESSION['role']); ?></strong></div>
        </div>
    </div>

    <form action="" method="post" class="form-section" id="addForm" autocomplete="off">
        <div class="form-group">
            <label>Nama Lengkap</label>
            <input type="text" name="nama" id="inputNama" class="form-input" placeholder="Masukkan nama..." required autocomplete="off">
        </div>
        <div class="form-group">
            <label>Divisi</label>
            <input type="text" name="divisi" class="form-input" placeholder="Masukkan divisi..." required autocomplete="off">
        </div>
        <div class="form-group">
            <label>Status Kehadiran</label>
            <select name="status" class="form-input">
                <option value="Hadir">Hadir</option>
                <option value="Izin">Izin</option>
                <option value="Sakit">Sakit</option>
                <option value="Alpha">Alpha</option>
            </select>
        </div>
        <input type="hidden" name="tanggal" value="<?= date('Y-m-d'); ?>">
        <input type="hidden" name="keterangan" value="-">
        <button type="submit" name="submit" class="btn btn-primary" style="grid-column: span 3; margin-top:10px;">+ Daftarkan Kehadiran</button>
    </form>

    <div class="panel">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Divisi</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th></th> </tr>
                </thead>
                <tbody>
                    <?php foreach ($absensi as $row) : ?>
                    <tr>
                        <td><strong><?= $row["nama"]; ?></strong></td>
                        <td style="color:var(--muted)"><?= $row["divisi"]; ?></td>
                        <td><?= date('d M Y', strtotime($row["tanggal"])); ?></td>
                        <td><span class="badge badge-<?= $row["status"]; ?>"><?= $row["status"]; ?></span></td>
                        <td style="text-align: right;">
                            <?php if($_SESSION["role"] === 'admin'): ?>
                                <a href="edit.php?id=<?= $row["id"]; ?>" style="color:var(--accent); text-decoration:none; margin-right:16px; font-weight:700;">Ubah</a>
                                <a href="javascript:void(0);" onclick="confirmDelete(<?= $row["id"]; ?>)" style="color:var(--red); text-decoration:none; font-weight:700;">Hapus</a>
                            <?php endif; ?>
                            </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<script>
    function showModal(config) {
        const container = document.getElementById('modal-container');
        let icon = '😁'; 
        if(config.type === 'error') icon = '😵';
        if(config.type === 'warning') icon = '⚠️';
        const descHtml = config.message ? `<div class="m-desc">${config.message}</div>` : '';
        let buttonHtml = `<button class="m-btn" onclick="closeModal()">${config.btnText}</button>`;
        if (config.isConfirm) {
            buttonHtml = `<div class="m-btn-group"><button class="m-btn m-btn-secondary" onclick="closeModal()">Batal</button><button class="m-btn confirm" onclick="executeDelete(${config.confirmId})">${config.btnText}</button></div>`;
        }
        container.innerHTML = `<div class="modal-overlay" id="modalOverlay"><div class="modal-box modal-${config.type}"><div class="m-icon">${icon}</div><div class="m-title">${config.title}</div>${descHtml}${buttonHtml}</div></div>`;
        setTimeout(() => { document.getElementById('modalOverlay').classList.add('show'); }, 10);
    }

    function closeModal() {
        const overlay = document.getElementById('modalOverlay');
        if(overlay) { overlay.classList.remove('show'); setTimeout(() => overlay.remove(), 300); }
    }

    function confirmDelete(id) {
        showModal({ type: 'warning', title: 'Hapus Data?', message: 'Apakah Anda yakin ingin menghapus data ini?', btnText: 'Hapus', isConfirm: true, confirmId: id });
    }

    function executeDelete(id) { window.location.href = `delete.php?id=${id}`; }

    <?php if ($success) : ?>
        document.addEventListener("DOMContentLoaded", function() {
            // Teks dirubah menjadi Selamat Datang!
            showModal({ type: 'success', title: 'Selamat Datang!', btnText: 'Lanjutkan' });
            if (window.history.replaceState) { window.history.replaceState(null, null, window.location.href); }
        });
    <?php endif; ?>

    <?php if ($deleted) : ?>
        document.addEventListener("DOMContentLoaded", function() {
            showModal({ type: 'error', title: 'Absensi Telah Dihapus!', btnText: 'Lanjutkan' });
            if (window.history.replaceState) {
                const url = new URL(window.location.href);
                url.searchParams.delete('deleted');
                window.history.replaceState(null, null, url);
            }
        });
    <?php endif; ?>
</script>
</body>
</html>