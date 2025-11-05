<?php
require __DIR__ . '/includes/db.php';
require __DIR__ . '/includes/functions.php';
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $student_id = trim($_POST['student_id'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $email === '' || $student_id === '' || $password === '') {
        $errors[] = 'All fields are required';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Invalid email format';
    }
    if (strlen($password) < 6) {
        $errors[] = 'Password must be at least 6 characters';
    }

    if (!$errors) {
        // Check duplicates
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ? OR student_id = ? LIMIT 1');
        $stmt->execute([$email, $student_id]);
        if ($stmt->fetch()) {
            $errors[] = 'Email or Student ID already registered';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare('INSERT INTO users (username, email, student_id, password_hash, role, created_at) VALUES (?,?,?,?,"student",NOW())');
            $stmt->execute([$username, $email, $student_id, $hash]);
            set_flash('success', 'Registration successful. Please login.');
            header('Location: ' . base_url('/login.php'));
            exit;
        }
    }
}
include __DIR__ . '/includes/header.php';
?>
<h2 class="mb-4">Student Registration</h2>
<?php if ($errors): ?>
<div class="alert alert-danger"><?php echo e(implode('<br>', $errors)); ?></div>
<?php endif; ?>
<?php if ($m = flash('success')): ?>
<div class="alert alert-success"><?php echo e($m); ?></div>
<?php endif; ?>
<form method="post" class="row g-3 needs-validation" novalidate>
  <div class="col-md-6">
    <label class="form-label">Username</label>
    <input name="username" class="form-control" required value="<?php echo e($_POST['username'] ?? ''); ?>">
    <div class="invalid-feedback">Username is required.</div>
  </div>
  <div class="col-md-6">
    <label class="form-label">Student ID</label>
    <input name="student_id" class="form-control" required value="<?php echo e($_POST['student_id'] ?? ''); ?>">
    <div class="invalid-feedback">Student ID is required.</div>
  </div>
  <div class="col-md-6">
    <label class="form-label">Email</label>
    <input type="email" name="email" class="form-control" required value="<?php echo e($_POST['email'] ?? ''); ?>">
    <div class="invalid-feedback">Valid email is required.</div>
  </div>
  <div class="col-md-6">
    <label class="form-label">Password</label>
    <input type="password" name="password" class="form-control" required minlength="6">
    <div class="invalid-feedback">Password must be at least 6 characters.</div>
  </div>
  <div class="col-12">
    <button class="btn btn-primary" type="submit">Register</button>
    <a class="btn btn-outline-secondary" href="<?php echo e(base_url('/login.php')); ?>">Already have an account?</a>
  </div>
</form>
<?php include __DIR__ . '/includes/footer.php'; ?>
