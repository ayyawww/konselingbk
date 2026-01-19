<?php
$page_title = "Form Laporan Konseling";
include '_header.php';
include '../config.php';

$students = [];
$sql_students = "SELECT id, nama_lengkap, nis, jenis_kelamin, tanggal_lahir, kelas, nomor_hp, alamat, guru_terpilih FROM registrations WHERE status = 'approved' ORDER BY nama_lengkap ASC";
$result_students = $conn->query($sql_students);
if ($result_students->num_rows > 0) {
    while($row_student = $result_students->fetch_assoc()) {
        $students[] = $row_student;
    }
}
?>

<h1 class="mt-4 no-print">Formulir Laporan Konseling</h1>
<p class="lead no-print">Isi dan kelola laporan konseling siswa.</p>

<div class="card shadow mb-4 no-print">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Pilih Siswa</h6>
    </div>
    <div class="card-body">
        <div class="form-group">
            <label for="student_selector">Pilih Siswa dari Pendaftaran yang Disetujui:</label>
            <select class="form-control" id="student_selector">
                <option value="">Pilih siswa...</option>
                <?php foreach ($students as $student): ?>
                    <option value="<?php echo htmlspecialchars(json_encode($student)); ?>">
                        <?php echo htmlspecialchars($student['nama_lengkap']); ?> (NIS: <?php echo htmlspecialchars($student['nis']); ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3 no-print">
        <h6 class="m-0 font-weight-bold text-primary">Data Laporan</h6>
    </div>
    <div class="card-body">
        <form id="reportForm" action="submit_laporan.php" method="POST">
            <div class="logo-header">
                <img src="../img/logo.png" alt="Logo Kiri" class="logo-left">
                <img src="../img/27677828logo-konseling1(1).jpg" alt="Logo Kanan" class="logo-right">
            </div>
            <div class="report-header">
                <h2 class="text-center">LAPORAN KONSELING</h2>
            </div>
            <div class="report-meta">
                <div class="form-group-grid">
                    <div class="label-part"><label for="kode">Kode</label></div>
                    <div class="separator-part">:</div>
                    <div class="value-part"><input type="text" class="form-control-plaintext" id="kode" name="kode" required></div>
                </div>
                <div class="form-group-grid">
                    <div class="label-part"><label for="tanggal">Tanggal</label></div>
                    <div class="separator-part">:</div>
                    <div class="value-part"><input type="date" class="form-control-plaintext" id="tanggal" name="tanggal" value="<?php echo date('Y-m-d'); ?>" required></div>
                </div>
                <div class="form-group-grid">
                    <div class="label-part"><label for="pertemuan_ke">Pertemuan Ke-</label></div>
                    <div class="separator-part">:</div>
                    <div class="value-part"><input type="number" class="form-control-plaintext" id="pertemuan_ke" name="pertemuan_ke" required></div>
                </div>
                <div class="form-group-grid">
                    <div class="label-part"><label>Format</label></div>
                    <div class="separator-part">:</div>
                    <div class="value-part">
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="format" id="formatIndividual" value="Individual" required>
                            <label class="form-check-label" for="formatIndividual">Perorangan</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="format" id="formatKelompok" value="Kelompok">
                            <label class="form-check-label" for="formatKelompok">Kelompok</label>
                        </div>
                    </div>
                </div>
            </div>

            <h4 class="mt-4">I. Identitas Pribadi</h4>
            <div class="form-group text-center no-print">
                <img id="student_photo" src="" alt="Foto Siswa" style="width: 100px; height: 120px; object-fit: cover; display: none; margin-bottom: 10px;">
            </div>
            <div class="form-group-grid">
                <div class="label-part"><label for="nama">Nama</label></div>
                <div class="separator-part">:</div>
                <div class="value-part"><input type="text" class="form-control-plaintext" id="nama" name="nama" required></div>
            </div>
            <div class="form-group-grid">
                <div class="label-part"><label for="jenis_kelamin_siswa">Jenis Kelamin</label></div>
                <div class="separator-part">:</div>
                <div class="value-part">
                    <select class="form-control-plaintext" id="jenis_kelamin_siswa" name="jenis_kelamin_siswa" required>
                        <option value="">Pilih</option>
                        <option value="Laki-laki">Laki-laki</option>
                        <option value="Perempuan">Perempuan</option>
                    </select>
                </div>
            </div>
            <div class="form-group-grid">
                <div class="label-part"><label for="tanggal_lahir_siswa">Tanggal Lahir / Usia</label></div>
                <div class="separator-part">:</div>
                <div class="value-part"><input type="date" class="form-control-plaintext" id="tanggal_lahir_siswa" name="tanggal_lahir_siswa" required></div>
            </div>
            <div class="form-group-grid">
                <div class="label-part"><label for="kelas_siswa">Kelas</label></div>
                <div class="separator-part">:</div>
                <div class="value-part"><input type="text" class="form-control-plaintext" id="kelas_siswa" name="kelas_siswa" required></div>
            </div>
            <div class="form-group-grid">
                <div class="label-part"><label for="nomor_hp_siswa">Nomor HP</label></div>
                <div class="separator-part">:</div>
                <div class="value-part"><input type="tel" class="form-control-plaintext" id="nomor_hp_siswa" name="nomor_hp_siswa" required></div>
            </div>
            <div class="form-group-grid">
                <div class="label-part"><label for="alamat_siswa">Alamat</label></div>
                <div class="separator-part">:</div>
                <div class="value-part"><textarea class="form-control-plaintext" id="alamat_siswa" name="alamat_siswa" rows="2" required></textarea></div>
            </div>

            <h4 class="mt-4">II. Masalah Klien / Siswa</h4>
            <div class="form-group-grid">
                <div class="label-part"><label for="klasifikasi_masalah">Klasifikasi</label></div>
                <div class="separator-part">:</div>
                <div class="value-part">
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="klasifikasi_masalah" id="klasifikasiBpri" value="Bpri" required>
                        <label class="form-check-label" for="klasifikasiBpri">BPri</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="klasifikasi_masalah" id="klasifikasiBsos" value="Bsos">
                        <label class="form-check-label" for="klasifikasiBsos">BSos</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="klasifikasi_masalah" id="klasifikasiBbel" value="Bbel">
                        <label class="form-check-label" for="klasifikasiBbel">BBel</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="klasifikasi_masalah" id="klasifikasiBkar" value="Bkar">
                        <label class="form-check-label" for="klasifikasiBkar">BKar</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="klasifikasi_masalah" id="klasifikasiBkel" value="Bkel">
                        <label class="form-check-label" for="klasifikasiBkel">BKel</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="klasifikasi_masalah" id="klasifikasiBkerb" value="Bkerb">
                        <label class="form-check-label" for="klasifikasiBkerb">BKerb</label>
                    </div>
                </div>
            </div>
            <div class="form-group-grid">
                <div class="label-part"><label for="spesifikasi_masalah">Spesifikasi</label></div>
                <div class="separator-part">:</div>
                <div class="value-part"><textarea class="form-control-plaintext" id="spesifikasi_masalah" name="spesifikasi_masalah" rows="2" required></textarea></div>
            </div>
            <div class="form-group-grid">
                <div class="label-part"><label for="deskripsi_masalah">Deskripsi</label></div>
                <div class="separator-part">:</div>
                <div class="value-part"><textarea class="form-control-plaintext" id="deskripsi_masalah" name="deskripsi_masalah" rows="3" required></textarea></div>
            </div>

            <h4 class="mt-4">III. Gejala</h4>
            <div class="form-group">
                <textarea class="form-control-plaintext" id="gejala" name="gejala" rows="3" required></textarea>
            </div>

            <h4 class="mt-4">IV. Pembinaan</h4>
            <div class="form-group">
                <textarea class="form-control-plaintext" id="pembinaan" name="pembinaan" rows="3" required></textarea>
            </div>

            <h4 class="mt-4">V. Penilaian dan Prospek</h4>
            <div class="form-group-grid">
                <div class="label-part"><label for="penilaian">Penilaian</label></div>
                <div class="separator-part">:</div>
                <div class="value-part"><textarea class="form-control-plaintext" id="penilaian" name="penilaian" rows="2" required></textarea></div>
            </div>
            <div class="form-group-grid">
                <div class="label-part"><label for="prospek">Prospek</label></div>
                <div class="separator-part">:</div>
                <div class="value-part"><textarea class="form-control-plaintext" id="prospek" name="prospek" rows="2" required></textarea></div>
            </div>

            <h4 class="mt-4">VI. Rencana Tindak Lanjut</h4>
            <div class="form-group">
                <textarea class="form-control-plaintext" id="rencana_tindak_lanjut" name="rencana_tindak_lanjut" rows="3" required></textarea>
            </div>

            <h4 class="mt-4">Status Laporan</h4>
            <div class="form-group">
                <select class="form-control-plaintext" id="status_laporan" name="status_laporan" required>
                    <option value="">Pilih Status</option>
                    <option value="Selesai">Selesai</option>
                    <option value="Belum Selesai">Belum Selesai</option>
                    <option value="Ditunda">Ditunda</option>
                </select>
            </div>

            <div class="form-group text-right mt-5 signature-block">
                <p class="signature-location">Bawang, <span id="print_date"></span></p>
                <p class="signature-title">Pemberi Layanan / Konselor</p>
                <div class="signature-space"></div>
                <p class="signature-name" id="signature_teacher_name">(nama jelas)</p>
            </div>

            <div class="form-group no-print">
                <button type="submit" class="btn btn-primary">Simpan Laporan</button>
                <button type="button" class="btn btn-secondary" onclick="window.print()">Cetak Laporan</button>
                <a href="rpl.php" class="btn btn-info">Buat RPL</a>
            </div>
        </form>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script>
$(document).ready(function() {
    // Set print date
    var today = new Date();
    var dd = String(today.getDate()).padStart(2, '0');
    var mm = String(today.getMonth() + 1).padStart(2, '0'); //January is 0!
    var yyyy = today.getFullYear();
    $('#print_date').text(dd + '-' + mm + '-' + yyyy);

    $('#student_selector').on('change', function() {
        var studentData = $(this).val();
        if (studentData) {
            var student = JSON.parse(studentData);
            $('#nama').val(student.nama_lengkap);
            $('#tanggal_lahir_siswa').val(student.tanggal_lahir);
            $('#jenis_kelamin_siswa').val(student.jenis_kelamin);
            $('#kelas_siswa').val(student.kelas);
            $('#nomor_hp_siswa').val(student.nomor_hp);
            $('#alamat_siswa').val(student.alamat);

            // Display student photo
            var photoUrl = '../img/students/' + student.nis + '.jpg';
            $('#student_photo').attr('src', photoUrl).show();

            if (student.guru_terpilih) {
                $('#signature_teacher_name').text(student.guru_terpilih);
            } else {
                $('#signature_teacher_name').text('(nama jelas)');
            }
        }
    });
});
</script>

<?php include '_footer.php'; ?>