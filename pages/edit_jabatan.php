<?php
require_once '../config/koneksi.php';

if (!isset($_GET['id'])) {
    header("Location: jabatan.php");
    exit;
}

$id = (int) $_GET['id'];

// Ambil data jabatan
$stmt = mysqli_prepare($conn, 
    "SELECT * FROM jabatan WHERE id = ?"
);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$jabatan = mysqli_fetch_assoc($result);

if (!$jabatan) {
    die("Data jabatan tidak ditemukan.");
}

$pesan = "";

// Update data
if (isset($_POST['update'])) {
    $nama = trim($_POST['nama_jabatan']);
    $gaji = (float) $_POST['gaji_pokok'];
    $tunjangan = (float) $_POST['tunjangan'];

    $stmt = mysqli_prepare($conn,
        "UPDATE jabatan
         SET nama_jabatan = ?, gaji_pokok = ?, tunjangan = ?
         WHERE id = ?"
    );

    mysqli_stmt_bind_param($stmt, "sddi",
        $nama, $gaji, $tunjangan, $id
    );

    if (mysqli_stmt_execute($stmt)) {
        header("Location: jabatan.php");
        exit;
    } else {
        $pesan = "Gagal memperbarui data.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Jabatan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card p-4">
        <h3>Edit Data Jabatan</h3>

        <?php if ($pesan): ?>
            <div class="alert alert-danger">
                <?= htmlspecialchars($pesan) ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label>Nama Jabatan</label>
                <input type="text" name="nama_jabatan"
                    class="form-control"
                    value="<?= htmlspecialchars($jabatan['nama_jabatan']) ?>"
                    required>
            </div>

            <div class="mb-3">
                <label>Gaji Pokok</label>
                <input type="number" name="gaji_pokok"
                    class="form-control" min="0"
                    value="<?= $jabatan['gaji_pokok'] ?>"
                    required>
            </div>

            <div class="mb-3">
                <label>Tunjangan</label>
                <input type="number" name="tunjangan"
                    class="form-control" min="0"
                    value="<?= $jabatan['tunjangan'] ?>"
                    required>
            </div>

            <button type="submit" name="update"
                class="btn btn-primary">Simpan Perubahan</button>

            <a href="jabatan.php" class="btn btn-secondary">
                Kembali
            </a>
        </form>
    </div>
</div>

</body>
</html>