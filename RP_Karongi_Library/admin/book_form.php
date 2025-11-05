<?php
require __DIR__ . '/../includes/db.php';
require __DIR__ . '/../includes/functions.php';
if (!is_admin()) { header('Location: ' . base_url('/login.php?msg=Admin+only')); exit; }
$id = (int)($_GET['id'] ?? 0);
$title = $author = $category = '';
$availability = 1;
if ($id) {
    $stmt = $pdo->prepare('SELECT * FROM books WHERE book_id=?');
    $stmt->execute([$id]);
    $b = $stmt->fetch();
    if ($b) { $title = $b['title']; $author = $b['author']; $category = $b['category']; $availability = (int)$b['availability_status']; }
}
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $author = trim($_POST['author'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $availability = (int)($_POST['availability_status'] ?? 1);
    if ($title === '' || $author === '' || $category === '') { $errors[] = 'All fields are required'; }
    if (!$errors) {
        if ($id) {
            $stmt = $pdo->prepare('UPDATE books SET title=?, author=?, category=?, availability_status=? WHERE book_id=?');
            $stmt->execute([$title, $author, $category, $availability, $id]);
        } else {
            $stmt = $pdo->prepare('INSERT INTO books (title, author, category, availability_status) VALUES (?,?,?,?)');
            $stmt->execute([$title, $author, $category, $availability]);
        }
        header('Location: ' . base_url('/admin/books.php'));
        exit;
    }
}
include __DIR__ . '/../includes/header.php';
?>
<h2 class="mb-3"><?php echo $id ? 'Edit' : 'Add'; ?> Book</h2>
<?php if ($errors): ?><div class="alert alert-danger"><?php echo e(implode('<br>', $errors)); ?></div><?php endif; ?>
<form method="post" class="row g-3 needs-validation" novalidate>
  <div class="col-md-6">
    <label class="form-label">Title</label>
    <input name="title" class="form-control" required value="<?php echo e($title); ?>">
    <div class="invalid-feedback">Title is required.</div>
  </div>
  <div class="col-md-6">
    <label class="form-label">Author</label>
    <input name="author" class="form-control" required value="<?php echo e($author); ?>">
    <div class="invalid-feedback">Author is required.</div>
  </div>
  <div class="col-md-6">
    <label class="form-label">Category</label>
    <input name="category" class="form-control" required value="<?php echo e($category); ?>">
    <div class="invalid-feedback">Category is required.</div>
  </div>
  <div class="col-md-6">
    <label class="form-label">Availability</label>
    <select name="availability_status" class="form-select">
      <option value="1" <?php echo $availability===1?'selected':''; ?>>Available</option>
      <option value="0" <?php echo $availability===0?'selected':''; ?>>Unavailable</option>
    </select>
  </div>
  <div class="col-12">
    <button class="btn btn-primary" type="submit"><?php echo $id ? 'Update' : 'Create'; ?></button>
    <a class="btn btn-outline-secondary" href="<?php echo e(base_url('/admin/books.php')); ?>">Cancel</a>
  </div>
</form>
<?php include __DIR__ . '/../includes/footer.php'; ?>
