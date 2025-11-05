<?php
require __DIR__ . '/../includes/db.php';
require __DIR__ . '/../includes/functions.php';
if (!is_admin()) { header('Location: ' . base_url('/login.php?msg=Admin+only')); exit; }

$demo = [
    ['Clean Code','Robert C. Martin','Software',1],
    ['The Pragmatic Programmer','Andrew Hunt','Software',1],
    ['Introduction to Algorithms','Cormen et al.','Software',1],
    ['1984','George Orwell','Fiction',1],
    ['To Kill a Mockingbird','Harper Lee','Fiction',1],
    ['Sapiens','Yuval Noah Harari','History',1],
    ['Deep Work','Cal Newport','Productivity',1],
    ['The Lean Startup','Eric Ries','Business',1],
    ['Educated','Tara Westover','Memoir',1],
    ['The Great Gatsby','F. Scott Fitzgerald','Fiction',1],
];

$inserted = 0;
$stmt = $pdo->prepare('INSERT INTO books (title, author, category, availability_status) VALUES (?,?,?,?)');
foreach ($demo as $b) {
    // Avoid duplicates by title+author
    $chk = $pdo->prepare('SELECT book_id FROM books WHERE title=? AND author=? LIMIT 1');
    $chk->execute([$b[0], $b[1]]);
    if (!$chk->fetch()) {
        $stmt->execute($b);
        $inserted++;
    }
}
set_flash('success', "Seeded $inserted demo books.");
header('Location: ' . base_url('/admin/books.php'));
exit;
