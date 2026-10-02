<?php
function portal_breadcrumb(array $items, ?bool $includeHome = null): void
{
    // Main menu pages need no breadcrumb; nested pages start at their menu.
    if (count($items) < 2) return;
    $includeHome ??= false;
    if ($includeHome) array_unshift($items, ['Home', 'index.php']);
    echo '<nav class="portal-breadcrumb" aria-label="Breadcrumb"><ol>';
    foreach ($items as $index => $item) {
        echo '<li>';
        if ($index > 0) echo '<span class="breadcrumb-separator" aria-hidden="true">/</span>';
        $label = htmlspecialchars($item[0], ENT_QUOTES, 'UTF-8');
        if ($index === count($items) - 1) echo '<span aria-current="page">' . $label . '</span>';
        elseif (!empty($item[1])) echo '<a href="' . htmlspecialchars($item[1], ENT_QUOTES, 'UTF-8') . '">' . $label . '</a>';
        else echo '<span>' . $label . '</span>';
        echo '</li>';
    }
    echo '</ol></nav>';
}
