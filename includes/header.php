<?php require_once __DIR__ . '/functions.php'; ?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle ?? APP_NAME) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= BASE_URL ?>/assets/css/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand fw-semibold" href="<?= BASE_URL ?>/index.php">LMS</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/index.php">Catalog</a></li>
                <?php if (is_student()): ?>
                    <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/student/dashboard.php">My Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/student/requests.php">Requests</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/student/history.php">History</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/student/profile.php">Profile</a></li>
                <?php endif; ?>
                <?php if (is_admin()): ?>
                    <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/admin/dashboard.php">Admin</a></li>
                <?php endif; ?>
            </ul>
            <div class="d-flex gap-2">
                <?php if (is_admin()): ?>
                    <a class="btn btn-outline-light btn-sm" href="<?= BASE_URL ?>/admin/logout.php">Admin Logout</a>
                <?php elseif (is_student()): ?>
                    <a class="btn btn-outline-light btn-sm" href="<?= BASE_URL ?>/student/logout.php">Logout</a>
                <?php else: ?>
                    <a class="btn btn-outline-light btn-sm" href="<?= BASE_URL ?>/student/login.php">Student Login</a>
                    <a class="btn btn-light btn-sm" href="<?= BASE_URL ?>/admin/login.php">Admin</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>
<main class="container py-4">
<?php render_flash(); ?>
