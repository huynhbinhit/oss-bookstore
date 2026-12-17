<?php
echo "1. PHP OK<br>";

try {
    $config = require __DIR__ . '/config.local.php';
    echo "2. Config OK<br>";

    $dsn = "mysql:host=".$config['host'].
           ";dbname=".$config['db'].";charset=utf8mb4";

    $pdo = new PDO($dsn, $config['user'], $config['password']);
    echo "3. MySQL OK<br>";

    $books = $pdo->query("SELECT book_id, book_name FROM book");
    echo "4. Truy van OK<br>";

    foreach ($books as $book) {
        echo htmlspecialchars($book['book_name']) . "<br>";
    }
} catch (Throwable $e) {
    echo "Loi tai dong: " . $e->getLine();
    echo "<br>Ma loi: " . htmlspecialchars((string)$e->getCode());
}