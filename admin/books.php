<?php
$pageTitle = 'Books';
require_once __DIR__ . '/../includes/header.php';
require_admin();
require_once __DIR__ . '/nav.php';

$edit = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM tbl_books WHERE id = ?");
    $stmt->execute([(int) $_GET['edit']]);
    $edit = $stmt->fetch();
}

if (isset($_GET['delete'])) {
    try {
        $stmt = $pdo->prepare("DELETE FROM tbl_books WHERE id = ?");
        $stmt->execute([(int) $_GET['delete']]);
        flash('success', 'Book deleted.');
    } catch (PDOException $e) {
        flash('error', 'Book has circulation records and cannot be deleted.');
    }
    redirect('/admin/books.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $currentImage = $edit['BookImage'] ?? null;
    try {
        $bookImage = upload_book_image($_FILES['book_image'] ?? [], $currentImage);
    } catch (RuntimeException $e) {
        flash('error', $e->getMessage());
        redirect('/admin/books.php' . (!empty($_POST['id']) ? '?edit=' . (int) $_POST['id'] : ''));
    }

    $data = [
        trim($_POST['book_name'] ?? ''),
        (int) ($_POST['category_id'] ?? 0),
        (int) ($_POST['author_id'] ?? 0),
        trim($_POST['isbn'] ?? ''),
        (float) ($_POST['price'] ?? 0),
        max(0, (int) ($_POST['quantity'] ?? 0)),
        trim($_POST['rack'] ?? ''),
        $bookImage,
        isset($_POST['status']) ? 1 : 0,
    ];

    if ($data[0] === '' || $data[1] === 0 || $data[2] === 0 || $data[3] === '') {
        flash('error', 'Book name, category, author, and ISBN are required.');
    } elseif (!empty($_POST['id'])) {
        $stmt = $pdo->prepare("UPDATE tbl_books SET BookName=?, CatId=?, AuthorId=?, ISBNNumber=?, BookPrice=?, Quantity=?, RackNumber=?, BookImage=?, Status=? WHERE id=?");
        $stmt->execute([...$data, (int) $_POST['id']]);
        flash('success', 'Book updated.');
        redirect('/admin/books.php');
    } else {
        $stmt = $pdo->prepare("INSERT INTO tbl_books (BookName, CatId, AuthorId, ISBNNumber, BookPrice, Quantity, RackNumber, BookImage, Status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute($data);
        flash('success', 'Book added.');
        redirect('/admin/books.php');
    }
}

$categories = $pdo->query("SELECT id, CategoryName FROM tbl_categories WHERE Status = 1 ORDER BY CategoryName")->fetchAll();
$authors = $pdo->query("SELECT id, AuthorName FROM tbl_authors ORDER BY AuthorName")->fetchAll();
$books = $pdo->query("SELECT b.*, c.CategoryName, a.AuthorName
                     FROM tbl_books b
                     JOIN tbl_categories c ON c.id = b.CatId
                     JOIN tbl_authors a ON a.id = b.AuthorId
                     ORDER BY b.BookName")->fetchAll();
?>
<div class="form-card mb-4">
    <h1 class="h5 mb-3"><?= $edit ? 'Edit' : 'Add' ?> Book</h1>
    <form method="post" enctype="multipart/form-data" class="row g-3">
        <input type="hidden" name="id" value="<?= e($edit['id'] ?? '') ?>">
        <div class="col-md-4">
            <label class="form-label">Book Name</label>
            <input class="form-control" name="book_name" value="<?= e($edit['BookName'] ?? '') ?>" required>
        </div>
        <div class="col-md-2">
            <label class="form-label">Category</label>
            <select class="form-select" name="category_id" required>
                <option value="">Select</option>
                <?php foreach ($categories as $category): ?>
                    <option value="<?= (int) $category['id'] ?>" <?= isset($edit['CatId']) && (int) $edit['CatId'] === (int) $category['id'] ? 'selected' : '' ?>><?= e($category['CategoryName']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label">Author</label>
            <select class="form-select" name="author_id" required>
                <option value="">Select</option>
                <?php foreach ($authors as $author): ?>
                    <option value="<?= (int) $author['id'] ?>" <?= isset($edit['AuthorId']) && (int) $edit['AuthorId'] === (int) $author['id'] ? 'selected' : '' ?>><?= e($author['AuthorName']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label">ISBN</label>
            <input class="form-control" name="isbn" value="<?= e($edit['ISBNNumber'] ?? '') ?>" required>
        </div>
        <div class="col-md-2">
            <label class="form-label">Price</label>
            <input class="form-control" type="number" step="0.01" name="price" value="<?= e($edit['BookPrice'] ?? '0') ?>">
        </div>
        <div class="col-md-2">
            <label class="form-label">Quantity</label>
            <input class="form-control" type="number" min="0" name="quantity" value="<?= e($edit['Quantity'] ?? '1') ?>">
        </div>
        <div class="col-md-2">
            <label class="form-label">Rack Number</label>
            <input class="form-control" name="rack" value="<?= e($edit['RackNumber'] ?? '') ?>">
        </div>
        <div class="col-md-3">
            <label class="form-label">Book Image</label>
            <input class="form-control" type="file" name="book_image" accept="image/jpeg,image/png,image/webp">
            <?php if (!empty($edit['BookImage'])): ?>
                <div class="small text-muted mt-1">Current image will stay if no new file is selected.</div>
            <?php endif; ?>
        </div>
        <div class="col-md-2 d-flex align-items-end">
            <div class="form-check mb-2">
                <input class="form-check-input" type="checkbox" name="status" id="bookStatus" <?= !$edit || (int) $edit['Status'] ? 'checked' : '' ?>>
                <label class="form-check-label" for="bookStatus">Active</label>
            </div>
        </div>
        <div class="col-md-3 d-flex align-items-end">
            <button class="btn btn-primary"><?= $edit ? 'Update Book' : 'Add Book' ?></button>
        </div>
    </form>
</div>
<div class="table-card">
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>Cover</th><th>Book</th><th>Category</th><th>Author</th><th>ISBN</th><th>Qty</th><th>Rack</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($books as $book): ?>
                <tr>
                    <td><img class="book-thumb" src="<?= e(book_image_url($book['BookImage'] ?? null)) ?>" alt="<?= e($book['BookName']) ?>"></td>
                    <td class="fw-semibold"><?= e($book['BookName']) ?></td>
                    <td><?= e($book['CategoryName']) ?></td>
                    <td><?= e($book['AuthorName']) ?></td>
                    <td><?= e($book['ISBNNumber']) ?></td>
                    <td><?= (int) $book['Quantity'] ?></td>
                    <td><?= e($book['RackNumber']) ?></td>
                    <td class="text-end">
                        <a class="btn btn-sm btn-outline-secondary" href="?edit=<?= (int) $book['id'] ?>">Edit</a>
                        <a class="btn btn-sm btn-outline-danger" data-confirm="Delete this book?" href="?delete=<?= (int) $book['id'] ?>">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
