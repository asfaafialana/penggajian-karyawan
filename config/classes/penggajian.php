<?php

class Penggajian
{
    private $conn;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    // Menyimpan data penggajian
    public function tambah(
        $karyawan_id,
        $bulan,
        $tahun,
        $gaji_pokok,
        $tunjangan,
        $potongan,
        $tanggal_bayar
    ) {
        $gaji_bersih = $gaji_pokok + $tunjangan - $potongan;

        $sql = "INSERT INTO penggajian
                (karyawan_id, bulan, tahun, gaji_pokok,
                 tunjangan, potongan, gaji_bersih, tanggal_bayar)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = mysqli_prepare($this->conn, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "iiidddds",
            $karyawan_id,
            $bulan,
            $tahun,
            $gaji_pokok,
            $tunjangan,
            $potongan,
            $gaji_bersih,
            $tanggal_bayar
        );

        return mysqli_stmt_execute($stmt);
    }
}