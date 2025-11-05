<?php
require __DIR__ . '/includes/db.php';
require __DIR__ . '/includes/functions.php';
$q = trim($_GET['q'] ?? '');
$cat = trim($_GET['category'] ?? '');
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 10;
$offset = ($page - 1) * $perPage;

// Categories for dropdown
$cats = $pdo->query('SELECT DISTINCT category FROM books ORDER BY category')->fetchAll(PDO::FETCH_COLUMN) ?: [];

// Count total with filters
$where = 'WHERE 1=1';
$params = [];
if ($q !== '') { $where .= ' AND (title LIKE ? OR author LIKE ?)'; $params[] = "%$q%"; $params[] = "%$q%"; }
if ($cat !== '') { $where .= ' AND category = ?'; $params[] = $cat; }

$stmt = $pdo->prepare("SELECT COUNT(*) FROM books $where");
$stmt->execute($params);
$total = (int)$stmt->fetchColumn();
$pages = max(1, (int)ceil($total / $perPage));
if ($page > $pages) { $page = $pages; $offset = ($page - 1) * $perPage; }

// Fetch page of results
$sql = "SELECT * FROM books $where ORDER BY title ASC LIMIT $perPage OFFSET $offset";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$books = $stmt->fetchAll();
include __DIR__ . '/includes/header.php';
?>
<h2 class="mb-4">Books</h2>
<form class="row g-2 mb-3" method="get">
  <div class="col-md-6">
    <input class="form-control" name="q" placeholder="Search by title or author" value="<?php echo e($q); ?>">
  </div>
  <div class="col-md-4">
    <select class="form-select" name="category">
      <option value="">All categories</option>
      <?php foreach ($cats as $c): ?>
        <option value="<?php echo e($c); ?>" <?php echo $cat===$c?'selected':''; ?>><?php echo e($c); ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="col-md-2 d-grid">
    <button class="btn btn-primary">Search</button>
  </div>
</form>
<div class="table-responsive">
  <table class="table table-hover align-middle">
    <thead>
      <tr>
        <th>Title</th>
        <th>Author</th>
        <th>Category</th>
        <th>Status</th>
        <th></th>
      </tr>
    </thead>
    <tbody>
      <?php if (!$books): ?>
        <tr><td colspan="5" class="text-center text-muted">No books found.</td></tr>
      <?php endif; ?>
      <?php foreach ($books as $b): ?>
        <tr>
          <td><?php echo e($b['title']); ?></td>
          <td><?php echo e($b['author']); ?></td>
          <td><?php echo e($b['category']); ?></td>
          <td>
            <?php if ((int)$b['availability_status'] === 1): ?>
              <span class="badge bg-success">Available</span>
            <?php else: ?>
              <span class="badge bg-danger">Unavailable</span>
            <?php endif; ?>
          </td>
          <td class="text-end">
            <?php if (is_logged_in() && (int)$b['availability_status'] === 1): ?>
              <a class="btn btn-sm btn-outline-primary" href="<?php echo e(base_url('/borrow.php?book_id=' . $b['book_id'])); ?>">Borrow</a>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php if ($pages > 1): ?>
<nav aria-label="Books pagination">
  <ul class="pagination">
    <?php 
      // Build base query without page
      $qs = $_GET; unset($qs['page']);
      $base = base_url('/books.php');
      $link = function($p) use ($base, $qs) { $qs['page']=$p; return $base . '?' . http_build_query($qs); };
    ?>
    <li class="page-item <?php echo $page<=1?'disabled':''; ?>">
      <a class="page-link" href="<?php echo e($link(max(1,$page-1))); ?>">Previous</a>
    </li>
    <?php for ($p=1; $p <= $pages; $p++): ?>
      <li class="page-item <?php echo $p===$page?'active':''; ?>">
        <a class="page-link" href="<?php echo e($link($p)); ?>"><?php echo e($p); ?></a>
      </li>
    <?php endfor; ?>
    <li class="page-item <?php echo $page>=$pages?'disabled':''; ?>">
      <a class="page-link" href="<?php echo e($link(min($pages,$page+1))); ?>">Next</a>
    </li>
  </ul>
  <p class="text-muted small">Showing <?php echo e(min($total, $offset+1)); ?>–<?php echo e(min($total, $offset + count($books))); ?> of <?php echo e($total); ?></p>
</nav>
<?php endif; ?>
<?php include __DIR__ . '/includes/footer.php'; ?>
