<?php

$theme = require __DIR__ . '/../default/theme.php';

$defaults = [
    'home_page_text' => '',
    'primary' => 'hsl(227, 71%, 48%)',
    'secondary' => 'hsl(221, 30%, 37%)',
    'neutral' => 'hsl(221, 27%, 86%)',
    'base' => 'hsl(225, 40%, 13%)',
    'muted' => 'hsl(221, 23%, 39%)',
    'inverted' => 'hsl(0, 0%, 100%)',
    'background' => 'hsl(220, 40%, 97%)',
    'background-secondary' => 'hsl(0, 0%, 100%)',
    'dark-primary' => 'hsl(227, 75%, 55%)',
    'dark-secondary' => 'hsl(220, 55%, 75%)',
    'dark-neutral' => 'hsl(222, 27%, 28%)',
    'dark-base' => 'hsl(220, 45%, 96%)',
    'dark-muted' => 'hsl(219, 26%, 72%)',
    'dark-inverted' => 'hsl(224, 46%, 10%)',
    'dark-background' => 'hsl(224, 40%, 10%)',
    'dark-background-secondary' => 'hsl(224, 34%, 15%)',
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
