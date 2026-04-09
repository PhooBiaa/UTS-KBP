<?php
session_start();
require 'functions.php';
$id = $_GET["id"];
$absen = query("SELECT * FROM kehadiran WHERE id = $id")[0];
cekLogin();

if ($_SESSION["role"] !== 'admin') {
    header("Location: add.php");
    exit;
}
$success = false;
if (isset($_POST["submit"])) {
    if (edit_data($_POST) > 0) {
        $success = true;
        $absen = query("SELECT * FROM kehadiran WHERE id = $id")[0];
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Ubah Data — AuRevoir</title>
    <link rel="stylesheet" href="assets/style.css">
    <style>
        .modal-overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100vh; background: rgba(13, 15, 20, 0.85); backdrop-filter: blur(5px); display: flex; align-items: center; justify-content: center; z-index: 9999; opacity: 0; visibility: hidden; transition: 0.3s ease; }
        .modal-overlay.show { opacity: 1; visibility: visible; }
        .modal-box { background: var(--card); border: 1px solid var(--border); border-radius: 24px; padding: 40px 30px; width: 90%; max-width: 320px; text-align: center; transform: scale(0.9); transition: 0.3s ease; box-shadow: 0 25px 50px rgba(0,0,0,0.5); }
        .modal-overlay.show .modal-box { transform: scale(1); }
        .m-icon { width: 75px; height: 75px; border-radius: 50%; margin: 0 auto 20px; display: flex; align-items: center; justify-content: center; font-size: 35px; }
        .m-title { font-size: 1.4rem; font-weight: 800; color: #fff; margin-bottom: 20px; }
        .m-desc { font-size: 0.85rem; color: var(--muted); margin-bottom: 30px; line-height: 1.5; }
        .m-btn { width: 100%; padding: 14px; border-radius: 14px; border: none; font-weight: 700; font-size: 1rem; cursor: pointer; transition: 0.2s; }
        .modal-success .m-icon { background: rgba(34,211,160,0.15); color: var(--green); }
        .modal-success .m-btn { background: var(--green); color: #0d0f14; }
        .modal-success .m-btn:hover { background: #1eb98c; }
        .modal-error .m-icon { background: rgba(242,92,122,0.15); color: var(--red); }
        .modal-error .m-btn { background: var(--red); color: #fff; }
        .modal-error .m-btn:hover { background: #d94a65; }
        
        .profile-header { display: flex; align-items: center; gap: 18px; margin-bottom: 30px; padding-bottom: 25px; border-bottom: 1px solid var(--border); }
        .profile-avatar { width: 55px; height: 55px; border-radius: 14px; background: rgba(79, 142, 247, 0.1); border: 1px solid rgba(79, 142, 247, 0.2); display: flex; align-items: center; justify-content: center; font-size: 22px; font-weight: 800; color: var(--accent); text-transform: uppercase; }
        .profile-info h3 { margin: 0 0 4px 0; color: #fff; font-size: 1.2rem; }
        .profile-info span { font-size: 0.8rem; color: var(--muted); font-weight: 600; }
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
    </nav>
</aside>

<main class="main">
    <div class="topbar">
        <div style="width:100%; text-align:left;">
            <div class="page-title">Ubah Kehadiran</div>
            <div style="color:var(--muted); font-size:0.85rem;">Perbarui informasi status kehadiran anggota</div>
        </div>
    </div>

    <div class="panel" style="max-width: 600px; margin: 0 auto; padding: 35px;">
        <div class="profile-header">
            <div class="profile-avatar"><?= substr($absen["nama"], 0, 1); ?></div>
            <div class="profile-info">
                <h3><?= $absen["nama"]; ?></h3>
                <span>ID Data: #<?= $absen["id"]; ?> &nbsp;•&nbsp; <?= $absen["divisi"]; ?></span>
            </div>
        </div>

        <form action="" method="post" id="editForm" autocomplete="off">
            <input type="hidden" name="id" value="<?= $absen["id"]; ?>">
            
            <div class="form-group" style="margin-bottom: 20px;">
                <label>Nama Lengkap</label>
                <input type="text" name="nama" id="inputNama" class="form-input" value="<?= $absen["nama"]; ?>" required autocomplete="off">
            </div>
            <div class="form-group" style="margin-bottom: 20px;">
                <label>Divisi</label>
                <input type="text" name="divisi" class="form-input" value="<?= $absen["divisi"]; ?>" required autocomplete="off">
            </div>
            <div class="form-group" style="margin-bottom: 30px;">
                <label>Status Kehadiran</label>
                <select name="status" class="form-input">
                    <option value="Hadir" <?= ($absen["status"] == 'Hadir') ? 'selected' : ''; ?>>Hadir</option>
                    <option value="Izin" <?= ($absen["status"] == 'Izin') ? 'selected' : ''; ?>>Izin</option>
                    <option value="Sakit" <?= ($absen["status"] == 'Sakit') ? 'selected' : ''; ?>>Sakit</option>
                    <option value="Alpha" <?= ($absen["status"] == 'Alpha') ? 'selected' : ''; ?>>Alpha</option>
                </select>
            </div>
            <input type="hidden" name="tanggal" value="<?= $absen["tanggal"]; ?>">
            <input type="hidden" name="keterangan" value="<?= $absen["keterangan"]; ?>">
            <div style="display: flex; gap: 15px;">
                <a href="add.php" class="btn" style="background: var(--surface); color: var(--text); flex: 1; text-align: center;">Kembali</a>
                <button type="submit" name="submit" class="btn btn-primary" style="flex: 2;">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</main>

<script>
    function showModal(config) {
        const container = document.getElementById('modal-container');
        let icon = config.type === 'success' ? '😊' : '😵';
        const descHtml = config.message ? `<div class="m-desc">${config.message}</div>` : '';
        const btnHtml = `<button class="m-btn" onclick="closeModal('${config.redirectUrl || ''}')">${config.btnText}</button>`;
        
        container.innerHTML = `
            <div class="modal-overlay" id="modalOverlay">
                <div class="modal-box modal-${config.type}">
                    <div class="m-icon">${icon}</div>
                    <div class="m-title">${config.title}</div>
                    ${descHtml}
                    ${btnHtml}
                </div>
            </div>
        `;
        setTimeout(() => { document.getElementById('modalOverlay').classList.add('show'); }, 10);
    }

    function closeModal(redirectUrl) {
        const overlay = document.getElementById('modalOverlay');
        if(overlay) {
            overlay.classList.remove('show');
            setTimeout(() => {
                overlay.remove();
                if(redirectUrl && redirectUrl !== '') window.location.href = redirectUrl;
            }, 300);
        }
    }

    <?php if ($success) : ?>
        document.addEventListener("DOMContentLoaded", function() {
            showModal({ type: 'success', title: 'Kehadiran Diperbarui!', btnText: 'Lanjutkan', redirectUrl: 'add.php' });
        });
    <?php endif; ?>

    const editForm = document.getElementById('editForm');
    const inputNama = document.getElementById('inputNama');

    editForm.addEventListener('submit', function(event) {
        const namaValue = inputNama.value;
        const containNonLetters = /[^a-zA-Z\s]/.test(namaValue);

        if (containNonLetters) {
            event.preventDefault();
            showModal({
                type: 'error', 
                title: 'Nama Invalid!', 
                message: 'Format nama salah. Hanya diperbolehkan menggunakan huruf dan spasi.', 
                btnText: 'Coba Lagi'
            });
            inputNama.style.borderColor = 'var(--red)';
        }
    });
</script>

</body>
</html>