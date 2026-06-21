<?php
$mysqli = new mysqli('localhost', 'root', '', 'db_souvenirv2');
if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

try {
    $mysqli->query("ALTER TABLE master_data ADD COLUMN satuan varchar(50) DEFAULT 'pcs'");
    echo "Added satuan column. ";
} catch (Throwable $e) {
    echo "Satuan column already exists or error: " . $e->getMessage();
}

$mysqli->close();
echo " Done";
