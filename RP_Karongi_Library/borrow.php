<?php
require __DIR__ . '/includes/db.php';
require __DIR__ . '/includes/functions.php';
require_login();
$bookId = (int)($_GET['book_id'] ?? 0);
if ($bookId <= 0) {
    header('Location: ' . base_url('/books.php?msg=Invalid+book'));
    exit;
}
$pdo->beginTransaction();
try {
    $stmt = $pdo->prepare('SELECT availability_status FROM books WHERE book_id=? FOR UPDATE');
    $stmt->execute([$bookId]);
    $book = $stmt->fetch();
    if (!$book) throw new Exception('Book not found');
    if ((int)$book['availability_status'] !== 1) throw new Exception('Book unavailable');

    $stmt = $pdo->prepare('INSERT INTO borrowed_books (student_id, book_id, borrowed_date) VALUES (?,?,NOW())');
    $stmt->execute([$_SESSION['user']['id'], $bookId]);

    $stmt = $pdo->prepare('UPDATE books SET availability_status=0 WHERE book_id=?');
    $stmt->execute([$bookId]);

    $pdo->commit();
    header('Location: ' . base_url('/dashboard.php'));
    exit;
} catch (Throwable $e) {
    $pdo->rollBack();
    header('Location: ' . base_url('/books.php?msg=' . urlencode($e->getMessage())));
    exit;
}
