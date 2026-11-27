<?php
// Student: Ghaida Alhadi | Student ID: ADD_YOUR_STUDENT_ID
session_start();
require_once __DIR__ . '/../models/resources.php';
$resources = [];
$error = '';
try { $resources = getResources(); } catch (Throwable $exception) { $error = 'Database not connected. Import the SQL file and check models/db.php.'; }
$message = $_SESSION['message'] ?? ''; unset($_SESSION['message']);
$power = $_SESSION['power'] ?? ''; unset($_SESSION['power']);
function h($value): string { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Lab 10 | PHP &amp; MariaDB</title><link rel="stylesheet" href="../css/styles.css"></head>
<body><header class="top"><strong>CPIT405 · Lab 10</strong><a href="index.php">Resources</a><a href="databases.php">Show databases</a><a href="../../labs.html">All labs</a></header>
<main class="wrap"><div class="hero"><h1>PHP Resource Manager</h1><p class="muted">PHP controllers · models with PDO · MariaDB · forms and functions</p></div>
<?php if ($message): ?><p class="alert"><?=h($message)?></p><?php endif; ?>
<?php if ($error): ?><p class="alert error"><?=h($error)?></p><?php endif; ?>
<div class="grid"><section class="card"><h2>Add a resource</h2><form action="../controllers/add.php" method="post"><label for="title">Resource title</label><input id="title" name="title" placeholder="Example: PHP guide" required maxlength="120"><label for="category">Category</label><select name="category" id="category"><option>HTML</option><option>CSS</option><option>JavaScript</option><option>PHP</option><option>React</option></select><label for="url">Website URL</label><input id="url" name="url" type="url" placeholder="https://example.com" required><button type="submit">Add resource</button></form></section>
<section class="card" id="power"><h2>Power function</h2><p class="muted">Lab assessment: a function with two parameters, base and exponent.</p><form action="../controllers/power.php" method="post"><label for="base">Base</label><input type="number" id="base" name="base" step="any" value="2" required><label for="exponent">Exponent (integer)</label><input type="number" id="exponent" name="exponent" step="1" value="3" required><button type="submit">Calculate power</button></form><?php if ($power): ?><p class="alert"><?=h($power)?></p><?php endif; ?></section></div>
<section class="card"><h2>Resources from MariaDB</h2><p class="muted">The resource list comes from the database, not a hard-coded HTML list.</p><table><thead><tr><th>Title</th><th>Category</th><th>Link</th><th>Action</th></tr></thead><tbody>
<?php foreach($resources as $resource): ?><tr><td><?=h($resource['title'])?></td><td><?=h($resource['category'])?></td><td><a href="<?=h($resource['url'])?>" target="_blank" rel="noopener noreferrer">Open</a></td><td><form action="../controllers/delete.php" method="post" onsubmit="return confirm('Delete this resource?')"><input type="hidden" name="id" value="<?= (int)$resource['id'] ?>"><button type="submit" class="red">Delete</button></form></td></tr><?php endforeach; ?>
<?php if (!$resources): ?><tr><td colspan="4">No records to show. Import the SQL file if you have not done so.</td></tr><?php endif; ?></tbody></table></section><p class="footer">See README.md for XAMPP instructions and course assessment notes.</p></main></body></html>
