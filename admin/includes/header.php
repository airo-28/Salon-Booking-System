
<?php
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$currentPage = basename($_SERVER['PHP_SELF']);
$userName = $_SESSION['full_name'] ?? 'Admin';
$isAdmin = strpos($_SERVER['PHP_SELF'], '/admin/') !== false;
$rootPath = $isAdmin ? '../' : '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?> - Gwen's Salon</title>
    <link href="<?= $rootPath ?>css/styles.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<header class="fixed-top">
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
        <div class="container">
            <!-- Brand/Logo -->
            <a class="navbar-brand" href="index.php">
                <span class="brand-text">Gwen's Salon</span>
            </a>

            <!-- Admin Controls -->
            <div class="collapse navbar-collapse" id="adminNav">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <li class="nav-item dropdown">
                        <a class="nav-link" href="#" id="adminMenu" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user-shield me-2"></i>Welcome, <?= $adminName?>!
                            <i class="fas fa-ellipsis-v ms-2"></i>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="#"><i class="fas fa-user-cog me-2"></i>Profile</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="#"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                        </ul>
                    </li>
                </ul>
            </div>

            <!-- Mobile Toggle -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNav">
                <span class="navbar-toggler-icon"></span>
            </button>
        </div>
    </nav>
</header>

<style>
.nav-link[data-bs-toggle="dropdown"] {
    display: flex;
    align-items: center;
    max-width: 300px;
}

.navbar .fa-ellipsis-v {
    font-size: 0.8rem;
    margin-left: 0.5rem;
}

@media (max-width: 768px) {
    .nav-link[data-bs-toggle="dropdown"] span:not(.fa) {
        max-width: 150px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        display: inline-block;
    }
}
</style>