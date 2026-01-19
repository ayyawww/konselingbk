<?php
include 'auth.php';
include '../config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect all POST data
    $semester = $_POST['semester'] ?? null;
    $tahun_pelajaran = $_POST['tahun_pelajaran'] ?? null;
    $komponen_layanan = $_POST['komponen_layanan'] ?? null;
    $bidang_konseling = $_POST['bidang_konseling'] ?? null;
    $fungsi_layanan = $_POST['fungsi_layanan'] ?? null;
    $nama_konseli = $_POST['nama_konseli'] ?? null;
    $kelas_semester = $_POST['kelas_semester'] ?? null;
    $waktu_pertemuan = $_POST['waktu_pertemuan'] ?? null;
    $masalah = $_POST['masalah'] ?? null;
    $tujuan_umum = $_POST['tujuan_umum'] ?? null;
    $tujuan_khusus = $_POST['tujuan_khusus'] ?? null;
    $pendekatan = $_POST['pendekatan'] ?? null;
    $teknik_pemecahan_masalah = $_POST['teknik_pemecahan_masalah'] ?? null;

    $media_alat_items = [];
    for ($i = 1; $i <= 4; $i++) {
        if (!empty($_POST['media_alat_' . $i])) {
            $media_alat_items[] = $_POST['media_alat_' . $i];
        }
    }
    $media_alat = implode("\n", $media_alat_items);

    $sumber_referensi_items = [];
    for ($i = 1; $i <= 3; $i++) {
        if (!empty($_POST['sumber_referensi_' . $i])) {
            $sumber_referensi_items[] = $_POST['sumber_referensi_' . $i];
        }
    }
    $sumber_referensi = implode("\n", $sumber_referensi_items);

    $tahap_1_kegiatan_konselor = $_POST['tahap_1_kegiatan_konselor'] ?? null;
    $tahap_1_respons_konseli = $_POST['tahap_1_respons_konseli'] ?? null;
    $tahap_2_kegiatan_konselor = $_POST['tahap_2_kegiatan_konselor'] ?? null;
    $tahap_2_respons_konseli = $_POST['tahap_2_respons_konseli'] ?? null;
    $tahap_3_kegiatan_konselor = $_POST['tahap_3_kegiatan_konselor'] ?? null;
    $tahap_3_respons_konseli = $_POST['tahap_3_respons_konseli'] ?? null;
    $tahap_4_kegiatan_konselor = $_POST['tahap_4_kegiatan_konselor'] ?? null;
    $tahap_4_respons_konseli = $_POST['tahap_4_respons_konseli'] ?? null;
    $tahap_5_kegiatan_konselor = $_POST['tahap_5_kegiatan_konselor'] ?? null;
    $tahap_5_respons_konseli = $_POST['tahap_5_respons_konseli'] ?? null;
    $evaluasi_hasil = $_POST['evaluasi_hasil'] ?? null;
    $tindak_lanjut = $_POST['tindak_lanjut'] ?? null;
    $tempat_tanggal = $_POST['tempat_tanggal'] ?? null;
    $kepala_sekolah_nama = $_POST['kepala_sekolah_nama'] ?? null;
    $kepala_sekolah_nip = $_POST['kepala_sekolah_nip'] ?? null;
    $guru_bk_nama = $_POST['guru_bk_nama'] ?? null;
    $guru_bk_nip = $_POST['guru_bk_nip'] ?? null;

    $sql = "INSERT INTO rpl_reports (
        semester, tahun_pelajaran, komponen_layanan, bidang_konseling, fungsi_layanan, nama_konseli, kelas_semester, waktu_pertemuan, masalah, tujuan_umum, tujuan_khusus, pendekatan, teknik_pemecahan_masalah, media_alat, sumber_referensi,
        tahap_1_kegiatan_konselor, tahap_1_respons_konseli, tahap_2_kegiatan_konselor, tahap_2_respons_konseli, tahap_3_kegiatan_konselor, tahap_3_respons_konseli, tahap_4_kegiatan_konselor, tahap_4_respons_konseli, tahap_5_kegiatan_konselor, tahap_5_respons_konseli,
        evaluasi_hasil, tindak_lanjut, tempat_tanggal, kepala_sekolah_nama, kepala_sekolah_nip, guru_bk_nama, guru_bk_nip
    ) VALUES (
        ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?
    )";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssssssssssssssssssssssssssssss",
        $semester, $tahun_pelajaran, $komponen_layanan, $bidang_konseling, $fungsi_layanan, $nama_konseli, $kelas_semester, $waktu_pertemuan, $masalah, $tujuan_umum, $tujuan_khusus, $pendekatan, $teknik_pemecahan_masalah, $media_alat, $sumber_referensi,
        $tahap_1_kegiatan_konselor, $tahap_1_respons_konseli, $tahap_2_kegiatan_konselor, $tahap_2_respons_konseli, $tahap_3_kegiatan_konselor, $tahap_3_respons_konseli, $tahap_4_kegiatan_konselor, $tahap_4_respons_konseli, $tahap_5_kegiatan_konselor, $tahap_5_respons_konseli,
        $evaluasi_hasil, $tindak_lanjut, $tempat_tanggal, $kepala_sekolah_nama, $kepala_sekolah_nip, $guru_bk_nama, $guru_bk_nip
    );

    if ($stmt->execute()) {
        header("Location: rpl.php?status=success");
        exit();
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    $stmt->close();
    $conn->close();
} else {
    header("Location: rpl.php");
    exit();
}
?>