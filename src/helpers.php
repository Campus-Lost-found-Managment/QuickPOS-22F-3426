<?php

declare(strict_types=1);

/** Escape text before printing it in HTML. */
function e(string $text): string
{
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

/** Return an icon from src/icons as inline SVG. Icons are decorative, so screen readers skip them. */
function icon(string $name): string
{
    $svg = file_get_contents(__DIR__ . '/icons/' . basename($name) . '.svg');

    return str_replace('<svg ', '<svg class="icon" aria-hidden="true" ', $svg);
}
