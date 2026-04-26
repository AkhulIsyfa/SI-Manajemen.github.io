<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Analitik</title>

    <!-- Bootstrap 5.1.3 -->
    <link href="<?= base_url('assets/bootstrap/css/bootstrap.min.css'); ?>" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="<?= base_url('assets/css/style.css'); ?>" rel="stylesheet">
</head>

<body>
    <div class="wrapper d-flex">

        <!-- ===== Sidebar ===== -->
        <nav class="sidebar d-flex flex-column p-3">
            <h4 class="text-light mb-4 text-center">My Dashboard</h4>
            <ul class="nav nav-pills flex-column mb-auto">

                <li class="nav-item">
                    <a href="#" class="nav-link active text-white">
                        <i class="fa-solid fa-gauge me-2"></i> Dashboard
                    </a>
                </li>
                <li>
                    <a href="#" class="nav-link text-white">
                        <i class="fa-solid fa-chart-line me-2"></i> Analytics
                    </a>
                </li>
                <li>
                    <a href="#" class="nav-link text-white">
                        <i class="fa-solid fa-box-archive me-2"></i> Inventory
                    </a>
                </li>
                <li>
                    <a href="#" class="nav-link text-white">
                        <i class="fa-solid fa-users me-2"></i> Users
                    </a>
                </li>
                <li>
                    <a href="#" class="nav-link text-white">
                        <i class="fa-solid fa-gear me-2"></i> Settings
                    </a>
                </li>
                <li>
                    <a href="#" class="nav-link text-white">
                        <i class="fa-solid fa-bell me-2"></i> Notifications
                    </a>
                </li>
                <li>
                    <a href="#" class="nav-link text-danger">
                        <i class="fa-solid fa-right-from-bracket me-2"></i> Logout
                    </a>
                </li>

            </ul>
        </nav>

        <!-- ===== Main Content ===== -->
        <div class="main-content flex-grow-1 p-4">
            <div class="content-container rounded-4 shadow-sm">
                <!-- Bagian utama konten (biarkan kosong dulu) -->
            </div>
        </div>
    </div>

    <script src="<?= base_url('assets/bootstrap/js/bootstrap.bundle.min.js'); ?>"></script>
</body>

</html>