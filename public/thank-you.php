<?php

declare(strict_types=1);

require __DIR__ . '/../src/helpers.php';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Thank you | QuickPOS</title>
    <link rel="icon" href="assets/favicon.svg" type="image/svg+xml">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <main class="thanks container">
        <span class="brand"><?= icon('storefront') ?> QuickPOS</span>
        <h1>Thank you for your message.</h1>
        <p>This is a student project, so no real email was sent.</p>
        <a class="button" href="index.php">Back to the home page</a>
    </main>
</body>
</html>
