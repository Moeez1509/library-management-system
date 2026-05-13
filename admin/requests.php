<?php
$pageTitle = 'Book Requests';
require_once __DIR__ . '/../includes/header.php';
require_admin();
require_once __DIR__ . '/nav.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $requestId = (int) ($_POST['request_id'] ?? 0);
    $action = $_POST['action'] ?? 'update';
    $status = $_POST['status'] ?? '';
    $note = trim($_POST['note'] ?? '');
    $allowed = ['Approved', 'Rejected', 'Pending'];

    if ($requestId > 0 && $action === 'issue') {
        $stmt = $pdo->prepare("SELECT br.*, b.BookName, b.Quantity, s.Status AS StudentStatus
                               FROM tbl_book_requests br
                               JOIN tbl_books b ON b.id = br.BookId
                               JOIN tbl_students s ON s.id = br.StudentId
                               WHERE br.id = ?");
        $stmt->execute([$requestId]);
        $request = $stmt->fetch();

        if (!$request || $request['Status'] === 'Issued') {
            flash('error', 'Request is not available for issuing.');
        } elseif ((int) $request['StudentStatus'] !== 1) {
            flash('error', 'Student account is inactive.');
        } elseif ((int) $request['Quantity'] <= 0) {
            flash('error', 'No available copies for this book.');
        } else {
            $loanStmt = $pdo->prepare("SELECT COUNT(*) FROM tbl_issuedbook WHERE StudentId = ? AND ReturnStatus = 0");
            $loanStmt->execute([(int) $request['StudentId']]);
            $activeLoans = (int) $loanStmt->fetchColumn();

            $sameBookStmt = $pdo->prepare("SELECT COUNT(*) FROM tbl_issuedbook WHERE StudentId = ? AND BookId = ? AND ReturnStatus = 0");
            $sameBookStmt->execute([(int) $request['StudentId'], (int) $request['BookId']]);
            $hasSameBook = (int) $sameBookStmt->fetchColumn() > 0;

            if ($activeLoans >= MAX_BORROW_LIMIT) {
                flash('error', 'Student has reached the borrowing limit of ' . MAX_BORROW_LIMIT . ' books.');
            } elseif ($hasSameBook) {
                flash('error', 'This student already has this book issued.');
            } else {
                $pdo->beginTransaction();
                $dueDate = date('Y-m-d', strtotime('+' . LOAN_DAYS . ' days'));
                $stmt = $pdo->prepare("INSERT INTO tbl_issuedbook (BookId, StudentId, IssuesDate, DueDate) VALUES (?, ?, CURDATE(), ?)");
                $stmt->execute([(int) $request['BookId'], (int) $request['StudentId'], $dueDate]);
                $stmt = $pdo->prepare("UPDATE tbl_books SET Quantity = Quantity - 1 WHERE id = ?");
                $stmt->execute([(int) $request['BookId']]);
                $stmt = $pdo->prepare("UPDATE tbl_book_requests SET Status = 'Issued', AdminNote = ? WHERE id = ?");
                $stmt->execute(['Issued from portal request. Due date: ' . date('M d, Y', strtotime($dueDate)), $requestId]);
                $pdo->commit();
                flash('success', 'Requested book issued. It will now appear in Returns and Fines workflow.');
            }
        }
    } elseif ($requestId > 0 && in_array($status, $allowed, true)) {
        $stmt = $pdo->prepare("UPDATE tbl_book_requests SET Status = ?, AdminNote = ? WHERE id = ? AND Status != 'Issued'");
        $stmt->execute([$status, $note, $requestId]);
        flash('success', 'Request updated.');
    }

    redirect('/admin/requests.php');
}

$requests = $pdo->query("SELECT br.*, b.BookName, b.ISBNNumber, b.Quantity,
                        s.FullName, s.StudentId AS StudentCode
                        FROM tbl_book_requests br
                        JOIN tbl_books b ON b.id = br.BookId
                        JOIN tbl_students s ON s.id = br.StudentId
                        ORDER BY FIELD(br.Status, 'Pending', 'Approved', 'Rejected', 'Issued'), br.RequestDate DESC")->fetchAll();
?>
<h1 class="h3 mb-4">Book Requests</h1>
<div class="table-card">
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>Cover</th><th>Book</th><th>Student</th><th>Requested</th><th>Status</th><th>Action</th></tr></thead>
            <tbody>
            <?php foreach ($requests as $request): ?>
                <tr>
                    <td><img class="book-thumb" src="<?= e(book_image_url(null)) ?>" alt="<?= e($request['BookName']) ?>"></td>
                    <td>
                        <strong><?= e($request['BookName']) ?></strong><br>
                        <span class="text-muted small"><?= e($request['ISBNNumber']) ?> | <?= (int) $request['Quantity'] ?> available</span>
                    </td>
                    <td><strong><?= e($request['FullName']) ?></strong><br><span class="text-muted small"><?= e($request['StudentCode']) ?></span></td>
                    <td><?= format_date($request['RequestDate']) ?></td>
                    <td><span class="badge text-bg-secondary"><?= e($request['Status']) ?></span></td>
                    <td>
                        <?php if ($request['Status'] !== 'Issued'): ?>
                            <form method="post" class="d-flex flex-wrap gap-2">
                                <input type="hidden" name="request_id" value="<?= (int) $request['id'] ?>">
                                <input type="hidden" name="action" value="update">
                                <select class="form-select form-select-sm" name="status" style="width: 120px">
                                    <?php foreach (['Pending', 'Approved', 'Rejected'] as $status): ?>
                                        <option value="<?= e($status) ?>" <?= $request['Status'] === $status ? 'selected' : '' ?>><?= e($status) ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <input class="form-control form-control-sm" name="note" value="<?= e($request['AdminNote']) ?>" placeholder="Note" style="width: 160px">
                                <button class="btn btn-sm btn-primary">Save</button>
                            </form>
                            <?php if (in_array($request['Status'], ['Pending', 'Approved'], true)): ?>
                                <form method="post" class="mt-2">
                                    <input type="hidden" name="request_id" value="<?= (int) $request['id'] ?>">
                                    <input type="hidden" name="action" value="issue">
                                    <button class="btn btn-sm btn-success" <?= (int) $request['Quantity'] <= 0 ? 'disabled' : '' ?>>
                                        Issue This Request
                                    </button>
                                </form>
                            <?php endif; ?>
                        <?php else: ?>
                            <span class="text-muted small"><?= e($request['AdminNote']) ?: 'Issued through circulation' ?></span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$requests): ?>
                <tr><td colspan="6" class="text-center text-muted py-4">No requests yet.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
