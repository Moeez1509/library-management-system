<?php
$pageTitle = 'Students';
require_once __DIR__ . '/../includes/header.php';
require_admin();
require_once __DIR__ . '/nav.php';

if (isset($_GET['toggle'])) {
    $stmt = $pdo->prepare("UPDATE tbl_students SET Status = IF(Status = 1, 0, 1) WHERE id = ?");
    $stmt->execute([(int) $_GET['toggle']]);
    flash('success', 'Student status updated.');
    redirect('/admin/students.php');
}

$students = $pdo->query("SELECT s.*,
                        (SELECT COUNT(*) FROM tbl_issuedbook ib WHERE ib.StudentId = s.id AND ib.ReturnStatus = 0) AS active_loans
                        FROM tbl_students s ORDER BY s.RegDate DESC")->fetchAll();
?>
<h1 class="h3 mb-4">Member Management</h1>
<div class="table-card">
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>Student</th><th>Email</th><th>Mobile</th><th>Active Loans</th><th>Status</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($students as $student): ?>
                <tr>
                    <td><strong><?= e($student['FullName']) ?></strong><br><span class="text-muted small"><?= e($student['StudentId']) ?></span></td>
                    <td><?= e($student['EmailId']) ?></td>
                    <td><?= e($student['MobileNumber']) ?></td>
                    <td><?= (int) $student['active_loans'] ?></td>
                    <td><?= (int) $student['Status'] ? 'Active' : 'Pending/Inactive' ?></td>
                    <td class="text-end">
                        <a class="btn btn-sm btn-outline-primary" href="?toggle=<?= (int) $student['id'] ?>">
                            <?= (int) $student['Status'] ? 'Deactivate' : 'Activate' ?>
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$students): ?>
                <tr><td colspan="6" class="text-center text-muted py-4">No students registered.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>

