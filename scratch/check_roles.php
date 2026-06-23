<?php
try {
    $pdo = new PDO('mysql:host=localhost;dbname=db_cvsouvenir', 'root', '');
    $roles = $pdo->query('select distinct role from user_souvenir')->fetchAll(PDO::FETCH_COLUMN);
    echo "Distinct roles: " . implode(', ', $roles) . "\n";
    $users = $pdo->query('select id_user, nama_user, role from user_souvenir')->fetchAll(PDO::FETCH_ASSOC);
    print_r($users);
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
