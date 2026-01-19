<?php
include '../config.php';
include 'auth.php';

// Set header to return JSON
header('Content-Type: application/json');

// Query for new registrations
$sql = "SELECT COUNT(*) AS new_registrations FROM registrations WHERE is_new = 1";
$result = $conn->query($sql);

if ($result === false) {
    echo json_encode(['error' => 'Failed to execute query: ' . $conn->error]);
    exit();
}

$row = $result->fetch_assoc();
$new_registrations_count = $row['new_registrations'];

// Return the number of new registrations
echo json_encode(['new_registrations' => $new_registrations_count]);
?>
