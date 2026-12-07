<?php
require_once 'classroom-data.php';
?>

<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <title>Iskolanévsor</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Iskolanévsor</h1>

<nav>
    <button id="showAll">Teljes névsor</button>
    <button id="showClass">Kiválasztott osztály</button>
</nav>

<div class="controls">
    <label>Osztály:</label>

    <select id="classSelect">
        <?php foreach(DATA['classes'] as $class): ?>
            <option value="<?= $class ?>">
                <?= $class ?>
            </option>
        <?php endforeach; ?>
    </select>
</div>

<div id="result"></div>

<script src="app.js"></script>

</body>
</html>