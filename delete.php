<?php
require_once 'config/database.php'; 

//VALIDASI ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php?msg=ID tidak valid");
    exit;
}

$id = (int) $_GET['id'];

//CEK KEBERADAAN DATA
$cek = $conn->prepare("SELECT id_kategori FROM kategori WHERE id_kategori = ?");
$cek->bind_param("i", $id);
$cek->execute();
$result = $cek->get_result();

if ($result->num_rows === 0) {
    header("Location: index.php?msg=Data tidak ditemukan");
    exit;
}

//DELETE DATA
$delete = $conn->prepare("DELETE FROM kategori WHERE id_kategori = ?");
$delete->bind_param("i", $id);

if ($delete->execute()) {

    if ($delete->affected_rows > 0) {
        header("Location: index.php?msg=Data berhasil dihapus");
        exit;
    } else {
        header("Location: index.php?msg=Gagal menghapus data");
        exit;
    }

} else {
    header("Location: index.php?msg=Terjadi kesalahan saat menghapus");
    exit;
}
?>