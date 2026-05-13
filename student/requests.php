<?php
$pageTitle = 'My Requests';
require_once __DIR__ . '/../includes/header.php';
require_student();

$stmt = $pdo->prepare("SELECT br.*, b.BookName, b.ISBNNumber, a.AuthorName
                       FROM tbl_book_requests br
                       JOIN tbl_books b ON b.id = br.BookId
                       JOIN tbl_authors a ON a.id = b.AuthorId
                       WHERE br.StudentId = ?
                       ORDER BY br.RequestDate DESC");
$stmt->execute([$_SESSION['student_id']]);
$requests = $stmt->fetchAll();
?>
<h1 class="h3 mb-4">My Book Requests</h1>
<div class="table-card">
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>Cover</th><th>Book</th><th>Requested</th><th>Status</th><th>Note</th></tr></thead>
            <tbody>
            <?php foreach ($requests as $request): ?>
                <tr>
                    <td><img class="book-thumb" src="<?= e(book_image_url(null)) ?>" alt="<?= e($request['BookName']) ?>"></td>
                    <td><strong><?= e($request['BookName']) ?></strong><br><span class="text-muted small"><?= e($request['AuthorName']) ?> | <?= e($request['ISBNNumber']) ?></span></td>
                    <td><?= format_date($request['RequestDate']) ?></td>
                    <td><span class="badge text-bg-secondary"><?= e($request['Status']) ?></span></td>
                    <td><?= e($request['AdminNote']) ?: '-' ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$requests): ?>
                <tr><td colspan="5" class="text-center text-muted py-4">No book requests yet.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
