<?php

$plans = [
    [
        'name' => 'Basic',
        'price' => 1500,
        'for' => 'For a single counter',
        'features' => ['1 register', 'Sales and receipts', 'Stock for 200 products'],
    ],
    [
        'name' => 'Pro',
        'price' => 4000,
        'for' => 'For a growing shop',
        'features' => ['5 registers', 'Unlimited products', 'Sales analytics', 'Customer records'],
    ],
    [
        'name' => 'Enterprise',
        'price' => 12000,
        'for' => 'For several branches',
        'features' => ['Unlimited registers', 'Everything in Pro', 'Stock across branches', 'Phone support'],
    ],
];
?>
<section class="section container" id="pricing">
    <h2>Choose a plan for your shop</h2>
    <div class="plans">
        <?php foreach ($plans as $plan): ?>
            <article class="plan<?= $plan['name'] === 'Pro' ? ' plan--highlight' : '' ?>">
                <h3><?= e($plan['name']) ?></h3>
                <p class="plan__for"><?= e($plan['for']) ?></p>
                <p class="plan__price">Rs <?= number_format($plan['price']) ?> <span>a month</span></p>
                <ul>
                    <?php foreach ($plan['features'] as $feature): ?>
                        <li><?= icon('check') ?> <?= e($feature) ?></li>
                    <?php endforeach; ?>
                </ul>
                <a class="button<?= $plan['name'] === 'Pro' ? '' : ' button--quiet' ?>" href="#contact">Choose <?= e($plan['name']) ?></a>
            </article>
        <?php endforeach; ?>
    </div>
</section>
