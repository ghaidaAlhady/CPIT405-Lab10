
<?php
// Student: Ghaida Alhadi | Student ID: ADD_YOUR_STUDENT_ID

session_start();

require_once __DIR__ . '/../models/resources.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $id = 0;

    if (isset($_POST['id'])) {
        $id = (int) $_POST['id'];
    }

    if ($id > 0) {

        try {
            deleteResource($id);

            $_SESSION['message'] = 'Resource deleted successfully!';

        } catch (PDOException $e) {
            $_SESSION['message'] = 'Could not delete the resource.';
        }

    } else {
        $_SESSION['message'] = 'Invalid resource ID.';
    }

    header('Location: ../views/index.php');
    exit;
}

http_response_code(405);
echo 'Method not allowed';
