<?php require_once __DIR__ . '/functions.php'; ?>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-semibold" href="<?php echo e(base_url('/index.php')); ?>">Karongi Library</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarsExample" aria-controls="navbarsExample" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarsExample">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="<?php echo e(base_url('/index.php')); ?>">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="<?php echo e(base_url('/register.php')); ?>">Register</a></li>
        <li class="nav-item"><a class="nav-link" href="<?php echo e(base_url('/login.php')); ?>">Login</a></li>
        <li class="nav-item"><a class="nav-link" href="<?php echo e(base_url('/books.php')); ?>">Books</a></li>
        <li class="nav-item"><a class="nav-link" href="<?php echo e(base_url('/contact.php')); ?>">Contact</a></li>
      </ul>
      <ul class="navbar-nav ms-auto">
        <?php if (is_logged_in()): ?>
          <li class="nav-item"><a class="nav-link" href="<?php echo e(base_url('/dashboard.php')); ?>">Dashboard</a></li>
          <?php if (is_admin()): ?>
            <li class="nav-item"><a class="nav-link" href="<?php echo e(base_url('/admin/books.php')); ?>">Admin</a></li>
          <?php endif; ?>
          <li class="nav-item"><a class="btn btn-outline-light btn-sm ms-2" href="<?php echo e(base_url('/logout.php')); ?>">Logout</a></li>
        <?php else: ?>
          <li class="nav-item"><a class="btn btn-light btn-sm" href="<?php echo e(base_url('/login.php')); ?>">Sign in</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
