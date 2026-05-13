<?php
$pageTitle = 'Categories';
require_once __DIR__ . '/../includes/header.php';
require_admin();
require_once __DIR__ . '/nav.php';

$edit = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM tbl_categories WHERE id = ?");
    $stmt->execute([(int) $_GET['edit']]);
    $edit = $stmt->fetch();
}

if (isset($_GET['delete'])) {
    try {
        $stmt = $pdo->prepare("DELETE FROM tbl_categories WHERE id = ?");
        $stmt->execute([(int) $_GET['delete']]);
        flash('success', 'Category deleted.');
    } catch (PDOException $e) {
        flash('error', 'Category is used by books and cannot be deleted.');
    }
    redirect('/admin/categories.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $status = isset($_POST['status']) ? 1 : 0;
    if ($name === '') {
        flash('error', 'Category name is required.');
    } elseif (!empty($_POST['id'])) {
        $stmt = $pdo->prepare("UPDATE tbl_categories SET CategoryName = ?, Status = ? WHERE id = ?");
        $stmt->execute([$name, $status, (int) $_POST['id']]);
        flash('success', 'Category updated.');
        redirect('/admin/categories.php');
    } else {
        $stmt = $pdo->prepare("INSERT INTO tbl_categories (CategoryName, Status) VALUES (?, ?)");
        $stmt->execute([$name, $status]);
        flash('success', 'Category added.');
        redirect('/admin/categories.php');
    }
}

$categories = $pdo->query("SELECT * FROM tbl_categories ORDER BY CategoryName")->fetchAll();
?>
<div class="row g-4">
    <div class="col-lg-4">
        <div class="form-card">
            <h1 class="h5 mb-3"><?= $edit ? 'Edit' : 'Add' ?> Category</h1>
            <form method="post">
                <input type="hidden" name="id" value="<?= e($edit['id'] ?? '') ?>">
                <div class="mb-3">
                    <label class="form-label">Category Name</label>
                    <input class="form-control" name="name" value="<?= e($edit['CategoryName'] ?? '') ?>" required>
                </div>
                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" name="status" id="status" <?= !$edit || (int) $edit['Status'] ? 'checked' : '' ?>>
                    <label class="form-check-label" for="status">Active</label>
                </div>
                <button class="btn btn-primary"><?= $edit ? 'Update' : 'Add' ?></button>
            </form>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="table-card">
            <table class="table align-middle">
                <thead><tr><th>Name</th><th>Status</th><th></th></tr></thead>
                <tbody>
                <?php foreach ($categories as $row): ?>
                    <tr>
                        <td><?= e($row['CategoryName']) ?></td>
                        <td><?= (int) $row['Status'] ? 'Active' : 'Inactive' ?></td>
                        <td class="text-end">
                            <a class="btn btn-sm btn-outline-secondary" href="?edit=<?= (int) $row['id'] ?>">Edit</a>
                            <a class="btn btn-sm btn-outline-danger" data-confirm="Delete this category?" href="?delete=<?= (int) $row['id'] ?>">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>

