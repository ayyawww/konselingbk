<?php
$page_title = "Dashboard";
include '_header.php';

// Fetch count of new registrations for today
$sql_registrations_today = "SELECT COUNT(*) AS total_today FROM registrations WHERE DATE(reg_date) = CURDATE()";
$result_registrations_today = $conn->query($sql_registrations_today);
$row_registrations_today = $result_registrations_today->fetch_assoc();
$total_registrations_today = $row_registrations_today['total_today'];

// Fetch count of total unique students with a schedule
$sql_total_scheduled = "SELECT COUNT(DISTINCT registration_id) AS total_scheduled FROM jadwal";
$result_total_scheduled = $conn->query($sql_total_scheduled);
$row_total_scheduled = $result_total_scheduled->fetch_assoc();
$total_scheduled_students = $row_total_scheduled['total_scheduled'];

// --- Time-based Counseling Stats ---
// Today
$sql_schedules_today = "SELECT COUNT(id) AS total FROM jadwal WHERE DATE(date) = CURDATE()";
$result_schedules_today = $conn->query($sql_schedules_today);
$row_schedules_today = $result_schedules_today->fetch_assoc();
$total_schedules_today = $row_schedules_today['total'];

// This Week
$sql_schedules_week = "SELECT COUNT(id) AS total FROM jadwal WHERE YEARWEEK(date, 1) = YEARWEEK(CURDATE(), 1)";
$result_schedules_week = $conn->query($sql_schedules_week);
$row_schedules_week = $result_schedules_week->fetch_assoc();
$total_schedules_week = $row_schedules_week['total'];

// This Month
$sql_schedules_month = "SELECT COUNT(id) AS total FROM jadwal WHERE MONTH(date) = MONTH(CURDATE()) AND YEAR(date) = YEAR(CURDATE())";
$result_schedules_month = $conn->query($sql_schedules_month);
$row_schedules_month = $result_schedules_month->fetch_assoc();
$total_schedules_month = $row_schedules_month['total'];

// This Year
$sql_schedules_year = "SELECT COUNT(id) AS total FROM jadwal WHERE YEAR(date) = YEAR(CURDATE())";
$result_schedules_year = $conn->query($sql_schedules_year);
$row_schedules_year = $result_schedules_year->fetch_assoc();
$total_schedules_year = $row_schedules_year['total'];


// Fetch today's schedules for the table
$today_schedules = [];
$sql_schedules_table = "
    SELECT 
        j.id AS jadwal_id,
        j.time,
        r.nama_lengkap AS student_name,
        t.nama_guru AS teacher_name,
        j.room,
        j.notes
    FROM jadwal j
    JOIN registrations r ON j.registration_id = r.id
    JOIN teachers t ON j.teacher_id = t.id
    WHERE j.date = CURDATE()
    ORDER BY j.time ASC";
$result_schedules_table = $conn->query($sql_schedules_table);
if ($result_schedules_table && $result_schedules_table->num_rows > 0) {
    while($row = $result_schedules_table->fetch_assoc()) {
        $today_schedules[] = $row;
    }
}
?>

<h1 class="mt-4">Dasbor Statistik</h1>
<p class="lead">Selamat Datang di Dashboard Admin. Berikut adalah statistik konseling.</p>

<?php
// --- Reminder for Last Created Schedule ---
if (isset($_SESSION['latest_schedule'])) {
    $schedule = $_SESSION['latest_schedule'];
    
    // Fetch student name
    $sql_student = "SELECT nama_lengkap FROM registrations WHERE id = ?";
    $stmt_student = $conn->prepare($sql_student);
    $stmt_student->bind_param("i", $schedule['student_id']);
    $stmt_student->execute();
    $result_student = $stmt_student->get_result();
    $student = $result_student->fetch_assoc();
    $student_name = $student ? $student['nama_lengkap'] : 'Siswa tidak ditemukan';

    // Fetch teacher name
    $sql_teacher = "SELECT nama_guru FROM teachers WHERE id = ?";
    $stmt_teacher = $conn->prepare($sql_teacher);
    $stmt_teacher->bind_param("i", $schedule['teacher_id']);
    $stmt_teacher->execute();
    $result_teacher = $stmt_teacher->get_result();
    $teacher = $result_teacher->fetch_assoc();
    $teacher_name = $teacher ? $teacher['nama_guru'] : 'Guru tidak ditemukan';

    $formatted_date = date('d-m-Y', strtotime($schedule['date']));
    $formatted_time = date('H:i', strtotime($schedule['time']));

    echo '
    <div class="alert alert-info alert-dismissible fade show" role="alert">
        <strong>Jadwal Baru Berhasil Dibuat!</strong><br>
        Siswa: <strong>' . htmlspecialchars($student_name) . '</strong><br>
        Guru: <strong>' . htmlspecialchars($teacher_name) . '</strong><br>
        Waktu: <strong>' . $formatted_date . ' jam ' . $formatted_time . '</strong><br>
        Ruang: <strong>' . htmlspecialchars($schedule['room']) . '</strong>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>';

    // Unset the session variable so the reminder is only shown once
    unset($_SESSION['latest_schedule']);
}
?>

