<?php

return [
    /*
    |--------------------------------------------------------------------------
    | View Path
    |--------------------------------------------------------------------------
    |
    | This is the default path where generated views will be saved.
    |
    */
    'view_path' => resource_path('views'),

    /*
    |--------------------------------------------------------------------------
    | Controller Path
    |--------------------------------------------------------------------------
    |
    | This is the default path where generated controllers will be saved.
    |
    */
    'controller_path' => app_path('Http/Controllers'),

    /*
    |--------------------------------------------------------------------------
    | Route Path
    |--------------------------------------------------------------------------
    |
    | This is the default path where generated routes will be appended.
    |
    */
    'route_path' => base_path('routes/web.php'),

    /*
    |--------------------------------------------------------------------------
    | Theme Settings
    |--------------------------------------------------------------------------
    |
    | Configuration for the Vuexy theme integration.
    |
    */
    'theme' => [
        'layout' => 'vertical', // vertical or horizontal
        'theme' => 'light', // light, dark, semi-dark, bordered
        'skin' => 'default', // default, bordered, semi-dark
        'menu' => 'collapsed', // expanded or collapsed
        'style' => 'vuexy', // vuexy or custom
    ],

    /*
    |--------------------------------------------------------------------------
    | Access Control
    |--------------------------------------------------------------------------
    |
    | Define access control settings for the UI builder.
    |
    */
    'auth' => [
        'enabled' => true,
        'middleware' => ['web', 'auth'],
        'restricted_to' => ['admin', 'developer'],
    ],

    /*
    |--------------------------------------------------------------------------
    | Component Settings
    |--------------------------------------------------------------------------
    |
    | Configure available components and their default properties.
    |
    */
    'components' => [
        'enabled' => [
            'row',
            'card',
            'form',
            'input',
            'select',
            'textarea',
            'button',
            'table',
            'chart',
            'alert',
            'modal'
        ],
        'defaults' => [
            'card' => [
                'header' => true,
                'footer' => false,
            ],
            'form' => [
                'method' => 'POST',
                'csrf' => true,
            ],
        ],
    ],
];
