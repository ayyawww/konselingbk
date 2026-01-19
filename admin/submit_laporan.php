<?php
include 'auth.php';
include '../config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $kode = $_POST['kode'];
    $tanggal = $_POST['tanggal'];
    $pertemuan_ke = $_POST['pertemuan_ke'];
    $format = $_POST['format'];
    $nama = $_POST['nama'];
    $jenis_kelamin_siswa = $_POST['jenis_kelamin_siswa'];
    $nis_siswa = $_POST['nis_siswa'];
    $kelas_siswa = $_POST['kelas_siswa'];
    $nomor_hp_siswa = $_POST['nomor_hp_siswa'];
    $alamat_siswa = $_POST['alamat_siswa'];
    $klasifikasi_masalah = $_POST['klasifikasi_masalah'];
    $spesifikasi_masalah = $_POST['spesifikasi_masalah'];
    $deskripsi_masalah = $_POST['deskripsi_masalah'];
    $gejala = $_POST['gejala'];
    $pembinaan = $_POST['pembinaan'];
    $penilaian = $_POST['penilaian'];
    $prospek = $_POST['prospek'];
    $rencana_tindak_lanjut = $_POST['rencana_tindak_lanjut'];
    $status_laporan = $_POST['status_laporan'];

    $sql = "INSERT INTO reports (kode, tanggal, pertemuan_ke, format, nama, jenis_kelamin, nis, kelas, nomor_hp, alamat, klasifikasi_masalah, spesifikasi_masalah, deskripsi_masalah, gejala, pembinaan, penilaian, prospek, rencana_tindak_lanjut, status)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssissssssssssssssss",
        $kode, $tanggal, $pertemuan_ke, $format, $nama, $jenis_kelamin_siswa, $nis_siswa, $kelas_siswa, $nomor_hp_siswa, $alamat_siswa,
        $klasifikasi_masalah, $spesifikasi_masalah, $deskripsi_masalah, $gejala, $pembinaan, $penilaian, $prospek, $rencana_tindak_lanjut, $status_laporan
    );

    if ($stmt->execute()) {
        header("Location: laporan.php?status=success");
        exit();
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    $stmt->close();
    $conn->close();
} else {
    header("Location: laporan.php");
    exit();
}
?>