<div class="row">
    <div class="col-lg-6 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Pendaftaran Baru (Hari Ini)</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $total_registrations_today; ?> Siswa</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-user-plus fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-6 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Total Siswa Terjadwal</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $total_scheduled_students; ?> Siswa</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-users fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<hr>
<h5 class="mb-3">Statistik Jadwal Konseling</h5>
<div class="row">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-info shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Hari Ini</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $total_schedules_today; ?> Sesi</div>
                    </div>
                    <div class="col-auto"><i class="fas fa-calendar-day fa-2x text-gray-300"></i></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-warning shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Minggu Ini</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $total_schedules_week; ?> Sesi</div>
                    </div>
                    <div class="col-auto"><i class="fas fa-calendar-week fa-2x text-gray-300"></i></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-danger shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Bulan Ini</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $total_schedules_month; ?> Sesi</div>
                    </div>
                    <div class="col-auto"><i class="fas fa-calendar-alt fa-2x text-gray-300"></i></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-secondary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-secondary text-uppercase mb-1">Tahun Ini</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $total_schedules_year; ?> Sesi</div>
                    </div>
                    <div class="col-auto"><i class="fas fa-calendar fa-2x text-gray-300"></i></div>
                </div>
            </div>
        </div>
    </div>
</div>


<?php
// --- Fetch All Schedules for the Table ---
$schedules = [];
$sql_schedules = "
    SELECT 
        j.id,
        r.nama_lengkap AS student_name,
        t.nama_guru AS teacher_name,
        j.date,
        j.time,
        j.room,
        j.notes,
        j.status,
        j.is_new
    FROM jadwal j
    JOIN registrations r ON j.registration_id = r.id
    JOIN teachers t ON j.teacher_id = t.id
    WHERE j.status NOT IN ('selesai', 'dibatalkan')
    ORDER BY j.date DESC, j.time DESC";
$result_schedules = $conn->query($sql_schedules);
if ($result_schedules && $result_schedules->num_rows > 0) {
    while($row = $result_schedules->fetch_assoc()) {
        $schedules[] = $row;
    }
}
?>

