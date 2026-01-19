<?php
include '../config.php';
include 'auth.php';

if (isset($_POST['save']) || isset($_POST['send_wa'])) {
    $student_id = $_POST['student_id'];
    $teacher_id = $_POST['teacher_id'];
    $date = $_POST['date'];
    $time = $_POST['time'];
    $room = $_POST['room'];
    $notes = $_POST['notes'];

    // Save to database
    $sql = "INSERT INTO jadwal (registration_id, teacher_id, date, time, room, notes) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);

    if ($stmt === false) {
        // Log the error for debugging
        error_log("Prepare failed in save_schedule.php: " . $conn->error);
        // Redirect with a more specific error message
        header("Location: jadwal.php?error=1&msg=" . urlencode("Gagal menyiapkan query database. Mohon coba lagi atau hubungi administrator."));
        exit();
    }

    $stmt->bind_param("iissss", $student_id, $teacher_id, $date, $time, $room, $notes);
    
    if ($stmt->execute()) {
        // Simpan data jadwal ke session untuk reminder
        $_SESSION['latest_schedule'] = [
            'student_id' => $student_id,
            'teacher_id' => $teacher_id,
            'date' => $date,
            'time' => $time,
            'room' => $room,
            'notes' => $notes
        ];

        if (isset($_POST['send_wa'])) {
            // Get student's phone number and name
            $sql_student = "SELECT nama_lengkap, nomor_hp FROM registrations WHERE id = ?";
            $stmt_student = $conn->prepare($sql_student);
            if ($stmt_student === false) {
                error_log("Prepare failed for student query in save_schedule.php: " . $conn->error);
                header("Location: jadwal.php?success=1&msg=" . urlencode("Jadwal berhasil disimpan, tetapi gagal menyiapkan pengiriman WA."));
                exit();
            }
            $stmt_student->bind_param("i", $student_id);
            $stmt_student->execute();
            $result_student = $stmt_student->get_result();
            $student = $result_student->fetch_assoc();

            // Get teacher's name
            $sql_teacher = "SELECT id, nama_guru FROM teachers WHERE id = ?";
            $stmt_teacher = $conn->prepare($sql_teacher);
            if ($stmt_teacher === false) {
                error_log("Prepare failed for teacher query in save_schedule.php: " . $conn->error);
                header("Location: jadwal.php?success=1&msg=" . urlencode("Jadwal berhasil disimpan, tetapi gagal menyiapkan pengiriman WA."));
                exit();
            }
            $stmt_teacher->bind_param("i", $teacher_id);
            $stmt_teacher->execute();
            $result_teacher = $stmt_teacher->get_result();
            $teacher = $result_teacher->fetch_assoc();

            $student_name = $student['nama_lengkap'];
            $student_phone = $student['nomor_hp'];

            // Format phone number for WhatsApp (remove leading 0, add +62)
            $whatsapp_number = preg_replace('/^0/', '62', $student_phone);
            if (!preg_match('/^\+62/', $whatsapp_number)) {
                $whatsapp_number = '+' . $whatsapp_number;
            }

            $teacher_name = $teacher['nama_guru'];
            $formatted_date = date('d-m-Y', strtotime($date));
            $formatted_time = date('H:i', strtotime($time));

            $message = "Yth. Siswa " . $student_name . ",\n\n";
            $message .= "Dengan ini kami memberitahukan bahwa jadwal konseling untuk Anda telah ditetapkan sebagai berikut:\n\n";
            $message .= "Tanggal: " . $formatted_date . "\n";
            $message .= "Waktu: " . $formatted_time . " WIB\n";
            $message .= "Tempat: " . $room . "\n";
            $message .= "Guru Konselor: " . $teacher_name . "\n";
            $message .= "Keterangan: " . $notes . "\n\n";
            $message .= "Mohon kehadirannya tepat waktu. Atas perhatiannya kami ucapkan terima kasih.\n\n";
            $message .= "Hormat kami,\n";
            $message .= "Bimbingan Konseling";

            $wa_url = "https://api.whatsapp.com/send?phone=" . $whatsapp_number . "&text=" . urlencode($message);
            
            header("Location: " . $wa_url);
            exit();
        } else {
            header("Location: jadwal.php?success=1&msg=" . urlencode("Jadwal berhasil disimpan!"));
            exit();
        }
    } else {
        // Log the error for debugging
        error_log("Execute failed in save_schedule.php: " . $stmt->error);
        // Redirect with a more specific error message
        header("Location: jadwal.php?error=1&msg=" . urlencode("Gagal menyimpan jadwal ke database: " . $stmt->error));
        exit();
    }
} else {
    header("Location: jadwal.php");
    exit();
}
?>
