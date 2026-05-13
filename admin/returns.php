<?php
$pageTitle = 'Return Book';
require_once __DIR__ . '/../includes/header.php';
require_admin();
require_once __DIR__ . '/nav.php';

if (isset($_GET['return'])) {
    $id = (int) $_GET['return'];
    $stmt = $pdo->prepare("SELECT * FROM tbl_issuedbook WHERE id = ? AND ReturnStatus = 0");
    $stmt->execute([$id]);
    $loan = $stmt->fetch();

    if ($loan) {
        $fine = calculate_fine($loan['DueDate']);
        $pdo->beginTransaction();
        $stmt = $pdo->prepare("UPDATE tbl_issuedbook SET ReturnDate = CURDATE(), ReturnStatus = 1, fine = ? WHERE id = ?");
        $stmt->execute([$fine, $id]);
        $stmt = $pdo->prepare("UPDATE tbl_books SET Quantity = Quantity + 1 WHERE id = ?");
        $stmt->execute([(int) $loan['BookId']]);
        $pdo->commit();
        flash('success', 'Book returned. Fine: Rs. ' . $fine);
    }
    redirect('/admin/returns.php');
}

$loans = $pdo->query("SELECT ib.*, b.BookName, b.ISBNNumber, s.FullName, s.StudentId AS StudentCode
                     FROM tbl_issuedbook ib
                     JOIN tbl_books b ON b.id = ib.BookId
                     JOIN tbl_students s ON s.id = ib.StudentId
                     WHERE ib.ReturnStatus = 0
                     ORDER BY ib.DueDate")->fetchAll();
?>
<h1 class="h3 mb-4">Return Book</h1>
<div class="table-card">
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>Book</th><th>Student</th><th>Issued</th><th>Due</th><th>Current Fine</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($loans as $loan): ?>
                <tr>
                    <td><strong><?= e($loan['BookName']) ?></strong><br><span class="text-muted small"><?= e($loan['ISBNNumber']) ?></span></td>
                    <td><strong><?= e($loan['FullName']) ?></strong><br><span class="text-muted small"><?= e($loan['StudentCode']) ?></span></td>
                    <td><?= format_date($loan['IssuesDate']) ?></td>
                    <td><?= format_date($loan['DueDate']) ?></td>
                    <td>Rs. <?= calculate_fine($loan['DueDate']) ?></td>
                    <td class="text-end"><a class="btn btn-sm btn-primary" data-confirm="Mark this book as returned?" href="?return=<?= (int) $loan['id'] ?>">Return</a></td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$loans): ?>
                <tr><td colspan="6" class="text-center text-muted py-4">No active issued books.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>

