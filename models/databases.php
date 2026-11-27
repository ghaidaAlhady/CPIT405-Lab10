<?php
// Student: Ghaida Alhadi | Student ID: 2306299

require_once __DIR__ . '/db.php';

// Get database names from MariaDB
function getDatabaseNames() {

    $conn = lab10ServerDb();

    $sql = "SHOW DATABASES;";

    $stmt = $conn->query($sql);

    $names = $stmt->fetchAll(PDO::FETCH_COLUMN);

    return $names;
}
