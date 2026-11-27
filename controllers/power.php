<?php
// Student: Ghaida Alhadi | Student ID: 2306299
session_start();
require_once __DIR__ . '/../models/math.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit('Method not allowed'); }
$base = filter_input(INPUT_POST, 'base', FILTER_VALIDATE_FLOAT);
$exponent = filter_input(INPUT_POST, 'exponent', FILTER_VALIDATE_INT);
if ($base === false || $base === null || $exponent === false || $exponent === null || abs($exponent) > 100) {
    $_SESSION['power'] = 'Enter a valid number and an integer exponent between -100 and 100.';
} else {
    try { $_SESSION['power'] = "$base ^ $exponent = " . powerNumber((float)$base, (int)$exponent); }
    catch (Throwable $exception) { $_SESSION['power'] = $exception->getMessage(); }
}
header('Location: ../views/index.php#power'); exit;
