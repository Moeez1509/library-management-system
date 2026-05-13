<?php
$pageTitle = 'Catalog';
require_once __DIR__ . '/includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['request_book_id'])) {
    if (!is_student()) {
        flash('info', 'Please login as a student to request a book.');
        redirect('/student/login.php');
    }

    $bookId = (int) $_POST['request_book_id'];
    $bookStmt = $pdo->prepare("SELECT id, BookName, Quantity FROM tbl_books WHERE id = ? AND Status = 1");
    $bookStmt->execute([$bookId]);
    $book = $bookStmt->fetch();

    if (!$book) {
        flash('error', 'Book not found.');
    } else {
        $existingStmt = $pdo->prepare("SELECT COUNT(*) FROM tbl_book_requests WHERE BookId = ? AND StudentId = ? AND Status IN ('Pending', 'Approved')");
        $existingStmt->execute([$bookId, $_SESSION['student_id']]);
        if ((int) $existingStmt->fetchColumn() > 0) {
            flash('info', 'You already have an active request for this book.');
        } else {
            $stmt = $pdo->prepare("INSERT INTO tbl_book_requests (BookId, StudentId) VALUES (?, ?)");
            $stmt->execute([$bookId, $_SESSION['student_id']]);
            flash('success', 'Book request sent to the librarian.');
        }
    }

    redirect('/index.php');
}

$search = trim($_GET['q'] ?? '');
$params = [];
$sql = "SELECT b.*, c.CategoryName, a.AuthorName
        FROM tbl_books b
        JOIN tbl_categories c ON c.id = b.CatId
        JOIN tbl_authors a ON a.id = b.AuthorId
        WHERE b.Status = 1";

if ($search !== '') {
    $sql .= " AND (b.BookName LIKE :q OR b.ISBNNumber LIKE :q OR c.CategoryName LIKE :q OR a.AuthorName LIKE :q)";
    $params['q'] = '%' . $search . '%';
}

$sql .= " ORDER BY b.BookName";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$books = $stmt->fetchAll();
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="h3 mb-1">Digital Catalog</h1>
        <p class="text-muted mb-0">Search books by title, author, category, or ISBN.</p>
    </div>
    <a class="btn btn-primary" href="<?= BASE_URL ?>/student/register.php">Register as Student</a>
</div>

<form class="row g-2 mb-4" method="get">
    <div class="col-md-10">
        <input class="form-control" name="q" value="<?= e($search) ?>" placeholder="Search the catalog">
    </div>
    <div class="col-md-2 d-grid">
        <button class="btn btn-primary">Search</button>
    </div>
</form>

<div class="row g-4">
    <?php foreach ($books as $book): ?>
        <div class="col-md-6 col-xl-4">
            <div class="book-card h-100">
                <img class="book-cover" src="<?= e(book_image_url($book['BookImage'] ?? null)) ?>" alt="<?= e($book['BookName']) ?>">
                <div class="book-card-body">
                    <span class="badge badge-soft mb-2"><?= e($book['CategoryName']) ?></span>
                    <h2 class="h5 mb-1"><?= e($book['BookName']) ?></h2>
                    <p class="text-muted mb-2"><?= e($book['AuthorName']) ?></p>
                    <div class="small text-muted mb-3">
                        ISBN: <?= e($book['ISBNNumber']) ?><br>
                        Rack: <?= e($book['RackNumber']) ?: '-' ?>
                    </div>
                    <div class="d-flex align-items-center justify-content-between gap-2">
                        <span class="fw-semibold <?= (int) $book['Quantity'] > 0 ? 'text-success' : 'text-danger' ?>">
                            <?= (int) $book['Quantity'] ?> available
                        </span>
                        <form method="post">
                            <input type="hidden" name="request_book_id" value="<?= (int) $book['id'] ?>">
                            <button class="btn btn-sm btn-primary">
                                Request Book
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
    <?php if (!$books): ?>
        <div class="col-12">
            <div class="table-card text-center text-muted py-4">No books found.</div>
        </div>
    <?php endif; ?>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
