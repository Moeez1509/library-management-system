<?php
$pageTitle = 'Authors';
require_once __DIR__ . '/../includes/header.php';
require_admin();
require_once __DIR__ . '/nav.php';

$edit = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM tbl_authors WHERE id = ?");
    $stmt->execute([(int) $_GET['edit']]);
    $edit = $stmt->fetch();
}

if (isset($_GET['delete'])) {
    try {
        $stmt = $pdo->prepare("DELETE FROM tbl_authors WHERE id = ?");
        $stmt->execute([(int) $_GET['delete']]);
        flash('success', 'Author deleted.');
    } catch (PDOException $e) {
        flash('error', 'Author is used by books and cannot be deleted.');
    }
    redirect('/admin/authors.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    if ($name === '') {
        flash('error', 'Author name is required.');
    } elseif (!empty($_POST['id'])) {
        $stmt = $pdo->prepare("UPDATE tbl_authors SET AuthorName = ? WHERE id = ?");
        $stmt->execute([$name, (int) $_POST['id']]);
        flash('success', 'Author updated.');
        redirect('/admin/authors.php');
    } else {
        $stmt = $pdo->prepare("INSERT INTO tbl_authors (AuthorName) VALUES (?)");
        $stmt->execute([$name]);
        flash('success', 'Author added.');
        redirect('/admin/authors.php');
    }
}

$authors = $pdo->query("SELECT * FROM tbl_authors ORDER BY AuthorName")->fetchAll();
?>
<div class="row g-4">
    <div class="col-lg-4">
        <div class="form-card">
            <h1 class="h5 mb-3"><?= $edit ? 'Edit' : 'Add' ?> Author</h1>
            <form method="post">
                <input type="hidden" name="id" value="<?= e($edit['id'] ?? '') ?>">
                <div class="mb-3">
                    <label class="form-label">Author Name</label>
                    <input class="form-control" name="name" value="<?= e($edit['AuthorName'] ?? '') ?>" required>
                </div>
                <button class="btn btn-primary"><?= $edit ? 'Update' : 'Add' ?></button>
            </form>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="table-card">
            <table class="table align-middle">
                <thead><tr><th>Name</th><th></th></tr></thead>
                <tbody>
                <?php foreach ($authors as $row): ?>
                    <tr>
                        <td><?= e($row['AuthorName']) ?></td>
                        <td class="text-end">
                            <a class="btn btn-sm btn-outline-secondary" href="?edit=<?= (int) $row['id'] ?>">Edit</a>
                            <a class="btn btn-sm btn-outline-danger" data-confirm="Delete this author?" href="?delete=<?= (int) $row['id'] ?>">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
