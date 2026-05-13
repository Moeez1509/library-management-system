<?php
$pageTitle = 'Fine Management';
require_once __DIR__ . '/../includes/header.php';
require_admin();
require_once __DIR__ . '/nav.php';

if (isset($_GET['paid'])) {
    $stmt = $pdo->prepare("UPDATE tbl_issuedbook SET FinePaid = 1 WHERE id = ?");
    $stmt->execute([(int) $_GET['paid']]);
    flash('success', 'Fine marked as paid.');
    redirect('/admin/fines.php');
}

$fines = $pdo->query("SELECT ib.*, b.BookName, s.FullName, s.StudentId AS StudentCode
                     FROM tbl_issuedbook ib
                     JOIN tbl_books b ON b.id = ib.BookId
                     JOIN tbl_students s ON s.id = ib.StudentId
                     WHERE ib.fine > 0
                     ORDER BY ib.FinePaid, ib.ReturnDate DESC")->fetchAll();
?>
<h1 class="h3 mb-4">Fine Management</h1>
<div class="table-card">
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>Student</th><th>Book</th><th>Returned</th><th>Fine</th><th>Status</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($fines as $fine): ?>
                <tr>
                    <td><strong><?= e($fine['FullName']) ?></strong><br><span class="text-muted small"><?= e($fine['StudentCode']) ?></span></td>
                    <td><?= e($fine['BookName']) ?></td>
                    <td><?= format_date($fine['ReturnDate']) ?></td>
                    <td>Rs. <?= e((string) $fine['fine']) ?></td>
                    <td><?= (int) $fine['FinePaid'] ? 'Paid' : 'Unpaid' ?></td>
                    <td class="text-end">
                        <?php if (!(int) $fine['FinePaid']): ?>
                            <a class="btn btn-sm btn-outline-success" href="?paid=<?= (int) $fine['id'] ?>">Mark Paid</a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$fines): ?>
                <tr><td colspan="6" class="text-center text-muted py-4">No fines recorded.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
