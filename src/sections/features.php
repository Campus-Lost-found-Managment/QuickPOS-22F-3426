<?php

$features = [
    ['icon' => 'package', 'title' => 'Inventory', 'text' => 'See what is in stock and what is running low, so you can reorder in time.'],
    ['icon' => 'chart-line-up', 'title' => 'Analytics', 'text' => 'Find your best sellers and busiest hours.'],
    ['icon' => 'users', 'title' => 'Customers', 'text' => 'Keep contact details and past orders together.'],
    ['icon' => 'plugs-connected', 'title' => 'Integration', 'text' => 'Connect your receipt printer, barcode scanner and accounting app.'],
];
?>
<section class="section container" id="features">
    <h2>Everything you need at the counter</h2>
    <div class="features">
        <?php foreach ($features as $feature): ?>
            <article class="feature">
                <?= icon($feature['icon']) ?>
                <h3><?= e($feature['title']) ?></h3>
                <p><?= e($feature['text']) ?></p>
            </article>
        <?php endforeach; ?>
    </div>
</section>
