<?php
$pageTitle = 'Student Login';
require_once __DIR__ . '/../includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $stmt = $pdo->prepare("SELECT * FROM tbl_students WHERE EmailId = ?");
    $stmt->execute([$email]);
    $student = $stmt->fetch();

    if ($student && password_verify($password, $student['Password'])) {
        if ((int) $student['Status'] !== 1) {
            flash('error', 'Your account is not active yet. Please contact the librarian.');
        } else {
            $_SESSION['student_id'] = (int) $student['id'];
            $_SESSION['student_name'] = $student['FullName'];
            redirect('/student/dashboard.php');
        }
    } else {
        flash('error', 'Invalid email or password.');
    }
}
?>
<div class="auth-wrap">
    <div class="form-card">
        <h1 class="h4 mb-3">Student Login</h1>
        <form method="post">
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input class="form-control" type="email" name="email" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input class="form-control" type="password" name="password" required>
            </div>
            <button class="btn btn-primary w-100">Login</button>
            <p class="text-center mt-3 mb-0"><a href="<?= BASE_URL ?>/student/register.php">Need an account?</a></p>
        </form>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>

