<?php
include 'auth.php';
include_once '../config.php';

// Check for new registrations to display a notification dot
$sql_new_registrations = "SELECT COUNT(id) AS new_count FROM registrations WHERE is_new = 1";
$result_new_reg = $conn->query($sql_new_registrations);
$new_registrations_count = 0;
if ($result_new_reg) {
    $new_registrations_count = $result_new_reg->fetch_assoc()['new_count'];
}

// Check for new schedules to display a notification dot
$sql_new_schedules = "SELECT COUNT(id) AS new_count FROM jadwal WHERE is_new = 1";
$result_new_sch = $conn->query($sql_new_schedules);
$new_schedules_count = 0;
if ($result_new_sch) {
    $new_schedules_count = $result_new_sch->fetch_assoc()['new_count'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin BK - <?php echo isset($page_title) ? $page_title : 'Dashboard'; ?></title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="admin_style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="print.css" media="print">

    <style>
        .notification-dot {
            height: 8px;
            width: 8px;
            background-color: #dc3545;
            border-radius: 50%;
            display: inline-block;
            margin-left: 5px;
            vertical-align: middle;
        }
    </style>

    <?php if (basename($_SERVER['PHP_SELF']) == 'laporan.php'): ?>
        <link rel="stylesheet" href="report_style.css">
    <?php endif; ?>
</head>
<body class="<?php echo (basename($_SERVER['PHP_SELF']) == 'laporan.php') ? 'report-view' : ''; ?>">
    <div id="wrapper">
        <!-- Sidebar -->
        <div id="sidebar-wrapper" class="no-print">
            <div class="sidebar-heading">Admin BK</div>
            <div class="list-group list-group-flush">
                <?php
                $dashboard_class = 'list-group-item list-group-item-action';
                if (basename($_SERVER['PHP_SELF']) == 'index.php') {
                    $dashboard_class .= ' active';
                }
                ?>
                <a href="index.php" class="<?php echo $dashboard_class; ?>">
                    <i class="fas fa-tachometer-alt mr-2"></i> Dasbor
                    <?php if ($new_schedules_count > 0): ?>
                        <span class="notification-dot"></span>
                    <?php endif; ?>
                </a>

                <?php
                $registrations_class = 'list-group-item list-group-item-action';
                if (basename($_SERVER['PHP_SELF']) == 'view_registrations.php') {
                    $registrations_class .= ' active';
                }
                ?>
                <a href="view_registrations.php" class="<?php echo $registrations_class; ?>">
                    <i class="fas fa-user-plus mr-2"></i> Pendaftaran Konseling
                    <?php if ($new_registrations_count > 0): ?>
                        <span class="notification-dot"></span>
                    <?php endif; ?>
                </a>

                <?php
                $laporan_class = 'list-group-item list-group-item-action';
                if (basename($_SERVER['PHP_SELF']) == 'laporan.php') {
                    $laporan_class .= ' active';
                }
                ?>
                <a href="laporan.php" class="<?php echo $laporan_class; ?>">
                    <i class="fas fa-file-alt mr-2"></i> Form Laporan
                </a>

                <?php
                $rpl_class = 'list-group-item list-group-item-action';
                if (basename($_SERVER['PHP_SELF']) == 'rpl.php') {
                    $rpl_class .= ' active';
                }
                ?>
                <a href="rpl.php" class="<?php echo $rpl_class; ?>">
                    <i class="fas fa-file-signature mr-2"></i> RPL Konseling
                </a>



                <?php
                $manage_teachers_class = 'list-group-item list-group-item-action';
                if (basename($_SERVER['PHP_SELF']) == 'manage_teachers.php') {
                    $manage_teachers_class .= ' active';
                }
                ?>
                <a href="manage_teachers.php" class="<?php echo $manage_teachers_class; ?>">
                    <i class="fas fa-users-cog mr-2"></i> Kelola Guru
                </a>

                <?php
                $export_class = 'list-group-item list-group-item-action';
                if (basename($_SERVER['PHP_SELF']) == 'export_data.php') {
                    $export_class .= ' active';
                }
                ?>
                <a href="export_data.php" class="<?php echo $export_class; ?>">
                    <i class="fas fa-file-excel mr-2"></i> Ekspor Data
                </a>
                <a href="logout.php" class="list-group-item list-group-item-action">
                    <i class="fas fa-sign-out-alt mr-2"></i> Keluar
                </a>
            </div>
        </div>
        <!-- /#sidebar-wrapper -->

        <!-- Page Content -->
        <div id="page-content-wrapper">
            <nav class="navbar navbar-expand-lg navbar-light bg-light border-bottom no-print">
                <button class="btn btn-primary" id="menu-toggle"><i class="fas fa-bars"></i></button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav ml-auto mt-2 mt-lg-0">
                        <li class="nav-item active">
                            <a class="nav-link" href="#">Selamat Datang, Admin!</a>
                        </li>
                    </ul>
                </div>
            </nav>
            <div class="container-fluid">