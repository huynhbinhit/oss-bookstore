<?php
header('Content-Type: text/html; charset=utf-8');
$config = require __DIR__ . '/config.local.php';
$dsn = 'mysql:host=' . $config['host'] . ';dbname=' . $config['db'] . ';charset=utf8mb4';
try {
    $pdo = new PDO($dsn, $config['user'], $config['password'],
                   array(PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION));
    $books = $pdo->query('SELECT book_id, book_name FROM book ORDER BY book_id');
} catch (PDOException $e) {
    http_response_code(500);
    exit('Kiểm tra cấu hình MySQL và bảng book.');
}
?>
<h1>Bookstore - DH52300120 - V1</h1>
<ul>
<?php foreach ($books as $book): ?>
    <li><?= htmlspecialchars($book['book_name'], ENT_QUOTES, 'UTF-8') ?></li>
<?php endforeach; ?>
</ul>
