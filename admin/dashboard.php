<?php
$pageTitle = 'Admin Dashboard';
require_once __DIR__ . '/../includes/header.php';
require_admin();
require_once __DIR__ . '/nav.php';

$stats = [
    'Total Books' => $pdo->query("SELECT COUNT(*) FROM tbl_books")->fetchColumn(),
    'Issued Books' => $pdo->query("SELECT COUNT(*) FROM tbl_issuedbook WHERE ReturnStatus = 0")->fetchColumn(),
    'Returned Books' => $pdo->query("SELECT COUNT(*) FROM tbl_issuedbook WHERE ReturnStatus = 1")->fetchColumn(),
    'Total Students' => $pdo->query("SELECT COUNT(*) FROM tbl_students")->fetchColumn(),
    'Pending Requests' => $pdo->query("SELECT COUNT(*) FROM tbl_book_requests WHERE Status = 'Pending'")->fetchColumn(),
];
?>
<h1 class="h3 mb-4">Control Center</h1>
<div class="row g-3">
    <?php foreach ($stats as $label => $value): ?>
        <div class="col-md-3">
            <div class="card stat-card">
                <div class="card-body">
                    <div class="text-muted small"><?= e($label) ?></div>
                    <div class="display-6 fw-semibold"><?= (int) $value ?></div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
