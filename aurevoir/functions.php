<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

date_default_timezone_set('Asia/Jakarta');

$host = "localhost";
$user = "root";
$pass = "";
$db   = "absent_db";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

function login($data) {
    global $conn;
    $username = mysqli_real_escape_string($conn, trim($data["username"]));
    $password = md5(trim($data["password"])); 

    $result = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username' AND password = '$password'");
    
    if ($result && mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        $_SESSION["login"] = true;
        $_SESSION["username"] = $row["username"];
        $_SESSION["role"] = $row["role"];
        return true;
    }
    return false;
}

function cekLogin() {
    if (!isset($_SESSION["login"])) {
        header("Location: login.php");
        exit;
    }
}

function query($query) {
    global $conn;
    $result = mysqli_query($conn, $query);
    $rows = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $rows[] = $row;
        }
    }
    return $rows;
}

function add_data($data) {
    global $conn;
    $nama = htmlspecialchars($data["nama"]);
    $divisi = htmlspecialchars($data["divisi"]);
    $tanggal = htmlspecialchars($data["tanggal"]);
    $status = htmlspecialchars($data["status"]);
    $keterangan = htmlspecialchars($data["keterangan"]);
    
    $waktu_sekarang = date('Y-m-d H:i:s');
    
    mysqli_query($conn, "INSERT INTO kehadiran (nama, divisi, tanggal, status, keterangan) VALUES ('$nama', '$divisi', '$tanggal', '$status', '$keterangan')");
    
    if (mysqli_affected_rows($conn) > 0) {
        $desc = "Menambahkan absensi untuk $nama ($status)";
        mysqli_query($conn, "INSERT INTO riwayat (aksi, deskripsi, waktu) VALUES ('tambah', '$desc', '$waktu_sekarang')");
        return 1;
    }
    return 0;
}

function edit_data($data) {
    global $conn;
    $id = (int)$data["id"];
    $nama = htmlspecialchars($data["nama"]);
    $divisi = htmlspecialchars($data["divisi"]);
    $tanggal = htmlspecialchars($data["tanggal"]);
    $status = htmlspecialchars($data["status"]);
    $keterangan_baru = htmlspecialchars($data["keterangan"]);

    $waktu_sekarang = date('Y-m-d H:i:s');

    $query = "UPDATE kehadiran SET nama = '$nama', divisi = '$divisi', tanggal = '$tanggal', status = '$status', keterangan = '$keterangan_baru' WHERE id = $id";
    mysqli_query($conn, $query);

    if (mysqli_affected_rows($conn) > 0) {
        $desc = "Mengubah data absensi milik $nama ($status)";
        mysqli_query($conn, "INSERT INTO riwayat (aksi, deskripsi, waktu) VALUES ('ubah', '$desc', '$waktu_sekarang')");
        return 1;
    }
    return 0;
}

function delete_data($id) {
    global $conn;
    
    $res = mysqli_query($conn, "SELECT nama FROM kehadiran WHERE id = $id");
    $row = mysqli_fetch_assoc($res);
    $nama = $row ? $row['nama'] : "ID $id";

    $waktu_sekarang = date('Y-m-d H:i:s');

    mysqli_query($conn, "DELETE FROM kehadiran WHERE id = $id");

    if (mysqli_affected_rows($conn) > 0) {
        $desc = "Menghapus data absensi milik $nama";
        mysqli_query($conn, "INSERT INTO riwayat (aksi, deskripsi, waktu) VALUES ('hapus', '$desc', '$waktu_sekarang')");
        return 1;
    }
    return 0;
}

function register($data) {
    global $conn;
    $username = mysqli_real_escape_string($conn, strtolower(stripslashes(trim($data["username"]))));
    $password = mysqli_real_escape_string($conn, trim($data["password"]));

    $result = mysqli_query($conn, "SELECT username FROM users WHERE username = '$username'");
    if (mysqli_fetch_assoc($result)) {
        return "terdaftar";
    }

    $password_hashed = md5($password);
    mysqli_query($conn, "INSERT INTO users (username, password, role) VALUES ('$username', '$password_hashed', 'user')");

    return mysqli_affected_rows($conn);
}
?>