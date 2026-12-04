<?php

// LinkedIn and Instagram are placeholders because QuickPOS is not a real company.
$socialLinks = [
    ['name' => 'QuickPOS code on GitHub', 'icon' => 'github-logo', 'url' => 'https://github.com/Campus-Lost-found-Managment/QuickPOS-22F-3426'],
    ['name' => 'LinkedIn (placeholder)', 'icon' => 'linkedin-logo', 'url' => 'https://www.linkedin.com/'],
    ['name' => 'Instagram (placeholder)', 'icon' => 'instagram-logo', 'url' => 'https://www.instagram.com/'],
];
?>
<footer class="site-footer">
    <div class="container site-footer__inner">
        <a class="brand" href="#top"><?= icon('storefront') ?> QuickPOS</a>

        <nav aria-label="Footer">
            <a href="#features">Features</a>
            <a href="#pricing">Pricing</a>
            <a href="#contact">Contact</a>
        </nav>

        <div class="site-footer__social">
            <?php foreach ($socialLinks as $link): ?>
                <a href="<?= e($link['url']) ?>" aria-label="<?= e($link['name']) ?>"><?= icon($link['icon']) ?></a>
            <?php endforeach; ?>
        </div>

        <p>&copy; <?= date('Y') ?> QuickPOS. Student project by Abdul Haseeb Ahmad.</p>
    </div>
</footer>