<!-- Table of Existing Schedules -->
<div class="card shadow mb-4">
    <div class="card-header">
        <h6 class="m-0 font-weight-bold text-primary">Daftar Jadwal Konseling (Aktif)</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>Siswa</th>
                        <th>Guru</th>
                        <th>Tanggal</th>
                        <th>Waktu</th>
                        <th>Ruang</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if (!empty($schedules)):
                        $new_schedule_ids = [];
                        foreach ($schedules as $schedule):
                            if (isset($schedule['is_new']) && $schedule['is_new']) {
                                $new_schedule_ids[] = $schedule['id'];
                            }

                            $row_class = '';
                            $text_style = '';
                            if ($schedule['status'] == 'selesai') {
                                $row_class = 'table-success';
                            } elseif ($schedule['status'] == 'dibatalkan') {
                                $row_class = 'table-danger';
                                $text_style = 'text-decoration: line-through;';
                            }
                            ?>
                            <tr class="<?php echo $row_class; ?>" style="<?php echo $text_style; ?>">
                                <td>
                                    <?php echo htmlspecialchars($schedule['student_name']); ?>
                                    <?php if (isset($schedule['is_new']) && $schedule['is_new']): ?>
                                        <span class="notification-dot"></span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo htmlspecialchars($schedule['teacher_name']); ?></td>
                                <td><?php echo htmlspecialchars(date('d-m-Y', strtotime($schedule['date']))); ?></td>
                                <td><?php echo htmlspecialchars(date('H:i', strtotime($schedule['time']))); ?></td>
                                <td><?php echo htmlspecialchars($schedule['room']); ?></td>
                                <td>
                                    <?php
                                    if ($schedule['status'] == 'selesai') {
                                        echo '<span class="badge badge-success">Selesai</span>';
                                    } elseif ($schedule['status'] == 'dibatalkan') {
                                        echo '<span class="badge badge-danger">Dibatalkan</span>';
                                    } else {
                                        echo '<span class="badge badge-primary">Belum Selesai</span>';
                                    }
                                    ?>
                                </td>
                                <td>
                                    <?php if ($schedule['status'] != 'selesai' && $schedule['status'] != 'dibatalkan'): ?>
                                        <a href="update_schedule_status.php?id=<?php echo $schedule['id']; ?>&status=selesai" class="btn btn-sm btn-success" onclick="return confirm('Anda yakin ingin menandai jadwal ini sebagai selesai?')">Selesai</a>
                                        <a href="update_schedule_status.php?id=<?php echo $schedule['id']; ?>&status=dibatalkan" class="btn btn-sm btn-danger" onclick="return confirm('Anda yakin ingin membatalkan jadwal ini?')">Batal</a>
                                    <?php else: ?>
                                        <span class="text-muted">Tidak ada aksi</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center">Belum ada jadwal yang dibuat.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php
// --- Fetch Finished/Cancelled Schedules for the History Table ---
$history_schedules = [];
$sql_history_schedules = "
    SELECT 
        j.id,
        r.nama_lengkap AS student_name,
        t.nama_guru AS teacher_name,
        j.date,
        j.time,
        j.room,
        j.status
    FROM jadwal j
    JOIN registrations r ON j.registration_id = r.id
    JOIN teachers t ON j.teacher_id = t.id
    WHERE j.status IN ('selesai', 'dibatalkan')
    ORDER BY j.date DESC, j.time DESC";
$result_history_schedules = $conn->query($sql_history_schedules);
if ($result_history_schedules && $result_history_schedules->num_rows > 0) {
    while($row = $result_history_schedules->fetch_assoc()) {
        $history_schedules[] = $row;
    }
}
?>

<!-- Table of Finished/Cancelled Schedules -->
<div class="card shadow mb-4">
    <div class="card-header">
        <h6 class="m-0 font-weight-bold text-primary">Riwayat Jadwal Konseling</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="historyDataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>Siswa</th>
                        <th>Guru</th>
                        <th>Tanggal</th>
                        <th>Waktu</th>
                        <th>Ruang</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($history_schedules)): ?>
                        <?php foreach ($history_schedules as $schedule): ?>
                            <?php
                            $row_class = '';
                            if ($schedule['status'] == 'selesai') {
                                $row_class = 'table-success';
                            } elseif ($schedule['status'] == 'dibatalkan') {
                                $row_class = 'table-danger';
                            }
                            ?>
                            <tr class="<?php echo $row_class; ?>">
                                <td><?php echo htmlspecialchars($schedule['student_name']); ?></td>
                                <td><?php echo htmlspecialchars($schedule['teacher_name']); ?></td>
                                <td><?php echo htmlspecialchars(date('d-m-Y', strtotime($schedule['date']))); ?></td>
                                <td><?php echo htmlspecialchars(date('H:i', strtotime($schedule['time']))); ?></td>
                                <td><?php echo htmlspecialchars($schedule['room']); ?></td>
                                <td>
                                    <?php
                                    if ($schedule['status'] == 'selesai') {
                                        echo '<span class="badge badge-success">Selesai</span>';
                                    } elseif ($schedule['status'] == 'dibatalkan') {
                                        echo '<span class="badge badge-danger">Dibatalkan</span>';
                                    }
                                    ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center">Belum ada riwayat jadwal.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php
// Mark new schedules as read
if (!empty($new_schedule_ids)) {
    $ids_string = implode(',', $new_schedule_ids);
    $sql_update_new = "UPDATE jadwal SET is_new = 0 WHERE id IN ($ids_string)";
    if ($conn->query($sql_update_new) === FALSE) {
        error_log("Gagal menandai jadwal sebagai telah dibaca: " . $conn->error);
    }
}

include '_footer.php'; 
?>
