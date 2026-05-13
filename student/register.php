<?php
$pageTitle = 'Student Registration';
require_once __DIR__ . '/../includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $studentCode = trim($_POST['student_id'] ?? '');
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $mobile = trim($_POST['mobile'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($studentCode === '' || $name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
        flash('error', 'Please provide valid details. Password must be at least 6 characters.');
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO tbl_students (StudentId, FullName, EmailId, MobileNumber, Password) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$studentCode, $name, $email, $mobile, password_hash($password, PASSWORD_DEFAULT)]);
            flash('success', 'Registration submitted. A librarian must activate your account before login.');
            redirect('/student/login.php');
        } catch (PDOException $e) {
            flash('error', 'Student ID or email already exists.');
        }
    }
}
?>
<div class="auth-wrap">
    <div class="form-card">
        <h1 class="h4 mb-3">Create Student Account</h1>
        <form method="post">
            <div class="mb-3">
                <label class="form-label">Student ID</label>
                <input class="form-control" name="student_id" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Full Name</label>
                <input class="form-control" name="name" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input class="form-control" type="email" name="email" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Mobile Number</label>
                <input class="form-control" name="mobile">
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input class="form-control" type="password" name="password" minlength="6" required>
            </div>
            <button class="btn btn-primary w-100">Register</button>
        </form>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>

