<?php
include 'auth.php';
include '../config.php';

if (isset($_GET['type'])) {
    $type = $_GET['type'];
    $filename = "";
    $sql = "";

    if ($type == 'registrations') {
        $filename = "pendaftaran_konseling_" . date('Ymd') . ".csv";
        $sql = "SELECT id, nama_lengkap, nis, jenis_kelamin, tanggal_lahir, kelas, nomor_hp, alamat, jenis_konseling, status, reg_date FROM registrations";
    } elseif ($type == 'reports') {
        $filename = "laporan_konseling_" . date('Ymd') . ".csv";
        $sql = "SELECT id, kode, tanggal, pertemuan_ke, format, nama, jenis_kelamin, nis, kelas, nomor_hp, alamat, klasifikasi_masalah, spesifikasi_masalah, deskripsi_masalah, gejala, pembinaan, penilaian, prospek, rencana_tindak_lanjut, reg_date FROM reports";
    } else {
        die("Jenis ekspor tidak valid.");
    }

    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=' . $filename);

    $output = fopen('php://output', 'w');

    // Output the column headings
    if ($type == 'registrations') {
        fputcsv($output, array('ID', 'Nama Lengkap', 'NIS', 'Jenis Kelamin', 'Tanggal Lahir', 'Kelas', 'Nomor HP', 'Alamat', 'Jenis Konseling', 'Status', 'Tanggal Pendaftaran'));
    } elseif ($type == 'reports') {
        fputcsv($output, array('ID', 'Kode', 'Tanggal', 'Pertemuan Ke-', 'Format', 'Nama', 'Jenis Kelamin', 'NIS', 'Kelas', 'Nomor HP', 'Alamat', 'Klasifikasi Masalah', 'Spesifikasi Masalah', 'Deskripsi Masalah', 'Gejala', 'Pembinaan', 'Penilaian', 'Prospek', 'Rencana Tindak Lanjut', 'Tanggal Laporan'));
    }

    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            fputcsv($output, $row);
        }
    }

    fclose($output);
    exit();
} else {
    // If no type is specified, display the export options page
    // This part will be wrapped by _header.php and _footer.php
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ekspor Data</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <?php $page_title = "Export Data"; include '_header.php'; ?>

    <h1 class="mt-4">Export Data ke Excel</h1>
    <p class="lead">Pilih jenis data yang ingin Anda ekspor.</p>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Pilihan Ekspor</h6>
        </div>
        <div class="card-body">
            <a href="export_data.php?type=registrations" class="btn btn-success mb-3">
                <i class="fas fa-file-excel mr-2"></i> Export Data Pendaftaran
            </a>
            <br>
            <a href="export_data.php?type=reports" class="btn btn-success">
                <i class="fas fa-file-excel mr-2"></i> Export Data Laporan
            </a>
        </div>
    </div>

    <?php include '_footer.php'; ?>
</body>
</html>