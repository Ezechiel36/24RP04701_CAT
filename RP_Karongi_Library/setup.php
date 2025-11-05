<?php
require __DIR__ . '/includes/db.php';
require __DIR__ . '/includes/functions.php';

// If an admin already exists, block access
$exists = $pdo->query("SELECT 1 FROM users WHERE role='admin' LIMIT 1")->fetchColumn();
if ($exists) {
    header('Location: ' . base_url('/index.php'));
    exit;
}

$errors = [];
$success = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $email === '' || $password === '') {
        $errors[] = 'All fields are required';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Invalid email';
    }
    if (strlen($password) < 6) {
        $errors[] = 'Password must be at least 6 characters';
    }

    if (!$errors) {
        // Ensure email unique
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email=? LIMIT 1');
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $errors[] = 'Email already in use';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare('INSERT INTO users (username,email,student_id,password_hash,role,created_at) VALUES (?,?,?,?,\'admin\',NOW())');
            $stmt->execute([$username, $email, 'ADMIN-SETUP', $hash]);
            $success = 'Admin user created. You can now login.';
        }
    }
}
include __DIR__ . '/includes/header.php';
?>
<h2 class="mb-3">Initial Setup: Create Admin</h2>
<p class="text-muted">This page is available only until the first admin is created.</p>
<?php if ($errors): ?><div class="alert alert-danger"><?php echo e(implode('<br>', $errors)); ?></div><?php endif; ?>
<?php if ($success): ?><div class="alert alert-success"><?php echo e($success); ?> <a href="<?php echo e(base_url('/login.php')); ?>" class="alert-link">Login</a>.</div><?php endif; ?>
<form method="post" class="row g-3 needs-validation" novalidate>
  <div class="col-md-4">
    <label class="form-label">Username</label>
    <input name="username" class="form-control" required value="<?php echo e($_POST['username'] ?? ''); ?>">
    <div class="invalid-feedback">Username is required.</div>
  </div>
  <div class="col-md-4">
    <label class="form-label">Email</label>
    <input type="email" name="email" class="form-control" required value="<?php echo e($_POST['email'] ?? ''); ?>">
    <div class="invalid-feedback">Valid email required.</div>
  </div>
  <div class="col-md-4">
    <label class="form-label">Password</label>
    <input type="password" name="password" class="form-control" required minlength="6">
    <div class="invalid-feedback">Min 6 characters.</div>
  </div>
  <div class="col-12">
    <button class="btn btn-primary" type="submit">Create Admin</button>
  </div>
</form>
<?php include __DIR__ . '/includes/footer.php'; ?>
