<?php
$pageTitle = 'Student Dashboard';
require_once __DIR__ . '/../includes/header.php';
require_student();

$stmt = $pdo->prepare("SELECT ib.*, b.BookName, b.ISBNNumber
                       FROM tbl_issuedbook ib
                       JOIN tbl_books b ON b.id = ib.BookId
                       WHERE ib.StudentId = ? AND ib.ReturnStatus = 0
                       ORDER BY ib.DueDate");
$stmt->execute([$_SESSION['student_id']]);
$issued = $stmt->fetchAll();
?>
<h1 class="h3 mb-4">Welcome, <?= e($_SESSION['student_name'] ?? 'Student') ?></h1>
<div class="table-card">
    <h2 class="h5 mb-3">Currently Issued Books</h2>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>Book</th><th>ISBN</th><th>Issued</th><th>Due</th><th>Estimated Fine</th></tr></thead>
            <tbody>
            <?php foreach ($issued as $row): ?>
                <tr>
                    <td class="fw-semibold"><?= e($row['BookName']) ?></td>
                    <td><?= e($row['ISBNNumber']) ?></td>
                    <td><?= format_date($row['IssuesDate']) ?></td>
                    <td><?= format_date($row['DueDate']) ?></td>
                    <td>Rs. <?= calculate_fine($row['DueDate']) ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$issued): ?>
                <tr><td colspan="5" class="text-center text-muted py-4">No active loans.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>

