<?php

return [
    /*
    | Extra variant classes merged over built-in defaults.
    | Example: 'button' => ['variants' => ['brand' => 'bg-blue-600 text-white'], 'sizes' => ['xl' => 'h-12 px-6']],
    */
    'button' => ['variants' => [], 'sizes' => []],
    'badge' => ['variants' => []],
    'alert' => ['variants' => []],
    'toggle' => ['variants' => [], 'sizes' => []],
    'icon' => [
        'prefix' => 'lucide',
    ],

    /*
    | Дополнительные группы классов для tailwind-merge (формат tailwind-merge).
    | Пример: 'class_groups' => ['my-size' => [['my-size' => ['sm', 'lg']]]],
    */
    'class_groups' => [],
];
