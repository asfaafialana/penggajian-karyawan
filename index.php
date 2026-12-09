
<?php
class Penggajian {
    private $nama;
    private $jabatan;
    private $gajiPokok;
    private $alpa;

    public function __construct($nama, $jabatan, $gajiPokok, $alpa) {
        $this->nama = $nama;
        $this->jabatan = $jabatan;
        $this->gajiPokok = $gajiPokok;
        $this->alpa = $alpa;
    }

    public function hitungTunjangan() {
        switch ($this->jabatan) {
            case "Manager":
                return $this->gajiPokok * 0.20;
            case "Admin":
                return $this->gajiPokok * 0.10;
            case "Staff":
                return $this->gajiPokok * 0.05;
            default:
                return 0;
        }
    }

    public function hitungPotongan() {
        return $this->alpa * 50000;
    }

    public function hitungGajiBersih() {
        return $this->gajiPokok + $this->hitungTunjangan()
               - $this->hitungPotongan();
    }

    public function getNama() {
        return $this->nama;
    }

    public function getJabatan() {
        return $this->jabatan;
    }

    public function getGajiPokok() {
        return $this->gajiPokok;
    }

    public function getAlpa() {
        return $this->alpa;
    }
}

session_start();

if (!isset($_SESSION['karyawan'])) {
    $_SESSION['karyawan'] = [];
}

$pesan = "";

if (isset($_POST['tambah'])) {
    $nama = trim($_POST['nama']);
    $jabatan = $_POST['jabatan'];
    $gaji = $_POST['gaji'];
    $alpa = $_POST['alpa'];

    if ($nama == "") {
        $pesan = "Nama karyawan harus diisi!";
    } elseif (!is_numeric($gaji) || $gaji <= 0) {
        $pesan = "Gaji harus berupa angka lebih dari 0!";
    } elseif (!filter_var($alpa, FILTER_VALIDATE_INT)
              || $alpa < 0) {
        $pesan = "Jumlah alpa harus berupa angka 0 atau lebih!";
    } elseif (!in_array($jabatan, ["Manager", "Admin", "Staff"])) {
        $pesan = "Jabatan tidak valid!";
    } else {
        $karyawan = new Penggajian(
            $nama,
            $jabatan,
            $gaji,
            $alpa
        );

        $_SESSION['karyawan'][] = $karyawan;
        $pesan = "Data karyawan berhasil ditambahkan!";
    }
}

if (isset($_GET['hapus'])) {
    $index = (int) $_GET['hapus'];

    if (isset($_SESSION['karyawan'][$index])) {
        unset($_SESSION['karyawan'][$index]);
        $_SESSION['karyawan'] = array_values($_SESSION['karyawan']);
    }

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sistem Penggajian Karyawan</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f4f7;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 950px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        h2 {
            text-align: center;
            color: #263b5e;
        }

        input, select, button {
            width: 100%;
            padding: 10px;
            margin: 7px 0 15px;
            box-sizing: border-box;
        }

        button {
            background: #263b5e;
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 5px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
        }

        th {
            background: #263b5e;
            color: white;
        }

        .pesan {
            background: #e5f3e8;
            padding: 10px;
            margin-top: 10px;
        }

        .hapus {
            color: #d62828;
            text-decoration: none;
        }
    </style>
</head>

<body>
<div class="container">

    <h2>SISTEM PENGGAJIAN KARYAWAN</h2>
    <p>Silakan masukkan data karyawan.</p>

    <?php if ($pesan != ""): ?>
        <div class="pesan">
            <?= htmlspecialchars($pesan) ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <label>Nama Karyawan</label>
        <input type="text" name="nama" required>

        <label>Jabatan</label>
        <select name="jabatan" required>
            <option value="Manager">Manager</option>
            <option value="Admin">Admin</option>
            <option value="Staff">Staff</option>
        </select>

        <label>Gaji Pokok</label>
        <input type="number" name="gaji" min="1" required>

        <label>Jumlah Hari Alpa</label>
        <input type="number" name="alpa" min="0" required>

        <button type="submit" name="tambah">
            Tambah Karyawan
        </button>
    </form>

    <h3>Data Penggajian Karyawan</h3>

    <table>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Jabatan</th>
            <th>Gaji Pokok</th>
            <th>Tunjangan</th>
            <th>Potongan</th>
            <th>Gaji Bersih</th>
            <th>Aksi</th>
        </tr>

        <?php foreach ($_SESSION['karyawan'] as $i => $data): ?>
        <tr>
            <td><?= $i + 1 ?></td>
            <td><?= htmlspecialchars($data->getNama()) ?></td>
            <td><?= htmlspecialchars($data->getJabatan()) ?></td>
            <td>Rp <?= number_format($data->getGajiPokok(), 0, ',', '.') ?></td>
            <td>Rp <?= number_format($data->hitungTunjangan(), 0, ',', '.') ?></td>
            <td>Rp <?= number_format($data->hitungPotongan(), 0, ',', '.') ?></td>
            <td>Rp <?= number_format($data->hitungGajiBersih(), 0, ',', '.') ?></td>
            <td>
                <a class="hapus"
                   href="?hapus=<?= $i ?>"
                   onclick="return confirm('Hapus data ini?')">
                    Hapus
                </a>
            </td>
        </tr>
        <?php endforeach; ?>

        <?php if (count($_SESSION['karyawan']) == 0): ?>
        <tr>
            <td colspan="8">Belum ada data karyawan.</td>
        </tr>
        <?php endif; ?>
    </table>

</div>
</body>
</html>
