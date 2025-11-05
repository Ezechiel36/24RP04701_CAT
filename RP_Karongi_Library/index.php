<?php require __DIR__ . '/includes/functions.php'; ?>
<?php include __DIR__ . '/includes/header.php'; ?>
<div class="p-5 mb-4 bg-light rounded-3">
  <div class="container py-5">
    <h1 class="display-5 fw-bold">Welcome to Karongi Library</h1>
    <p class="col-md-8 fs-5">Register, browse books, and borrow online. Built with PHP, MySQL, and Bootstrap.</p>
    <a href="<?php echo e(base_url('/books.php')); ?>" class="btn btn-primary btn-lg">Explore Books</a>
  </div>
</div>
<div class="row g-4">
  <div class="col-md-4">
    <div class="card h-100 hover-lift">
      <div class="card-body">
        <h5 class="card-title">Easy Registration</h5>
        <p class="card-text">Create your student account to access borrowing services.</p>
        <a href="<?php echo e(base_url('/register.php')); ?>" class="btn btn-outline-primary">Get Started</a>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card h-100 hover-lift">
      <div class="card-body">
        <h5 class="card-title">Browse & Search</h5>
        <p class="card-text">Find books by title, author, or category. See availability instantly.</p>
        <a href="<?php echo e(base_url('/books.php')); ?>" class="btn btn-outline-primary">View Books</a>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card h-100 hover-lift">
      <div class="card-body">
        <h5 class="card-title">Borrow Online</h5>
        <p class="card-text">Request a book and manage returns from your dashboard.</p>
        <a href="<?php echo e(base_url('/login.php')); ?>" class="btn btn-outline-primary">Sign In</a>
      </div>
    </div>
  </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
