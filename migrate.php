<?php
// I-import ang students.sql (gamitin bilang Railway pre-deploy command: php migrate.php)
require __DIR__ . '/db.php';

$sql = file_get_contents(__DIR__ . '/students.sql');
$statements = array_filter(array_map('trim', explode(';', $sql)));

foreach ($statements as $stmt) {
    // Sample data: isang beses lang, kapag wala pang laman ang table
    if (stripos($stmt, 'INSERT') === 0) {
        $count = (int) $pdo->query('SELECT COUNT(*) FROM students')->fetchColumn();
        if ($count > 0) {
            echo "May laman na ang students, skip ang sample data.\n";
            continue;
        }
    }
    $pdo->exec($stmt);
}
echo "Migration done!\n";
