<?php
include 'auth.php';
include '../config.php';

$page_title = "Kelola Guru BK";

// Handle Add/Delete Teacher
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action'])) {
    if ($_POST['action'] == 'add_teacher' && !empty($_POST['nama_guru'])) {
        $nama_guru = $_POST['nama_guru'];
        $stmt = $conn->prepare("INSERT INTO teachers (nama_guru) VALUES (?)");
        $stmt->bind_param("s", $nama_guru);
        $stmt->execute();
        $stmt->close();
    } elseif ($_POST['action'] == 'delete_teacher' && isset($_POST['teacher_id'])) {
        $teacher_id = $_POST['teacher_id'];
        $stmt = $conn->prepare("DELETE FROM teachers WHERE id = ?");
        $stmt->bind_param("i", $teacher_id);
        $stmt->execute();
        $stmt->close();
    }
    header("Location: manage_teachers.php");
    exit();
}

// Fetch all teachers
$teachers = [];
$result = $conn->query("SELECT id, nama_guru FROM teachers ORDER BY nama_guru ASC");
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $teachers[] = $row;
    }
}

include '_header.php';
?>

<h1 class="mt-4">Kelola Guru BK</h1>
<p class="lead">Tambah, edit, atau hapus data guru bimbingan konseling.</p>

<div class="row">
    <div class="col-md-6">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Tambah Guru Baru</h6>
            </div>
            <div class="card-body">
                <form action="manage_teachers.php" method="POST">
                    <input type="hidden" name="action" value="add_teacher">
                    <div class="form-group">
                        <label for="nama_guru">Nama Guru:</label>
                        <input type="text" class="form-control" id="nama_guru" name="nama_guru" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Tambah Guru</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Daftar Guru BK</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Nama Guru</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($teachers)): ?>
                                <?php foreach ($teachers as $teacher): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($teacher['nama_guru']); ?></td>
                                        <td>
                                            <form action="manage_teachers.php" method="POST" style="display:inline;">
                                                <input type="hidden" name="action" value="delete_teacher">
                                                <input type="hidden" name="teacher_id" value="<?php echo $teacher['id']; ?>">
                                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus guru ini?');">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="2" class="text-center">Belum ada guru yang terdaftar.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '_footer.php'; ?>