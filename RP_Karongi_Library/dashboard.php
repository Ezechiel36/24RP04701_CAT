<?php
require __DIR__ . '/includes/db.php';
require __DIR__ . '/includes/functions.php';
require_login();
$userId = $_SESSION['user']['id'];
$stmt = $pdo->prepare('SELECT b.title, b.author, bb.borrowed_date, bb.return_date, b.book_id FROM borrowed_books bb JOIN books b ON bb.book_id=b.book_id WHERE bb.student_id=? ORDER BY bb.borrowed_date DESC');
$stmt->execute([$userId]);
$rows = $stmt->fetchAll();
include __DIR__ . '/includes/header.php';
?>
<h2 class="mb-3">Dashboard</h2>
<p class="text-muted">Welcome, <?php echo e($_SESSION['user']['username']); ?>!</p>
<div class="card">
  <div class="card-header">Your Borrowed Books</div>
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-striped align-middle">
        <thead>
          <tr>
            <th>Title</th>
            <th>Author</th>
            <th>Borrowed Date</th>
            <th>Return Date</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!$rows): ?>
            <tr><td colspan="5" class="text-center text-muted">No borrowed books yet.</td></tr>
          <?php endif; ?>
          <?php foreach ($rows as $r): ?>
            <tr>
              <td><?php echo e($r['title']); ?></td>
              <td><?php echo e($r['author']); ?></td>
              <td><?php echo e($r['borrowed_date']); ?></td>
              <td><?php echo e($r['return_date'] ?? '—'); ?></td>
              <td>
                <?php if (!$r['return_date']): ?>
                  <a href="<?php echo e(base_url('/return.php?book_id=' . $r['book_id'])); ?>" class="btn btn-sm btn-outline-success">Return</a>
                <?php else: ?>
                  <span class="badge bg-secondary">Returned</span>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
