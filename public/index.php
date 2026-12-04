<?php

declare(strict_types=1);

require __DIR__ . '/../src/helpers.php';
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
        <section class="section container">
            <h1>QuickPOS</h1>
        </section>

        <section class="section container" id="features">
            <h2>Features</h2>
        </section>

        <section class="section container" id="pricing">
            <h2>Pricing</h2>
        </section>

        <section class="section container" id="contact">
            <h2>Contact</h2>
        </section>
    </main>
</body>
</html>
