<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "konseling_db";

// Create connection
$conn = new mysqli($servername, $username, $password);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error . "<br><br>Please make sure your MySQL server is running in the XAMPP control panel.");
}

// Function to check and reconnect if the server has gone away
if (!function_exists('check_and_reconnect')) {
    function check_and_reconnect($conn, $servername, $username, $password, $dbname) {
        if (!$conn->ping()) {
            $conn = new mysqli($servername, $username, $password, $dbname);
            if ($conn->connect_error) {
                die("Reconnection failed: " . $conn->connect_error);
            }
        }
        return $conn;
    }
}


// Create database if it doesn't exist
$conn = check_and_reconnect($conn, $servername, $username, $password, $dbname);
$sql = "CREATE DATABASE IF NOT EXISTS $dbname";
if ($conn->query($sql) === TRUE) {
  // echo "Database created successfully or already exists";
} else {
  echo "Error creating database: " . $conn->error;
}

// Select the database
$conn->select_db($dbname);

// SQL to create tables
$sql_registrations = "CREATE TABLE IF NOT EXISTS registrations (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama_lengkap VARCHAR(255) NOT NULL,
    nis VARCHAR(50) NOT NULL,
    jenis_kelamin VARCHAR(20) NOT NULL,
    tanggal_lahir DATE NOT NULL,
    kelas VARCHAR(20) NOT NULL,
    nomor_hp VARCHAR(20) NOT NULL,
    alamat TEXT NOT NULL,
    jenis_konseling VARCHAR(20) NOT NULL,
    guru_terpilih VARCHAR(255) NULL,
    status VARCHAR(20) DEFAULT 'pending',
    reg_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)";

$sql_reports = "CREATE TABLE IF NOT EXISTS reports (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    kode VARCHAR(50) NOT NULL,
    tanggal DATE NOT NULL,
    pertemuan_ke INT(3) NOT NULL,
    format VARCHAR(20) NOT NULL,
    nama VARCHAR(255) NOT NULL,
    jenis_kelamin VARCHAR(20) NOT NULL,
    nis VARCHAR(50) NOT NULL,
    kelas VARCHAR(20) NOT NULL,
    nomor_hp VARCHAR(20) NOT NULL,
    alamat TEXT NOT NULL,
    klasifikasi_masalah VARCHAR(50) NOT NULL,
    spesifikasi_masalah TEXT NOT NULL,
    deskripsi_masalah TEXT NOT NULL,
    gejala TEXT NOT NULL,
    pembinaan TEXT NOT NULL,
    penilaian TEXT NOT NULL,
    prospek TEXT NOT NULL,
    rencana_tindak_lanjut TEXT NOT NULL,
    status VARCHAR(50) DEFAULT 'Belum Selesai',
    reg_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)";

// Add status column to reports table if it doesn't exist
$conn = check_and_reconnect($conn, $servername, $username, $password, $dbname);
$sql_alter_reports = "ALTER TABLE reports ADD COLUMN status VARCHAR(50) DEFAULT 'Belum Selesai'";
$result = $conn->query("SHOW COLUMNS FROM reports LIKE 'status'");
if ($result && $result->num_rows == 0) {
    $conn->query($sql_alter_reports);
}

$sql_teachers = "CREATE TABLE IF NOT EXISTS teachers (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama_guru VARCHAR(255) NOT NULL,
    reg_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)";

$sql_jadwal = "CREATE TABLE IF NOT EXISTS jadwal (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    registration_id INT(6) UNSIGNED NOT NULL,
    teacher_id INT(6) UNSIGNED NOT NULL,
    date DATE NOT NULL,
    time TIME NOT NULL,
    room VARCHAR(255) NULL,
    notes TEXT NULL,
    status VARCHAR(20) DEFAULT 'scheduled',
    FOREIGN KEY (registration_id) REFERENCES registrations(id),
    FOREIGN KEY (teacher_id) REFERENCES teachers(id)
)";

// Hapus dan buat ulang tabel jadwal untuk memastikan skema terbaru (hanya untuk pengembangan)
// $conn->query("DROP TABLE IF EXISTS jadwal");

$conn = check_and_reconnect($conn, $servername, $username, $password, $dbname);
if ($conn->query($sql_jadwal) === TRUE) {
    // echo "Table jadwal created successfully or already exists";
} else {
    echo "Error creating table jadwal: " . $conn->error;
}



$conn = check_and_reconnect($conn, $servername, $username, $password, $dbname);
if ($conn->query($sql_registrations) === TRUE) {
    // echo "Table registrations created successfully or already exists";
} else {
    echo "Error creating table registrations: " . $conn->error;
}

// Add is_new column to registrations table if it doesn't exist
$sql_alter_registrations_is_new = "ALTER TABLE registrations ADD COLUMN is_new TINYINT(1) NOT NULL DEFAULT 1";
$result = $conn->query("SHOW COLUMNS FROM registrations LIKE 'is_new'");
if ($result && $result->num_rows == 0) {
    if ($conn->query($sql_alter_registrations_is_new) === TRUE) {
        error_log("Successfully added is_new column to registrations table.");
    } else {
        error_log("Failed to add is_new column to registrations table: " . $conn->error);
    }
}

$conn = check_and_reconnect($conn, $servername, $username, $password, $dbname);
if ($conn->query($sql_reports) === TRUE) {
    // echo "Table reports created successfully or already exists";
}

$conn = check_and_reconnect($conn, $servername, $username, $password, $dbname);
if ($conn->query($sql_teachers) === TRUE) {
    // echo "Table teachers created successfully or already exists";
} else {
    echo "Error creating table teachers: " . $conn->error;
}

$conn = check_and_reconnect($conn, $servername, $username, $password, $dbname);
if ($conn->query($sql_jadwal) === TRUE) {
    // echo "Table jadwal created successfully or already exists";
} else {
    echo "Error creating table jadwal: " . $conn->error;
}

// Add is_new column to jadwal table if it doesn't exist
$sql_alter_jadwal_is_new = "ALTER TABLE jadwal ADD COLUMN is_new TINYINT(1) NOT NULL DEFAULT 1";
$result = $conn->query("SHOW COLUMNS FROM jadwal LIKE 'is_new'");
if ($result && $result->num_rows == 0) {
    if ($conn->query($sql_alter_jadwal_is_new) === TRUE) {
        error_log("Successfully added is_new column to jadwal table.");
    } else {
        error_log("Failed to add is_new column to jadwal table: " . $conn->error);
    }
}

?>