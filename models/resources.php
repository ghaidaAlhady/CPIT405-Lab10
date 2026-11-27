
<?php
// Student: Ghaida Alhadi | Student ID: ADD_YOUR_STUDENT_ID

require_once __DIR__ . '/db.php';

// Display all resources
function getResources() {
    $conn = lab10Db();

    $sql = "SELECT * FROM resources ORDER BY id DESC";

    $stmt = $conn->prepare($sql);
    $stmt->execute();

    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

    return $result;
}

// Add a new resource
function addResource($title, $category, $url) {
    $conn = lab10Db();

    $sql = "INSERT INTO resources (title, category, url)
            VALUES (:title, :category, :url)";

    $stmt = $conn->prepare($sql);

    $stmt->bindParam(":title", $title);
    $stmt->bindParam(":category", $category);
    $stmt->bindParam(":url", $url);

    $stmt->execute();
}

// Delete a resource
function deleteResource($id) {
    $conn = lab10Db();

    $sql = "DELETE FROM resources WHERE id = :id";

    $stmt = $conn->prepare($sql);

    $stmt->bindParam(":id", $id, PDO::PARAM_INT);

    $stmt->execute();
}

