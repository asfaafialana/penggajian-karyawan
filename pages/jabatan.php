<?php
require_once '../config/koneksi.php';

$pesan = "";

// Tambah jabatan
if (isset($_POST['tambah'])) {
    $nama = trim($_POST['nama_jabatan']);
    $gaji = (float) $_POST['gaji_pokok'];
    $tunjangan = (float) $_POST['tunjangan'];

    $stmt = mysqli_prepare($conn, 
        "INSERT INTO jabatan (nama_jabatan, gaji_pokok, tunjangan)
         VALUES (?, ?, ?)"
    );

    mysqli_stmt_bind_param($stmt, "sdd", $nama, $gaji, $tunjangan);

    if (mysqli_stmt_execute($stmt)) {
        $pesan = "Data jabatan berhasil ditambahkan!";
    } else {
        $pesan = "Gagal menambahkan data jabatan.";
    }
}

// Hapus jabatan
if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];

    $stmt = mysqli_prepare($conn, 
        "DELETE FROM jabatan WHERE id = ?"
    );
    mysqli_stmt_bind_param($stmt, "i", $id);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: jabatan.php");
        exit;
    } else {
        $pesan = "Gagal menghapus. Jabatan mungkin masih digunakan karyawan.";
    }
}

// Ambil data jabatan
$data = mysqli_query($conn, "SELECT * FROM jabatan ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Jabatan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h2>Data Jabatan</h2>

    <a href="../index.php" class="btn btn-secondary mb-3">Kembali</a>

    <?php if ($pesan != ""): ?>
        <div class="alert alert-info">
            <?= htmlspecialchars($pesan) ?>
        </div>
    <?php endif; ?>

    <div class="card p-3 mb-4">
        <h5>Tambah Jabatan</h5>

        <form method="POST">
            <div class="mb-3">
                <label>Nama Jabatan</label>
                <input type="text" name="nama_jabatan" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Gaji Pokok</label>
                <input type="number" name="gaji_pokok" class="form-control" min="0" required>
            </div>

            <div class="mb-3">
                <label>Tunjangan</label>
                <input type="number" name="tunjangan" class="form-control" min="0" required>
            </div>

            <button type="submit" name="tambah" class="btn btn-primary">
                Tambah Jabatan
            </button>
        </form>
    </div>

    <div class="card p-3">
        <h5>Daftar Jabatan</h5>

        <table class="table table-bordered table-striped">
            <thead class="table-primary">
                <tr>
                    <th>No</th>
                    <th>Nama Jabatan</th>
                    <th>Gaji Pokok</th>
                    <th>Tunjangan</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
            <?php $no = 1; ?>
            <?php while ($row = mysqli_fetch_assoc($data)): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($row['nama_jabatan']) ?></td>
                    <td>Rp <?= number_format($row['gaji_pokok'], 0, ',', '.') ?></td>
                    <td>Rp <?= number_format($row['tunjangan'], 0, ',', '.') ?></td>
                    <td>
                        <a href="edit_jabatan.php?id=<?= $row['id'] ?>"
                           class="btn btn-warning btn-sm">Edit</a>

                        <a href="jabatan.php?hapus=<?= $row['id'] ?>"
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Yakin ingin menghapus jabatan ini?')">
                           Hapus
                        </a>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>