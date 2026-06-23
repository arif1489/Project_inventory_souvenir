<?php
try {
    $pdo = new PDO('mysql:host=localhost;dbname=db_cvsouvenir', 'root', '');
    $columns = $pdo->query('DESCRIBE user_souvenir')->fetchAll(PDO::FETCH_ASSOC);
    print_r($columns);
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
