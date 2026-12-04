<?php

declare(strict_types=1);

require __DIR__ . '/../src/helpers.php';
require __DIR__ . '/../src/contact.php';

$values = contactValues($_POST);
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $errors = validateContact($_POST);

    if ($errors === []) {
        // Demo only: a real site would send or save the message here.
        header('Location: thank-you.php', true, 303);
        exit;
    }

    http_response_code(422);
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>QuickPOS | Point of sale for small shops</title>
    <meta name="description" content="QuickPOS helps small shops sell, track stock and know their customers.">
    <link rel="icon" href="assets/favicon.svg" type="image/svg+xml">
    <link rel="stylesheet" href="assets/style.css">
    <script src="assets/main.js" defer></script>
</head>
<body id="top">
    <?php require __DIR__ . '/../src/sections/header.php'; ?>

    <main>
        <?php require __DIR__ . '/../src/sections/hero.php'; ?>

        <?php require __DIR__ . '/../src/sections/features.php'; ?>

        <?php require __DIR__ . '/../src/sections/pricing.php'; ?>

        <?php require __DIR__ . '/../src/sections/contact.php'; ?>
    </main>

    <?php require __DIR__ . '/../src/sections/footer.php'; ?>
</body>
</html>
