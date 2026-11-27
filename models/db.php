
<?php
// Student: Ghaida Alhadi | Student ID: ADD_YOUR_STUDENT_ID

// Connect to the lab database
function lab10Db() {
    $host = "127.0.0.1";
    $database = "cpit405_lab10";
    $username = "root";
    $password = "";

    $dsn = "mysql:host=$host;dbname=$database;charset=utf8mb4";

    $conn = new PDO($dsn, $username, $password);

    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

    return $conn;
}

// Connect to MariaDB server
function lab10ServerDb() {
    $host = "127.0.0.1";
    $username = "root";
    $password = "";

    $dsn = "mysql:host=$host;charset=utf8mb4";

    $conn = new PDO($dsn, $username, $password);

    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    return $conn;
}

