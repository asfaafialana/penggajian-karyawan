<?php
require_once '../config/koneksi.php';

$bulan = isset($_GET['bulan']) ? (int) $_GET['bulan'] : (int) date('m');
$tahun = isset($_GET['tahun']) ? (int) $_GET['tahun'] : (int) date('Y');

$sql = "
    SELECT p.*, k.nama
    FROM penggajian p
    INNER JOIN karyawan k ON p.karyawan_id = k.id
    WHERE p.bulan = ? AND p.tahun = ?
    ORDER BY p.tanggal_bayar DESC
";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "ii", $bulan, $tahun);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$total_gaji = 0;
$total_potongan = 0;
$total_bersih = 0;

$data = [];

while ($row = mysqli_fetch_assoc($result)) {
    $data[] = $row;
    $total_gaji += $row['gaji_pokok'] + $row['tunjangan'];
    $total_potongan += $row['potongan'];
    $total_bersih += $row['gaji_bersih'];
}

$nama_bulan = [
    1 => 'Januari', 2 => 'Februari', 3 => 'Maret',
    4 => 'April', 5 => 'Mei', 6 => 'Juni',
    7 => 'Juli', 8 => 'Agustus', 9 => 'September',
    10 => 'Oktober', 11 => 'November', 12 => 'Desember'
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Penggajian</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h2>Laporan Penggajian Karyawan</h2>

    <a href="../index.php" class="btn btn-secondary mb-3">
        Kembali ke Dashboard
    </a>

    <div class="card p-3 mb-4">
        <form method="GET" class="row g-3">

            <div class="col-md-4">
                <label class="form-label">Bulan</label>
                <select name="bulan" class="form-select">
                    <?php foreach ($nama_bulan as $nomor => $nama): ?>
                        <option value="<?= $nomor ?>"
                            <?= $bulan == $nomor ? 'selected' : '' ?>>
                            <?= $nama ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-4">
                <label class="form-label">Tahun</label>
                <input type="number" name="tahun"
                    class="form-control"
                    value="<?= $tahun ?>" min="2000" max="2100">
            </div>

            <div class="col-md-4 d-flex align-items-end">
                <button type="submit" class="btn btn-primary">
                    Tampilkan Laporan
                </button>
            </div>

        </form>
    </div>

    <div class="card p-3">
        <h5>
            Periode: <?= $nama_bulan[$bulan] ?? 'Tidak diketahui' ?>
            <?= $tahun ?>
        </h5>

        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-primary">
                    <tr>
                        <th>No</th>
                        <th>Nama Karyawan</th>
                        <th>Gaji Pokok</th>
                        <th>Tunjangan</th>
                        <th>Potongan</th>
                        <th>Gaji Bersih</th>
                        <th>Tanggal Bayar</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (count($data) > 0): ?>
                        <?php $no = 1; ?>
                        <?php foreach ($data as $row): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= htmlspecialchars($row['nama']) ?></td>
                                <td>Rp <?= number_format($row['gaji_pokok'], 0, ',', '.') ?></td>
                                <td>Rp <?= number_format($row['tunjangan'], 0, ',', '.') ?></td>
                                <td>Rp <?= number_format($row['potongan'], 0, ',', '.') ?></td>
                                <td>Rp <?= number_format($row['gaji_bersih'], 0, ',', '.') ?></td>
                                <td><?= htmlspecialchars($row['tanggal_bayar']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center">
                                Belum ada data penggajian pada periode ini.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>

                <tfoot class="table-secondary">
                    <tr>
                        <th colspan="2">Total</th>
                        <th>Rp <?= number_format($total_gaji, 0, ',', '.') ?></th>
                        <th>-</th>
                        <th>Rp <?= number_format($total_potongan, 0, ',', '.') ?></th>
                        <th>Rp <?= number_format($total_bersih, 0, ',', '.') ?></th>
                        <th>-</th>
                    </tr>
                </tfoot>
            </table>
        </div>

        <button onclick="window.print()" class="btn btn-success">
            Cetak Laporan
        </button>
    </div>
</div>

</body>
</html>