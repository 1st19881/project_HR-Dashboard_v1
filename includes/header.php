<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle : 'HR Dashboard'; ?></title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- FontAwesome สำหรับ Icon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Google Fonts: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Custom CSS -->
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
    
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="bg-light">

<!-- Navbar / Header Area -->
<nav class="navbar navbar-expand-lg navbar-white bg-white border-bottom py-2 mb-3">
    <div class="container-fluid px-4">
        <a class="navbar-brand fw-bold text-dark" href="index.php">
            <i class="fa-solid fa-chart-pie text-primary me-2"></i>HR Dashboard
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav ms-lg-4 me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link fw-semibold <?php echo (($currentPage ?? 'overview') === 'overview') ? 'active text-primary' : 'text-dark'; ?>" href="index.php">Overview</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link fw-semibold <?php echo (($currentPage ?? '') === 'headcount') ? 'active text-primary' : 'text-dark'; ?>" href="HeadCount.php">HeadCount</a>
                </li>
                <?php if (isset($_SESSION['aut_level']) && $_SESSION['aut_level'] == 99): ?>
                <li class="nav-item">
                    <a class="nav-link fw-semibold <?php echo (($currentPage ?? '') === 'manage_auth') ? 'active text-primary' : 'text-dark'; ?>" href="manage_auth.php">Manage Auth</a>
                </li>
                <?php endif; ?>
            </ul>
            
            <!-- User Info for Mobile (Inside Toggle) -->
            <div class="d-lg-none mt-3 pt-3 border-top">
                <div class="d-flex align-items-center mb-3">
                    <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($_SESSION['user_name'] ?? 'U'); ?>&background=0D6EFD&color=fff" width="45" height="45" class="rounded-circle me-3">
                    <div>
                        <div class="fw-bold text-dark"><?php echo isset($_SESSION['user_name']) ? iconv('TIS-620', 'UTF-8', $_SESSION['user_name']) : 'User'; ?></div>
                        <div class="small text-muted"><?php echo $_SESSION['role'] ?? 'Staff'; ?></div>
                    </div>
                </div>
                <a class="btn btn-outline-danger btn-sm w-100" href="api/auth_logout.php">
                    <i class="fa-solid fa-right-from-bracket me-2"></i>Sign out
                </a>
            </div>
        </div>

        <!-- User Profile for Desktop -->
        <div class="ms-auto d-none d-lg-flex align-items-center">
            <div class="me-3 text-end">
                <div class="small fw-bold text-dark"><?php echo isset($_SESSION['user_name']) ? iconv('TIS-620', 'UTF-8', $_SESSION['user_name']) : 'User'; ?></div>
                <div class="small text-muted" style="font-size: 0.75rem;"><?php echo $_SESSION['role'] ?? 'Staff'; ?></div>
            </div>
            <div class="dropdown">
                <a href="#" class="d-block link-dark text-decoration-none dropdown-toggle" id="dropdownUser1" data-bs-toggle="dropdown" aria-expanded="false">
                    <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($_SESSION['user_name'] ?? 'U'); ?>&background=0D6EFD&color=fff" width="32" height="32" class="rounded-circle">
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2" aria-labelledby="dropdownUser1">
                    <li><a class="dropdown-item py-2 text-danger" href="api/auth_logout.php"><i class="fa-solid fa-right-from-bracket me-2"></i>Sign out</a></li>
                </ul>
            </div>
        </div>
    </div>
</nav>
