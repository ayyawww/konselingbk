<?php
// Logika penanganan POST telah dipindahkan ke update_registration_status.php

$page_title = "Pendaftaran Konseling";
include '../config.php'; // Pastikan config di-include sebelum _header.php
include '_header.php';

// Build SQL query with filters and search
$sql = "SELECT * FROM registrations WHERE 1=1"; // Start with a true condition

$params = [];
$types = "";

// Filter by status
if (isset($_GET['status']) && $_GET['status'] != '') {
    $status = $_GET['status'];
    $sql .= " AND status = ?";
    $params[] = $status;
    $types .= "s";
}

// Search by name or NIS
if (isset($_GET['search']) && $_GET['search'] != '') {
    $search_query = '%' . $_GET['search'] . '%';
    $sql .= " AND (nama_lengkap LIKE ? OR nis LIKE ?)";
    $params[] = $search_query;
    $params[] = $search_query;
    $types .= "ss";
}

$sql .= " ORDER BY reg_date DESC";

$stmt = $conn->prepare($sql);
if ($stmt === false) {
    die("ERROR: Gagal menyiapkan query pencarian: " . $conn->error);
}

if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();
?>

<h1 class="mt-4">Daftar Pendaftaran Konseling</h1>
<p class="lead">Kelola permohonan konseling dari siswa.</p>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Filter dan Pencarian</h6>
    </div>
    <div class="card-body">
        <form action="view_registrations.php" method="GET" class="form-inline mb-3">
            <div class="form-group mr-3">
                <label for="filter_status" class="mr-2">Status:</label>
                <select class="form-control" id="filter_status" name="status">
                    <option value="">Semua</option>
                    <option value="pending" <?php echo (isset($_GET['status']) && $_GET['status'] == 'pending') ? 'selected' : ''; ?>>Menunggu</option>
                    <option value="approved" <?php echo (isset($_GET['status']) && $_GET['status'] == 'approved') ? 'selected' : ''; ?>>Disetujui</option>
                    <option value="rejected" <?php echo (isset($_GET['status']) && $_GET['status'] == 'rejected') ? 'selected' : ''; ?>>Ditolak</option>
                </select>
            </div>
            <div class="form-group mr-3">
                <label for="search_query" class="mr-2">Cari:</label>
                <input type="text" class="form-control" id="search_query" name="search" value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>" placeholder="Nama atau NIS">
            </div>
            <button type="submit" class="btn btn-primary">Filter/Cari</button>
            <a href="view_registrations.php" class="btn btn-secondary ml-2">Atur Ulang</a>
        </form>
    </div>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Data Pendaftaran</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th class="d-none d-md-table-cell">ID</th>
                        <th>Nama Lengkap</th>
                        <th>NIS</th>
                        <th class="d-none d-md-table-cell">Jenis Kelamin</th>
                        <th class="d-none d-md-table-cell">Tanggal Lahir</th>
                        <th class="d-none d-md-table-cell">Kelas</th>
                        <th class="d-none d-md-table-cell">Nomor HP</th>
                        <th class="d-none d-md-table-cell">Alamat</th>
                        <th>Jenis Konseling</th>
                        <th class="d-none d-md-table-cell">Guru Terpilih</th>
                        <th>Status</th>
                        <th class="d-none d-md-table-cell">Tanggal Daftar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="registrations-table-body">
                    <?php
                    if ($result->num_rows > 0) {
                        $new_registration_ids = [];
                        while($row = $result->fetch_assoc()) {
                            if (isset($row['is_new']) && $row['is_new']) {
                                $new_registration_ids[] = $row['id'];
                            }
                            ?>
                            <tr>
                                <td class="d-none d-md-table-cell"><?php echo $row['id']; ?></td>
                                <td>
                                    <?php echo $row['nama_lengkap']; ?>
                                    <?php if (isset($row['is_new']) && $row['is_new']) { echo ' <span class="notification-dot"></span>'; } ?>
                                </td>
                                <td><?php echo $row['nis']; ?></td>
                                <td class="d-none d-md-table-cell"><?php echo $row['jenis_kelamin']; ?></td>
                                <td class="d-none d-md-table-cell"><?php echo $row['tanggal_lahir']; ?></td>
                                <td class="d-none d-md-table-cell"><?php echo $row['kelas']; ?></td>
                                <td class="d-none d-md-table-cell"><?php echo $row['nomor_hp']; ?></td>
                                <td class="d-none d-md-table-cell"><?php echo $row['alamat']; ?></td>
                                <td><?php echo $row['jenis_konseling']; ?></td>
                                <td class="d-none d-md-table-cell"><?php echo htmlspecialchars($row['guru_terpilih']); ?></td>
                                <td id="status-cell-<?php echo $row['id']; ?>">
                                    <?php
                                    if ($row['status'] == 'pending') {
                                        echo "<span class='badge badge-warning'>Menunggu</span>";
                                    } elseif ($row['status'] == 'approved') {
                                        echo "<span class='badge badge-success'>Disetujui</span>";
                                    } else {
                                        echo "<span class='badge badge-danger'>Ditolak</span>";
                                    }
                                    ?>
                                </td>
                                <td class="d-none d-md-table-cell"><?php echo $row['reg_date']; ?></td>
                                <td id="action-cell-<?php echo $row['id']; ?>">
                                    <?php if ($row['status'] == 'pending'): ?>
                                        <button class="btn btn-success btn-sm action-btn" data-id="<?php echo $row['id']; ?>" data-action="approved">Setujui</button>
                                        <button class="btn btn-danger btn-sm action-btn" data-id="<?php echo $row['id']; ?>" data-action="rejected">Tolak</button>
                                    <?php elseif ($row['status'] == 'approved'): ?>
                                        <?php if ($row['jenis_konseling'] == 'Online'):
                                            $whatsapp_number = preg_replace('/^0/', '62', $row['nomor_hp']);
                                            if (!preg_match('/^\+62/', $whatsapp_number)) {
                                                $whatsapp_number = '+' . $whatsapp_number;
                                            }
                                            $message_text = "Halo " . htmlspecialchars($row['nama_lengkap']) . ", permohonan konseling online Anda telah disetujui. ";
                                            if (!empty($row['guru_terpilih'])) {
                                                $message_text .= "Ada yang bisa ". htmlspecialchars($row['guru_terpilih']) . " bantu dari masalahmu ini?";
                                            } else {
                                                $message_text .= "Admin akan segera menjadwalkan sesi. Mohon tunggu informasi lebih lanjut atau berikan ketersediaan Anda.";
                                            }
                                            $whatsapp_link = "https://wa.me/" . $whatsapp_number . "?text=" . urlencode($message_text);
                                        ?>
                                            <a href='<?php echo $whatsapp_link; ?>' target='_blank' class='btn btn-success btn-sm'>
                                                <i class="bi bi-whatsapp"></i> Kirim WA
                                            </a>
                                        <?php else: // Offline counseling ?>
                                            <a href='jadwal.php?registration_id=<?php echo $row['id']; ?>' class='btn btn-primary btn-sm'>Jadwal</a>
                                        <?php endif; ?>
                                        <a href='rpl.php?registration_id=<?php echo $row['id']; ?>' class='btn btn-info btn-sm ml-1'>RPL</a>
                                    <?php else: ?>
                                        <span class='badge badge-danger'>Ditolak</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php
                        }
                    } else {
                        echo "<tr><td colspan='13' class='text-center'>Tidak ada pendaftaran konseling.</td></tr>";
                    }

                    // Mark new registrations as read
                    if (!empty($new_registration_ids)) {
                        $ids_string = implode(',', $new_registration_ids);
                        $sql_update_new = "UPDATE registrations SET is_new = 0 WHERE id IN ($ids_string)";
                        if ($conn->query($sql_update_new) === FALSE) {
                            error_log("Failed to mark registrations as read: " . $conn->error);
                        }
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tableBody = document.getElementById('registrations-table-body');

    tableBody.addEventListener('click', function(event) {
        const target = event.target;
        if (target.classList.contains('action-btn')) {
            const id = target.dataset.id;
            const action = target.dataset.action;

            if (!confirm(`Anda yakin ingin ${action === 'approved' ? 'menyetujui' : 'menolak'} pendaftaran ini?`)) {
                return;
            }

            fetch('update_registration_status.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ id: id, status: action }),
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Update status cell
                    const statusCell = document.getElementById(`status-cell-${id}`);
                    if (data.new_status === 'approved') {
                        statusCell.innerHTML = `<span class='badge badge-success'>Disetujui</span>`;
                    } else {
                        statusCell.innerHTML = `<span class='badge badge-danger'>Ditolak</span>`;
                    }

                    // Update action cell
                    const actionCell = document.getElementById(`action-cell-${id}`);
                    if (data.new_status === 'approved') {
                        actionCell.innerHTML = `
                            <a href='jadwal.php?registration_id=${id}' class='btn btn-primary btn-sm'>Jadwal</a>
                            <a href='rpl.php?registration_id=${id}' class='btn btn-info btn-sm ml-1'>RPL</a>`;
                    } else {
                        actionCell.innerHTML = `<span class='badge badge-danger'>Ditolak</span>`;
                    }
                } else {
                    alert('Gagal memperbarui status: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi galat saat menghubungi server.');
            });
        }
    });
});
</script>

<?php include '_footer.php'; ?>