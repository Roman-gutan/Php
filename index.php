<?php

require_once 'classroom-data.php';

?>

<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Iskolanévsor</title>
    <link rel="stylesheet" href="style.css">
    <script src="app.js" ></script>
</head>
<body>

<main class="container">
    <h1>Iskolanévsor</h1>

    <label for="class">Osztály kiválasztása</label>
    <select id="class">
        <option value="">Válassz osztályt</option>

        <?php foreach (DATA['classes'] as $class): ?>
            <option value="<?= htmlspecialchars($class, ENT_QUOTES, 'UTF-8') ?>">
                <?= htmlspecialchars($class, ENT_QUOTES, 'UTF-8') ?>
            </option>
        <?php endforeach; ?>
    </select>

    <nav class="menu" aria-label="Névsor menü">
        <button type="button" id="show-all">
            Összes tanuló
        </button>

        <button type="button" id="show-class">
            Osztály névsora
        </button>
    </nav>

    <p id="status" role="status" aria-live="polite"></p>
    <div id="students"></div>
</main>

</body>
</html>