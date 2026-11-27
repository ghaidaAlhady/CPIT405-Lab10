
<?php
// Student: Ghaida Alhadi | Student ID: ADD_YOUR_STUDENT_ID

require_once __DIR__ . '/db.php';

// Get database names from MariaDB
function getDatabaseNames() {

    $conn = lab10ServerDb();

    $sql = "SHOW DATABASES;";

    $stmt = $conn->query($sql);

    $names = $stmt->fetchAll(PDO::FETCH_COLUMN);

    return $names;
}
