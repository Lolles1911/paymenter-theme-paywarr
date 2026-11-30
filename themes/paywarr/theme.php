<?php

$theme = require __DIR__ . '/../default/theme.php';

$defaults = [
    'home_page_text' => '',
    'primary' => 'hsl(229, 78%, 44%)',
    'secondary' => 'hsl(226, 32%, 32%)',
    'neutral' => 'hsl(34, 23%, 78%)',
    'base' => 'hsl(224, 41%, 13%)',
    'muted' => 'hsl(222, 16%, 37%)',
    'inverted' => 'hsl(0, 0%, 100%)',
    'background' => 'hsl(42, 55%, 95%)',
    'background-secondary' => 'hsl(43, 72%, 99%)',
    'dark-primary' => 'hsl(221, 100%, 79%)',
    'dark-secondary' => 'hsl(221, 72%, 84%)',
    'dark-neutral' => 'hsl(222, 20%, 32%)',
    'dark-base' => 'hsl(43, 64%, 95%)',
    'dark-muted' => 'hsl(221, 23%, 75%)',
    'dark-inverted' => 'hsl(224, 37%, 12%)',
    'dark-background' => 'hsl(225, 32%, 11%)',
    'dark-background-secondary' => 'hsl(224, 28%, 16%)',
];

foreach ($theme['settings'] as &$setting) {
    $setting['default'] = $defaults[$setting['name']] ?? $setting['default'];
}
unset($setting);

return array_replace($theme, [
    'name' => 'Paywarr',
    'author' => 'Paywarr',
    'url' => '',
]);
