
<?php
// Student: Ghaida Alhadi | Student ID: 2306299

session_start();
require_once __DIR__ . '/../models/resources.php';

$resources = array();
$error = '';

try {
    $resources = getResources();
} catch (PDOException $e) {
    $error = 'Database connection failed.';
}

$message = '';
if (isset($_SESSION['message'])) {
    $message = $_SESSION['message'];
    unset($_SESSION['message']);
}

$power = '';
if (isset($_SESSION['power'])) {
    $power = $_SESSION['power'];
    unset($_SESSION['power']);
}

// Display text safely in HTML
function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lab 10 - PHP Resource Manager</title>
    <link rel="stylesheet" href="../css/styles.css">
</head>

<body>

<header class="top">
    <strong>CPIT405 - Lab 10</strong>
    <a href="index.php">Resources</a>
    <a href="databases.php">Show databases</a>
</header>

<main class="wrap">

    <div class="hero">
        <h1>PHP Resource Manager</h1>
        <p class="muted">PHP, Forms, PDO and MariaDB</p>
    </div>

    <?php if ($message != ''): ?>
        <p class="alert"><?php echo h($message); ?></p>
    <?php endif; ?>

    <?php if ($error != ''): ?>
        <p class="alert error"><?php echo h($error); ?></p>
    <?php endif; ?>

    <div class="grid">

        <!-- Add Resource Form -->
        <section class="card">
            <h2>Add a resource</h2>

            <form action="../controllers/add.php" method="post">

                <label for="title">Resource title</label>
                <input type="text" id="title" name="title" required>

                <label for="category">Category</label>
                <select id="category" name="category">
                    <option>HTML</option>
                    <option>CSS</option>
                    <option>JavaScript</option>
                    <option>PHP</option>
                    <option>React</option>
                </select>

                <label for="url">Website URL</label>
                <input type="url" id="url" name="url"
                       placeholder="https://example.com" required>

                <button type="submit">Add resource</button>

            </form>
        </section>

        <!-- Power Function Form -->
        <section class="card" id="power">
            <h2>Power function</h2>

            <p class="muted">Calculate a number raised to an integer exponent.</p>

            <form action="../controllers/power.php" method="post">

                <label for="base">Base</label>
                <input type="number" id="base" name="base"
                       step="any" value="2" required>

                <label for="exponent">Exponent (integer)</label>
                <input type="number" id="exponent" name="exponent"
                       step="1" value="3" required>

                <button type="submit">Calculate power</button>

            </form>

            <?php if ($power != ''): ?>
                <p class="alert"><?php echo h($power); ?></p>
            <?php endif; ?>

        </section>

    </div>

    <!-- Resources Table -->
    <section class="card">
        <h2>Resources from MariaDB</h2>
        <p class="muted">These resources are stored in the database.</p>

        <table>
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Category</th>
                    <th>Link</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($resources as $resource): ?>
                    <tr>
                        <td><?php echo h($resource['title']); ?></td>
                        <td><?php echo h($resource['category']); ?></td>

                        <td>
                            <a href="<?php echo h($resource['url']); ?>"
                               target="_blank" rel="noopener noreferrer">
                                Open
                            </a>
                        </td>

                        <td>
                            <form action="../controllers/delete.php"
                                  method="post"
                                  onsubmit="return confirm('Delete this resource?')">

                                <input type="hidden" name="id"
                                       value="<?php echo (int)$resource['id']; ?>">

                                <button type="submit" class="red">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>

                <?php if (count($resources) == 0): ?>
                    <tr>
                        <td colspan="4">No resources found.</td>
                    </tr>
                <?php endif; ?>

            </tbody>
        </table>
    </section>

</main>

</body>
</html>
