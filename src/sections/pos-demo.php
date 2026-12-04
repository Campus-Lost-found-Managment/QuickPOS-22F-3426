<?php

// Sample products. "quantity" is how many are in the cart when the page opens.
$products = [
    ['id' => 'coffee', 'name' => 'Coffee', 'price' => 350, 'quantity' => 2],
    ['id' => 'bread', 'name' => 'Bread', 'price' => 180, 'quantity' => 1],
    ['id' => 'cookie', 'name' => 'Cookies', 'price' => 240, 'quantity' => 0],
    ['id' => 'orange', 'name' => 'Oranges', 'price' => 320, 'quantity' => 0],
    ['id' => 'egg', 'name' => 'Eggs', 'price' => 390, 'quantity' => 0],
    ['id' => 'drop', 'name' => 'Water', 'price' => 90, 'quantity' => 0],
];

$total = 0;
foreach ($products as $product) {
    $total += $product['price'] * $product['quantity'];
}
?>
<div class="pos" role="group" aria-label="QuickPOS demo with sample products">
    <div class="pos__products">
        <?php foreach ($products as $product): ?>
            <button class="pos__product" type="button" data-add="<?= e($product['id']) ?>">
                <?= icon($product['id']) ?>
                <span><?= e($product['name']) ?></span>
                <span class="pos__price">Rs <?= number_format($product['price']) ?></span>
            </button>
        <?php endforeach; ?>
    </div>

    <div class="pos__cart">
        <h2>Current sale</h2>
        <ul>
            <?php foreach ($products as $product): ?>
                <li data-line="<?= e($product['id']) ?>" data-price="<?= $product['price'] ?>"<?= $product['quantity'] === 0 ? ' hidden' : '' ?>>
                    <span><span data-quantity><?= $product['quantity'] ?></span> x <?= e($product['name']) ?></span>
                    <button type="button" data-remove="<?= e($product['id']) ?>" aria-label="Remove one <?= e($product['name']) ?>"><?= icon('minus') ?></button>
                </li>
            <?php endforeach; ?>
        </ul>
        <p class="pos__message" role="status"></p>
        <p class="pos__total"><span>Total</span> <strong>Rs <span data-total><?= number_format($total) ?></span></strong></p>
        <button class="button" type="button" data-finish>Finish sale</button>
    </div>
</div>
