<?php
require __DIR__ . '/../includes/db.php';
require __DIR__ . '/../includes/functions.php';
if (!is_admin()) { header('Location: ' . base_url('/login.php?msg=Admin+only')); exit; }
$id = (int)($_GET['id'] ?? 0);
if ($id) {
    $stmt = $pdo->prepare('DELETE FROM books WHERE book_id=?');
    $stmt->execute([$id]);
}
header('Location: ' . base_url('/admin/books.php'));
exit;
