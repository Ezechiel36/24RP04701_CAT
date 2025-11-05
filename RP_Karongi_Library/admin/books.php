<?php
require __DIR__ . '/../includes/db.php';
require __DIR__ . '/../includes/functions.php';
if (!is_admin()) { header('Location: ' . base_url('/login.php?msg=Admin+only')); exit; }
$books = $pdo->query('SELECT * FROM books ORDER BY title')->fetchAll();
include __DIR__ . '/../includes/header.php';
?>
<?php if ($m = flash('success')): ?>
  <div class="alert alert-success mb-3"><?php echo e($m); ?></div>
<?php endif; ?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h2 class="mb-0">Manage Books</h2>
  <div class="d-flex gap-2">
    <a href="<?php echo e(base_url('/admin/seed_demo.php')); ?>" class="btn btn-outline-secondary">Seed Demo</a>
    <a href="<?php echo e(base_url('/admin/book_form.php')); ?>" class="btn btn-primary">Add Book</a>
  </div>
</div>
<div class="table-responsive">
  <table class="table table-striped align-middle">
    <thead>
      <tr>
        <th>#</th>
        <th>Title</th>
        <th>Author</th>
        <th>Category</th>
        <th>Status</th>
        <th class="text-end">Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($books as $b): ?>
        <tr>
          <td><?php echo e($b['book_id']); ?></td>
          <td><?php echo e($b['title']); ?></td>
          <td><?php echo e($b['author']); ?></td>
          <td><?php echo e($b['category']); ?></td>
          <td><?php echo (int)$b['availability_status'] === 1 ? 'Available' : 'Unavailable'; ?></td>
          <td class="text-end">
            <a class="btn btn-sm btn-outline-secondary" href="<?php echo e(base_url('/admin/book_form.php?id=' . $b['book_id'])); ?>">Edit</a>
            <a class="btn btn-sm btn-outline-danger" href="<?php echo e(base_url('/admin/book_delete.php?id=' . $b['book_id'])); ?>" onclick="return confirm('Delete this book?')">Delete</a>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
