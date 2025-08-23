<?php

try {
    $pdo = new PDO('pgsql:host=127.0.0.1; port=5432; dbname=postgres', 'postgres');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
   // echo "sheeesh";
} catch (PDOException $e) {
    echo "aw " . $e->getMessage();
}
?>
