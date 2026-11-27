
<?php
// Student: Ghaida Alhadi | Student ID: ADD_YOUR_STUDENT_ID

session_start();

require_once __DIR__ . '/../models/resources.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $title = trim($_POST['title'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $url = trim($_POST['url'] ?? '');

    if ($title == '' || $category == '') {

        $_SESSION['message'] = 'Please fill in all fields.';

    } elseif (!filter_var($url, FILTER_VALIDATE_URL) ||
              !in_array(parse_url($url, PHP_URL_SCHEME), ['http', 'https'])) {

        $_SESSION['message'] = 'Please enter a valid website URL.';

    } else {

        try {
            addResource($title, $category, $url);

            $_SESSION['message'] = 'Resource added successfully!';

        } catch (PDOException $e) {
            $_SESSION['message'] = 'Could not add the resource.';
        }
    }

    header('Location: ../views/index.php');
    exit;
}

http_response_code(405);
echo 'Method not allowed';
