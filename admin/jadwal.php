<?php
$page_title = "Buat Jadwal Konseling Baru";
include '_header.php';

// --- Prefill Logic for the Form ---
$prefill_student_id = null;
$prefill_teacher_id = null;
$prefill_date = date('Y-m-d'); // Current date

if (isset($_GET['registration_id'])) {
    $prefill_student_id = $_GET['registration_id'];

    // Fetch student details to pre-select the teacher
    $sql_student_details = "SELECT guru_terpilih FROM registrations WHERE id = ?";
    $stmt_student_details = $conn->prepare($sql_student_details);
    $stmt_student_details->bind_param("i", $prefill_student_id);
    $stmt_student_details->execute();
    $result_student_details = $stmt_student_details->get_result();
    if ($student_details = $result_student_details->fetch_assoc()) {
        if (!empty($student_details['guru_terpilih'])) {
            $sql_teacher_id = "SELECT id FROM teachers WHERE nama_guru = ?";
            $stmt_teacher_id = $conn->prepare($sql_teacher_id);
            $stmt_teacher_id->bind_param("s", $student_details['guru_terpilih']);
            $stmt_teacher_id->execute();
            $result_teacher_id = $stmt_teacher_id->get_result();
            if ($teacher_details = $result_teacher_id->fetch_assoc()) {
                $prefill_teacher_id = $teacher_details['id'];
            }
        }
    }
}
?>

<h1 class="mt-4">Buat Jadwal Konseling Baru</h1>
<p class="lead">Gunakan formulir di bawah ini untuk membuat jadwal konseling baru.</p>

<?php
// Display success or error messages
if (isset($_GET['success']) && isset($_GET['msg'])) {
    echo '<div class="alert alert-success" role="alert">' . htmlspecialchars($_GET['msg']) . '</div>';
}
if (isset($_GET['error']) && isset($_GET['msg'])) {
    echo '<div class="alert alert-danger" role="alert">' . htmlspecialchars($_GET['msg']) . '</div>';
}
?>

<!-- Form to Create New Schedule -->
<div class="card shadow mb-4">
    <div class="card-header">
        <h6 class="m-0 font-weight-bold text-primary">Buat Jadwal Baru</h6>
    </div>
    <div class="card-body">
        <form action="save_schedule.php" method="post">
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="student">Siswa</label>
                        <select class="form-control" id="student" name="student_id" required>
                            <option value="">Pilih Siswa...</option>
                            <?php
                            $sql_students = "SELECT id, nama_lengkap FROM registrations WHERE status = 'approved'";
                            $result_students = $conn->query($sql_students);
                            while ($row = $result_students->fetch_assoc()) {
                                $selected = ($row['id'] == $prefill_student_id) ? 'selected' : '';
                                echo "<option value='" . $row['id'] . "' " . $selected . ">" . htmlspecialchars($row['nama_lengkap']) . "</option>";
                            }
                            
                            ?>
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="teacher">Guru</label>
                        <select class="form-control" id="teacher" name="teacher_id" required>
                            <option value="">Pilih Guru...</option>
                            <?php
                            $sql_teachers = "SELECT id, nama_guru FROM teachers";
                            $result_teachers = $conn->query($sql_teachers);
                            while ($row = $result_teachers->fetch_assoc()) {
                                $selected = ($row['id'] == $prefill_teacher_id) ? 'selected' : '';
                                echo "<option value='" . $row['id'] . "' " . $selected . ">" . htmlspecialchars($row['nama_guru']) . "</option>";
                            }
                            ?>
                        </select>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="date">Tanggal</label>
                        <input type="date" class="form-control" id="date" name="date" value="<?php echo $prefill_date; ?>" required>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="time">Waktu</label>
                        <input type="time" class="form-control" id="time" name="time" required>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="room">Ruang</label>
                        <input type="text" class="form-control" id="room" name="room" placeholder="Contoh: Ruang BK 1">
                    </div>
                </div>
            </div>
            <div class="form-group">
                <label for="notes">Keterangan</label>
                <textarea class="form-control" id="notes" name="notes" rows="3" placeholder="Informasi tambahan..."></textarea>
            </div>

            <button type="submit" name="save" class="btn btn-primary">Simpan Jadwal</button>
            <button type="submit" name="send_wa" class="btn btn-success">Simpan dan Kirim WA</button>
        </form>
    </div>
</div>

<?php include '_footer.php'; ?>
