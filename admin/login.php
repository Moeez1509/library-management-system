<?php
$pageTitle = 'Admin Login';
require_once __DIR__ . '/../includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $stmt = $pdo->prepare("SELECT * FROM tbl_admin WHERE UserName = ? OR AdminEmail = ?");
    $stmt->execute([$username, $username]);
    $admin = $stmt->fetch();

    if ($admin && password_verify($password, $admin['Password'])) {
        $_SESSION['admin_id'] = (int) $admin['id'];
        $_SESSION['admin_name'] = $admin['UserName'];
        redirect('/admin/dashboard.php');
    }

    flash('error', 'Invalid admin credentials.');
}
?>
<div class="auth-wrap">
    <div class="form-card">
        <h1 class="h4 mb-3">Admin Login</h1>
        <form method="post">
            <div class="mb-3">
                <label class="form-label">Username or Email</label>
                <input class="form-control" name="username" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input class="form-control" type="password" name="password" required>
            </div>
            <button class="btn btn-primary w-100">Login</button>
        </form>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>

