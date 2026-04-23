<?php
require_once 'c:\wamp64\www\spk\db.php';
try {
    $pdo->exec("ALTER TABLE suara ADD COLUMN impresi VARCHAR(50) DEFAULT 'average'");
    $pdo->exec("ALTER TABLE suara ADD COLUMN opini TEXT NULL");
    echo "Columns added successfully.";
} catch (PDOException $e) {
    echo "DB alteration error (might already exist): " . $e->getMessage() . "\n";
}
