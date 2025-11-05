<?php
require __DIR__ . '/includes/db.php';
require __DIR__ . '/includes/functions.php';
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $errors[] = 'Email and password are required';
    } else {
        $stmt = $pdo->prepare('SELECT id, username, email, student_id, password_hash, role FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        if ($user && password_verify($password, $user['password_hash'])) {
            unset($user['password_hash']);
            $_SESSION['user'] = $user;
            header('Location: ' . base_url('/dashboard.php'));
            exit;
        } else {
            $errors[] = 'Wrong email or password';
        }
    }
}
include __DIR__ . '/includes/header.php';
?>
<h2 class="mb-4">Login</h2>
<?php if ($errors): ?>
<div class="alert alert-danger"><?php echo e(implode('<br>', $errors)); ?></div>
<?php endif; ?>
<?php if (isset($_GET['msg'])): ?>
<div class="alert alert-info"><?php echo e($_GET['msg']); ?></div>
<?php endif; ?>
<form method="post" class="row g-3 needs-validation" novalidate>
  <div class="col-md-6">
    <label class="form-label">Email</label>
    <input type="email" name="email" class="form-control" required>
    <div class="invalid-feedback">Email is required.</div>
  </div>
  <div class="col-md-6">
    <label class="form-label">Password</label>
    <input type="password" name="password" class="form-control" required>
    <div class="invalid-feedback">Password is required.</div>
  </div>
  <div class="col-12">
    <button class="btn btn-primary" type="submit">Login</button>
    <a class="btn btn-outline-secondary" href="<?php echo e(base_url('/register.php')); ?>">Create account</a>
  </div>
</form>
<?php include __DIR__ . '/includes/footer.php'; ?>
