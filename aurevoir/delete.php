<?php
session_start();
require 'functions.php';
$id = $_GET["id"];

cekLogin();
if ($_SESSION["role"] !== 'admin') {
    header("Location: add.php");
    exit;
}

if (delete_data($id) > 0) {
    echo "<script>document.location.href = 'add.php?deleted=true';</script>";
} else {
    echo "<script>alert('Data Gagal Dihapus!'); document.location.href = 'add.php';</script>";
}
?>