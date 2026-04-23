<?php
require_once 'c:\wamp64\www\spk\db.php';
$stmt = $pdo->query("DESCRIBE suara");
$columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
foreach($columns as $col) {
    echo $col['Field'] . "\n";
}
