<?php
$pageTitle = 'Issue Book';
require_once __DIR__ . '/../includes/header.php';
require_admin();
require_once __DIR__ . '/nav.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $studentCode = trim($_POST['student_id'] ?? '');
    $isbn = trim($_POST['isbn'] ?? '');

    $studentStmt = $pdo->prepare("SELECT * FROM tbl_students WHERE StudentId = ? AND Status = 1");
    $studentStmt->execute([$studentCode]);
    $student = $studentStmt->fetch();

    $bookStmt = $pdo->prepare("SELECT * FROM tbl_books WHERE ISBNNumber = ? AND Status = 1");
    $bookStmt->execute([$isbn]);
    $book = $bookStmt->fetch();

    if (!$student) {
        flash('error', 'Active student not found.');
    } elseif (!$book) {
        flash('error', 'Active book not found.');
    } elseif ((int) $book['Quantity'] <= 0) {
        flash('error', 'No available copies for this book.');
    } else {
        $loanStmt = $pdo->prepare("SELECT COUNT(*) FROM tbl_issuedbook WHERE StudentId = ? AND ReturnStatus = 0");
        $loanStmt->execute([(int) $student['id']]);
        if ((int) $loanStmt->fetchColumn() >= MAX_BORROW_LIMIT) {
            flash('error', 'Student has reached the borrowing limit of ' . MAX_BORROW_LIMIT . ' books.');
        } else {
            $pdo->beginTransaction();
            $dueDate = date('Y-m-d', strtotime('+' . LOAN_DAYS . ' days'));
            $stmt = $pdo->prepare("INSERT INTO tbl_issuedbook (BookId, StudentId, IssuesDate, DueDate) VALUES (?, ?, CURDATE(), ?)");
            $stmt->execute([(int) $book['id'], (int) $student['id'], $dueDate]);
            $stmt = $pdo->prepare("UPDATE tbl_books SET Quantity = Quantity - 1 WHERE id = ?");
            $stmt->execute([(int) $book['id']]);
            $stmt = $pdo->prepare("UPDATE tbl_book_requests
                                   SET Status = 'Issued', AdminNote = 'Issued by librarian'
                                   WHERE BookId = ? AND StudentId = ? AND Status IN ('Pending', 'Approved')
                                   ORDER BY RequestDate ASC
                                   LIMIT 1");
            $stmt->execute([(int) $book['id'], (int) $student['id']]);
            $pdo->commit();
            flash('success', 'Book issued. Due date: ' . format_date($dueDate));
            redirect('/admin/issue.php');
        }
    }
}
?>
<div class="form-card">
    <h1 class="h3 mb-4">Issue Book</h1>
    <form method="post" class="row g-3">
        <div class="col-md-5">
            <label class="form-label">Student ID</label>
            <input class="form-control" name="student_id" placeholder="Example: STU-001" required>
        </div>
        <div class="col-md-5">
            <label class="form-label">Book ISBN</label>
            <input class="form-control" name="isbn" placeholder="Scan or type ISBN" required>
        </div>
        <div class="col-md-2 d-flex align-items-end">
            <button class="btn btn-primary w-100">Issue</button>
        </div>
    </form>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
