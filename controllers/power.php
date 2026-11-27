
<?php
// Student: Ghaida Alhadi | Student ID: 2306299

session_start();

require_once __DIR__ . '/../models/math.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $base = $_POST['base'] ?? '';
    $exponent = $_POST['exponent'] ?? '';

    if (!is_numeric($base) || !is_numeric($exponent)) {

        $_SESSION['power'] = 'Please enter valid numbers.';

    } elseif ((int)$exponent != $exponent || abs($exponent) > 100) {

        $_SESSION['power'] = 'Enter an integer exponent between -100 and 100.';

    } else {

        $result = powerNumber($base, (int)$exponent);

        $_SESSION['power'] = "$base ^ $exponent = $result";
    }

    header('Location: ../views/index.php#power');
    exit;
}

http_response_code(405);
echo 'Method not allowed';
