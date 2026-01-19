<?php
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_lengkap = $_POST['nama_lengkap'];
    $nis = $_POST['nis'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $kelas = $_POST['kelas'];
    $nomor_hp = $_POST['nomor_hp'];
    $alamat = $_POST['alamat'];
    $jenis_konseling = $_POST['jenis_konseling'];
    $guru_terpilih = null; // Default to null

    if (isset($_POST['guru_terpilih'])) {
        $guru_terpilih = $_POST['guru_terpilih'];
    }

    $sql = "INSERT INTO registrations (nama_lengkap, nis, jenis_kelamin, tanggal_lahir, kelas, nomor_hp, alamat, jenis_konseling, guru_terpilih)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssssss", $nama_lengkap, $nis, $jenis_kelamin, $tanggal_lahir, $kelas, $nomor_hp, $alamat, $jenis_konseling, $guru_terpilih);

    if ($stmt->execute()) {
        header("Location: waiting.php");
        exit();
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    $stmt->close();
    
} else {
    header("Location: daftar.php");
    exit();
}
?>