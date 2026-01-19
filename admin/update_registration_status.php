<?php
include '../config.php';
include 'auth.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    $id = $input['id'] ?? null;
    $status = $input['status'] ?? null;

    if ($id && ($status === 'approved' || $status === 'rejected')) {
        $sql = "UPDATE registrations SET status = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        if ($stmt) {
            $stmt->bind_param("si", $status, $id);
            if ($stmt->execute()) {
                echo json_encode(['success' => true, 'new_status' => $status]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Gagal mengeksekusi query.']);
            }
            $stmt->close();
        } else {
            echo json_encode(['success' => false, 'message' => 'Gagal menyiapkan query.']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'ID atau status tidak valid.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Metode permintaan tidak valid.']);
}
?>
