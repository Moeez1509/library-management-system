<?php
$pageTitle = 'Borrowing History';
require_once __DIR__ . '/../includes/header.php';
require_student();

$stmt = $pdo->prepare("SELECT ib.*, b.BookName, b.ISBNNumber
                       FROM tbl_issuedbook ib
                       JOIN tbl_books b ON b.id = ib.BookId
                       WHERE ib.StudentId = ?
                       ORDER BY ib.IssuesDate DESC");
$stmt->execute([$_SESSION['student_id']]);
$history = $stmt->fetchAll();
?>
<h1 class="h3 mb-4">Borrowing History</h1>
<div class="table-card">
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>Book</th><th>ISBN</th><th>Issued</th><th>Due</th><th>Returned</th><th>Fine</th><th>Status</th></tr></thead>
            <tbody>
            <?php foreach ($history as $row): ?>
                <tr>
                    <td class="fw-semibold"><?= e($row['BookName']) ?></td>
                    <td><?= e($row['ISBNNumber']) ?></td>
                    <td><?= format_date($row['IssuesDate']) ?></td>
                    <td><?= format_date($row['DueDate']) ?></td>
                    <td><?= format_date($row['ReturnDate']) ?></td>
                    <td>Rs. <?= e((string) $row['fine']) ?></td>
                    <td><?= (int) $row['ReturnStatus'] ? 'Returned' : 'Issued' ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$history): ?>
                <tr><td colspan="7" class="text-center text-muted py-4">No borrowing history yet.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>

