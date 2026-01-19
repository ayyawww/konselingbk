<?php
$page_title = "Jadwal Selesai";
include 'header.php';
?>

<div class="container mt-5">
    <div class="row">
        <div class="col-md-8 offset-md-2 text-center">
            <div class="card shadow">
                <div class="card-body">
                    <h1 class="card-title text-success">Jadwal Telah Selesai</h1>
                    <p class="lead">Status jadwal konseling telah berhasil diperbarui menjadi "Selesai".</p>
                    <hr>
                    <p>Anda sekarang dapat kembali ke dashboard utama atau melihat laporan.</p>
                    <a href="index.php" class="btn btn-primary">Kembali ke Dashboard</a>
                    <a href="laporan.php" class="btn btn-info">Lihat Laporan</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
