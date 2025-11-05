<?php
require __DIR__ . '/includes/db.php';
require __DIR__ . '/includes/functions.php';
require_login();
$bookId = (int)($_GET['book_id'] ?? 0);
if ($bookId <= 0) { header('Location: ' . base_url('/dashboard.php')); exit; }
$pdo->beginTransaction();
try {
    // Ensure the logged-in user has this book borrowed and not yet returned
    $stmt = $pdo->prepare('SELECT id FROM borrowed_books WHERE student_id=? AND book_id=? AND return_date IS NULL FOR UPDATE');
    $stmt->execute([$_SESSION['user']['id'], $bookId]);
    $row = $stmt->fetch();
    if (!$row) throw new Exception('Borrow record not found');

    $stmt = $pdo->prepare('UPDATE borrowed_books SET return_date=NOW() WHERE id=?');
    $stmt->execute([$row['id']]);

    $stmt = $pdo->prepare('UPDATE books SET availability_status=1 WHERE book_id=?');
    $stmt->execute([$bookId]);

    $pdo->commit();
    header('Location: ' . base_url('/dashboard.php'));
    exit;
} catch (Throwable $e) {
    $pdo->rollBack();
    header('Location: ' . base_url('/dashboard.php?msg=' . urlencode($e->getMessage())));
    exit;
}
