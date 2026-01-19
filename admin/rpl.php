<?php
$page_title = "RPL Konseling Individu";
include '_header.php';
include '../config.php';

// Fetch approved students for the dropdown
$students = [];
$sql_students = "SELECT id, nama_lengkap, nis, jenis_kelamin, tanggal_lahir, kelas, guru_terpilih FROM registrations WHERE status = 'approved' ORDER BY nama_lengkap ASC";
$result_students = $conn->query($sql_students);
if ($result_students && $result_students->num_rows > 0) {
    while($row_student = $result_students->fetch_assoc()) {
        $students[] = $row_student;
    }
}
?>

<link rel="stylesheet" href="report_style.css">

<div class="container-fluid">
    <div class="no-print">
        <h1 class="mt-4">Rencana Pelaksanaan Layanan Konseling Individu (RPL-KI)</h1>
        <p class="lead">Buat dan kelola RPL untuk sesi konseling individu.</p>
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Pilih Siswa</h6>
            </div>
            <div class="card-body">
                <div class="form-group">
                    <label for="student_selector">Pilih Siswa dari Pendaftaran yang Disetujui:</label>
                    <select class="form-control" id="student_selector">
                        <option value="">Pilih siswa...</option>
                        <?php
                        $selected_student_id = isset($_GET['registration_id']) ? $_GET['registration_id'] : null;
                        foreach ($students as $student):
                            $selected = '';
                            if ($selected_student_id && $student['id'] == $selected_student_id) {
                                $selected = 'selected';
                            }
                        ?>
                            <option value='<?php echo htmlspecialchars(json_encode($student), ENT_QUOTES, 'UTF-8'); ?>' <?php echo $selected; ?>>
                                <?php echo htmlspecialchars($student['nama_lengkap']); ?> (NIS: <?php echo htmlspecialchars($student['nis']); ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3 no-print">
            <h6 class="m-0 font-weight-bold text-primary">Data RPL</h6>
        </div>
        <div class="card-body">
            <form action="submit_rpl.php" method="POST">
                <div class="logo-header">
                    <img src="../img/logo.png" alt="Logo Kiri" class="logo-left">
                    <img src="../img/27677828logo-konseling1(1).jpg" alt="Logo Kanan" class="logo-right">
                </div>
                <div class="report-header">
                    <h2 class="text-center">RENCANA PELAKSANAAN LAYANAN (RPL)</h2>
                    <h2 class="text-center">KONSELING INDIVIDU</h2>
                </div>

                <div class="report-meta">
                    <div class="form-group-grid">
                        <div class="label-part"><label>Semester</label></div>
                        <div class="separator-part">:</div>
                        <div class="value-part"><input type="text" name="semester" class="form-control" value=""></div>
                    </div>
                    <div class="form-group-grid">
                        <div class="label-part"><label>Tahun Pelajaran</label></div>
                        <div class="separator-part">:</div>
                        <div class="value-part"><input type="text" name="tahun_pelajaran" class="form-control" value=""></div>
                    </div>
                </div>

                <h4 class="mt-4">1. Identitas Layanan</h4>
                <div class="form-group-grid">
                    <div class="label-part"><label>A. Komponen Layanan</label></div>
                    <div class="separator-part">:</div>
                    <div class="value-part"><input type="text" name="komponen_layanan" class="form-control" value=""></div>
                </div>
                <div class="form-group-grid">
                    <div class="label-part"><label>B. Bidang Konseling</label></div>
                    <div class="separator-part">:</div>
                    <div class="value-part"><input type="text" name="bidang_konseling" class="form-control" value=""></div>
                </div>
                <div class="form-group-grid">
                    <div class="label-part"><label>C. Fungsi Layanan</label></div>
                    <div class="separator-part">:</div>
                    <div class="value-part"><input type="text" name="fungsi_layanan" class="form-control" value=""></div>
                </div>
                <div class="form-group-grid">
                    <div class="label-part"><label>D. Nama Konseli</label></div>
                    <div class="separator-part">:</div>
                    <div class="value-part"><input type="text" name="nama_konseli" id="nama_konseli" class="form-control-plaintext" value="" readonly></div>
                </div>
                <div class="form-group-grid">
                    <div class="label-part"><label>E. Kelas / Semester</label></div>
                    <div class="separator-part">:</div>
                    <div class="value-part"><input type="text" name="kelas_semester" id="kelas_semester" class="form-control-plaintext" value="" readonly></div>
                </div>
                <div class="form-group-grid">
                    <div class="label-part"><label>F. Waktu dan Pertemuan</label></div>
                    <div class="separator-part">:</div>
                    <div class="value-part"><input type="text" name="waktu_pertemuan" class="form-control" value=""></div>
                </div>
                <div class="form-group-grid">
                    <div class="label-part"><label>G. Masalah</label></div>
                    <div class="separator-part">:</div>
                    <div class="value-part"><textarea name="masalah" id="masalah" class="form-control"></textarea></div>
                </div>

                <h4 class="mt-4">2. Tujuan Layanan</h4>
                <p><strong>Tujuan Umum:</strong></p>
                <textarea name="tujuan_umum" class="form-control"></textarea>
                <p class="mt-2"><strong>Tujuan Khusus:</strong></p>
                <textarea name="tujuan_khusus" class="form-control"></textarea>

                <h4 class="mt-4">3. Pendekatan dan Teknik Pemecahan Masalah</h4>
                <div class="form-group-grid">
                    <div class="label-part"><label>Pendekatan</label></div>
                    <div class="separator-part">:</div>
                    <div class="value-part"><input type="text" name="pendekatan" class="form-control" value=""></div>
                </div>
                <div class="form-group-grid">
                    <div class="label-part"><label>Teknik Pemecahan Masalah</label></div>
                    <div class="separator-part">:</div>
                    <div class="value-part"><textarea name="teknik_pemecahan_masalah" class="form-control"></textarea></div>
                </div>

                <h4 class="mt-4">4. Media / Alat</h4>
                <div id="media_alat_editor" class="form-control" contenteditable="true" rows="4">
                    <ol>
                        <li></li>
                    </ol>
                </div>
                <textarea name="media_alat" id="media_alat" style="display:none;"></textarea>

                <h4 class="mt-4">5. Sumber Referensi</h4>
                <div id="sumber_referensi_editor" class="form-control" contenteditable="true" rows="4">
                    <ol>
                        <li></li>
                    </ol>
                </div>
                <textarea name="sumber_referensi" id="sumber_referensi" style="display:none;"></textarea>

                <h4 class="mt-4">6. Tahapan Kegiatan Konseling</h4>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Tahap</th>
                            <th>Kegiatan Konselor</th>
                            <th>Respons Konseli</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1. Pembukaan</td>
                            <td><textarea name="tahap_1_kegiatan_konselor" class="form-control"></textarea></td>
                            <td><textarea name="tahap_1_respons_konseli" class="form-control"></textarea></td>
                        </tr>
                        <tr>
                            <td>2. Pengungkapan Masalah</td>
                            <td><textarea name="tahap_2_kegiatan_konselor" class="form-control"></textarea></td>
                            <td><textarea name="tahap_2_respons_konseli" class="form-control"></textarea></td>
                        </tr>
                        <tr>
                            <td>3. Identifikasi Masalah</td>
                            <td><textarea name="tahap_3_kegiatan_konselor" class="form-control"></textarea></td>
                            <td><textarea name="tahap_3_respons_konseli" class="form-control"></textarea></td>
                        </tr>
                        <tr>
                            <td>4. Pemberian Bantuan</td>
                            <td><textarea name="tahap_4_kegiatan_konselor" class="form-control"></textarea></td>
                            <td><textarea name="tahap_4_respons_konseli" class="form-control"></textarea></td>
                        </tr>
                        <tr>
                            <td>5. Evaluasi dan Penutup</td>
                            <td><textarea name="tahap_5_kegiatan_konselor" class="form-control"></textarea></td>
                            <td><textarea name="tahap_5_respons_konseli" class="form-control"></textarea></td>
                        </tr>
                    </tbody>
                </table>

                <h4 class="mt-4">7. Evaluasi dan Tindak Lanjut</h4>
                <p><strong>Evaluasi Hasil:</strong></p>
                <textarea name="evaluasi_hasil" class="form-control"></textarea>
                <p class="mt-2"><strong>Tindak Lanjut:</strong></p>
                <textarea name="tindak_lanjut" class="form-control"></textarea>

                <div class="d-flex justify-content-around mt-5">
                    <div class="form-group signature-block">
                        <p class="signature-location"><input type="text" name="tempat_tanggal" class="form-control text-right" value=""></p>
                        <p class="signature-title">Mengetahui, Kepala Sekolah</p>
                        <div class="signature-space"></div>
                        <p class="signature-name"><input type="text" name="kepala_sekolah_nama" class="form-control text-right" value=""></p>
                        <p class="signature-nip"><input type="text" name="kepala_sekolah_nip" class="form-control text-right" value=""></p>
                    </div>

                    <div class="form-group signature-block">
                        <p class="signature-title">Guru BK</p>
                        <div class="signature-space"></div>
                        <p class="signature-name"><input type="text" name="guru_bk_nama" class="form-control text-right" value=""></p>
                        <p class="signature-nip"><input type="text" name="guru_bk_nip" class="form-control text-right" value=""></p>
                    </div>
                </div>

                <div class="form-group no-print mt-4">
                    <button type="submit" class="btn btn-primary">Simpan RPL</button>
                    <button type="button" class="btn btn-secondary" onclick="window.print()">Cetak</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script>
$(document).ready(function() {
    $('#student_selector').on('change', function() {
        var studentData = $(this).val();
        if (studentData) {
            var student = JSON.parse(studentData);
            
            // Populate Identitas Layanan
            $('input[name="nama_konseli"]').val(student.nama_lengkap);
            $('input[name="kelas_semester"]').val(student.kelas);
            $('textarea[name="masalah"]').val(''); // Clear problem field
            
            // Populate Guru BK
            $('input[name="guru_bk_nama"]').val(student.guru_terpilih);

        } else {
            // Clear fields if no student is selected
            $('input[name="nama_konseli"]').val('');
            $('input[name="kelas_semester"]').val('');
            $('textarea[name="masalah"]').val('');
            $('input[name="guru_bk_nama"]').val('');
        }
    });

    // Auto-resize textareas and contenteditable divs
    $('textarea.form-control, textarea.form-control-plaintext, div[contenteditable="true"].form-control').each(function () {
        this.setAttribute('style', 'height:' + (this.scrollHeight) + 'px;overflow-y:hidden;');
    }).on('input', function () {
        this.style.height = 'auto';
        this.style.height = (this.scrollHeight) + 'px';
    });
    
    // Check if a student is pre-selected and trigger change
    if ($('#student_selector').val()) {
        $('#student_selector').trigger('change');
    }

    // Sync content of media_alat_editor to hidden textarea
    $('#media_alat_editor').on('input', function() {
        var content = '';
        $(this).find('li').each(function() {
            content += $(this).text() + '\n';
        });
        $('#media_alat').val(content.trim());
    });

    // Sync content of sumber_referensi_editor to hidden textarea
    $('#sumber_referensi_editor').on('input', function() {
        var content = '';
        $(this).find('li').each(function() {
            content += $(this).text() + '\n';
        });
        $('#sumber_referensi').val(content.trim());
    });
});
</script>

<?php include '_footer.php'; ?>
