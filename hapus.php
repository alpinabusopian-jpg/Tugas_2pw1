<?php
require_once 'koneksi.php';

if (isset($_GET['id'])) {
    $id_buku = (int)$_GET['id'];

    $stmt = mysqli_prepare($conn, "DELETE FROM buku WHERE id_buku = ?");
    mysqli_stmt_bind_param($stmt, "i", $id_buku);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}

header("Location: index.php?pesan=hapus");
exit;
?>
