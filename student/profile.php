<?php
$pageTitle = 'Profile';
require_once __DIR__ . '/../includes/header.php';
require_student();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $mobile = trim($_POST['mobile'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($name === '') {
        flash('error', 'Name is required.');
    } else {
        if ($password !== '') {
            $stmt = $pdo->prepare("UPDATE tbl_students SET FullName = ?, MobileNumber = ?, Password = ? WHERE id = ?");
            $stmt->execute([$name, $mobile, password_hash($password, PASSWORD_DEFAULT), $_SESSION['student_id']]);
        } else {
            $stmt = $pdo->prepare("UPDATE tbl_students SET FullName = ?, MobileNumber = ? WHERE id = ?");
            $stmt->execute([$name, $mobile, $_SESSION['student_id']]);
        }
        $_SESSION['student_name'] = $name;
        flash('success', 'Profile updated.');
        redirect('/student/profile.php');
    }
}

$stmt = $pdo->prepare("SELECT * FROM tbl_students WHERE id = ?");
$stmt->execute([$_SESSION['student_id']]);
$student = $stmt->fetch();
?>
<div class="form-card">
    <h1 class="h3 mb-4">Profile</h1>
    <form method="post" class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Student ID</label>
            <input class="form-control" value="<?= e($student['StudentId']) ?>" disabled>
        </div>
        <div class="col-md-6">
            <label class="form-label">Email</label>
            <input class="form-control" value="<?= e($student['EmailId']) ?>" disabled>
        </div>
        <div class="col-md-6">
            <label class="form-label">Full Name</label>
            <input class="form-control" name="name" value="<?= e($student['FullName']) ?>" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Mobile Number</label>
            <input class="form-control" name="mobile" value="<?= e($student['MobileNumber']) ?>">
        </div>
        <div class="col-md-6">
            <label class="form-label">New Password</label>
            <input class="form-control" type="password" name="password" minlength="6" placeholder="Leave blank to keep current">
        </div>
        <div class="col-12">
            <button class="btn btn-primary">Update Profile</button>
        </div>
    </form>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
