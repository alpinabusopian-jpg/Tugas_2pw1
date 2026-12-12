<?php
require_once 'koneksi.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id_buku = (int)$_GET['id'];

$stmt = mysqli_prepare($conn, "SELECT * FROM buku WHERE id_buku = ?");
mysqli_stmt_bind_param($stmt, "i", $id_buku);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$buku = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$buku) {
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul_buku   = trim($_POST['judul_buku']);
    $penulis      = trim($_POST['penulis']);
    $penerbit     = trim($_POST['penerbit']);
    $tahun_terbit = (int)$_POST['tahun_terbit'];
    $edisi        = trim($_POST['edisi']);
    $stok         = (int)$_POST['stok'];

    $updateStmt = mysqli_prepare($conn, "UPDATE buku SET judul_buku = ?, penulis = ?, penerbit = ?, tahun_terbit = ?, edisi = ?, stok = ? WHERE id_buku = ?");
    mysqli_stmt_bind_param($updateStmt, "sssisii", $judul_buku, $penulis, $penerbit, $tahun_terbit, $edisi, $stok, $id_buku);

    if (mysqli_stmt_execute($updateStmt)) {
        header("Location: index.php?pesan=update");
        exit;
    } else {
        $error = "Gagal memperbarui data buku: " . mysqli_error($conn);
    }
    mysqli_stmt_close($updateStmt);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perbarui Data Buku</title>
    <style>
        * { box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background-color: #f4f6f9; margin: 0; padding: 32px 16px; color: #1f2937; }
        .container { max-width: 560px; margin: 0 auto; background: #ffffff; padding: 28px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.06); }
        h1 { margin-top: 0; margin-bottom: 20px; font-size: 20px; color: #111827; }
        .form-group { margin-bottom: 16px; }
        label { display: block; margin-bottom: 6px; font-size: 14px; font-weight: 500; color: #374151; }
        input[type="text"], input[type="number"] { width: 100%; padding: 9px 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 14px; }
        input:focus { outline: none; border-color: #2563eb; }
        .highlight-group { background-color: #fffbeb; padding: 12px; border-radius: 6px; border: 1px solid #fde68a; }
        .btn-group { display: flex; gap: 10px; margin-top: 22px; }
        .btn { padding: 10px 18px; border-radius: 6px; text-decoration: none; font-size: 14px; font-weight: 500; border: none; cursor: pointer; }
        .btn-primary { background-color: #2563eb; color: #ffffff; }
        .btn-primary:hover { background-color: #1d4ed8; }
        .btn-secondary { background-color: #e5e7eb; color: #374151; }
        .btn-secondary:hover { background-color: #d1d5db; }
        .error { background-color: #fee2e2; color: #991b1b; padding: 10px 14px; border-radius: 6px; margin-bottom: 16px; font-size: 14px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Perbarui Stok & Edisi Buku</h1>

        <?php if (isset($error)): ?>
            <div class="error"><?= htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label for="judul_buku">Judul Buku</label>
                <input type="text" id="judul_buku" name="judul_buku" value="<?= htmlspecialchars($buku['judul_buku']); ?>" required>
            </div>
            <div class="form-group">
                <label for="penulis">Penulis</label>
                <input type="text" id="penulis" name="penulis" value="<?= htmlspecialchars($buku['penulis']); ?>" required>
            </div>
            <div class="form-group">
                <label for="penerbit">Penerbit</label>
                <input type="text" id="penerbit" name="penerbit" value="<?= htmlspecialchars($buku['penerbit']); ?>" required>
            </div>
            <div class="form-group">
                <label for="tahun_terbit">Tahun Terbit</label>
                <input type="number" id="tahun_terbit" name="tahun_terbit" min="1900" max="2099" value="<?= htmlspecialchars($buku['tahun_terbit']); ?>" required>
            </div>
            <div class="form-group highlight-group">
                <label for="edisi">Ubah Edisi Buku</label>
                <input type="text" id="edisi" name="edisi" value="<?= htmlspecialchars($buku['edisi']); ?>" required>
            </div>
            <div class="form-group highlight-group">
                <label for="stok">Perbarui Jumlah Stok</label>
                <input type="number" id="stok" name="stok" min="0" value="<?= (int)$buku['stok']; ?>" required>
            </div>
            <div class="btn-group">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="index.php" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</body>
</html>
