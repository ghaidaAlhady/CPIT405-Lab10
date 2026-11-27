
<?php
// Student: Ghaida Alhadi | Student ID: 2306299

require_once __DIR__ . '/../models/databases.php';

$names = array();
$error = '';

try {
    $names = getDatabaseNames();
} catch (PDOException $e) {
    $error = 'Could not connect to the database server.';
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Show Databases</title>
    <link rel="stylesheet" href="../css/styles.css">
</head>

<body>

<header class="top">
    <strong>CPIT405 - Lab 10</strong>
    <a href="index.php">Resources</a>
    <a href="databases.php">Show databases</a>
</header>

<main class="wrap">

    <section class="card">

        <h1>SHOW DATABASES;</h1>

        <p>Database names retrieved using PDO.</p>

        <?php if ($error != ''): ?>

            <p class="alert error">
                <?php echo htmlspecialchars($error); ?>
            </p>

        <?php else: ?>

            <ol>
                <?php foreach ($names as $name): ?>

                    <li>
                        <?php echo htmlspecialchars($name); ?>
                    </li>

                <?php endforeach; ?>
            </ol>

        <?php endif; ?>

        <a href="index.php">Back to resources</a>

    </section>

</main>

</body>
</html>
