<?php

$theme = require __DIR__ . '/../default/theme.php';

$defaults = [
    'home_page_text' => '',
    'primary' => 'hsl(28, 79%, 32%)',
    'secondary' => 'hsl(305, 28%, 35%)',
    'neutral' => 'hsl(32, 32%, 84%)',
    'base' => 'hsl(285, 27%, 14%)',
    'muted' => 'hsl(285, 15%, 35%)',
    'inverted' => 'hsl(0, 0%, 100%)',
    'background' => 'hsl(38, 50%, 96%)',
    'background-secondary' => 'hsl(37, 60%, 99%)',
    'dark-primary' => 'hsl(37, 100%, 75%)',
    'dark-secondary' => 'hsl(40, 92%, 82%)',
    'dark-neutral' => 'hsl(285, 21%, 29%)',
    'dark-base' => 'hsl(35, 55%, 95%)',
    'dark-muted' => 'hsl(290, 17%, 74%)',
    'dark-inverted' => 'hsl(285, 28%, 11%)',
    'dark-background' => 'hsl(256, 30%, 7%)',
    'dark-background-secondary' => 'hsl(276, 27%, 13%)',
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
