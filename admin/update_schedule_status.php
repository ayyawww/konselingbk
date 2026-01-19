<?php
include '../config.php';
include 'auth.php';

if (isset($_GET['id']) && isset($_GET['status'])) {
    $schedule_id = $_GET['id'];
    $status = $_GET['status'];

    // Validasi status
    $allowed_statuses = ['selesai', 'dibatalkan'];
    if (!in_array($status, $allowed_statuses)) {
        header("Location: index.php?error=1&msg=" . urlencode("Status tidak valid."));
        exit();
    }

    // Update status di database
    $sql = "UPDATE jadwal SET status = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);

    if ($stmt === false) {
        error_log("Prepare failed in update_schedule_status.php: " . $conn->error);
        header("Location: index.php?error=1&msg=" . urlencode("Gagal menyiapkan query database."));
        exit();
    }

    $stmt->bind_param("si", $status, $schedule_id);

    if ($stmt->execute()) {
        if ($status === 'selesai') {
            header("Location: selesai.php");
            exit();
        } else {
            header("Location: index.php?success=1&msg=" . urlencode("Status jadwal berhasil diperbarui."));
            exit();
        }
    } else {
        error_log("Execute failed in update_schedule_status.php: " . $stmt->error);
        header("Location: index.php?error=1&msg=" . urlencode("Gagal memperbarui status jadwal: " . $stmt->error));
        exit();
    }
} else {
    header("Location: index.php");
    exit();
}
?>
