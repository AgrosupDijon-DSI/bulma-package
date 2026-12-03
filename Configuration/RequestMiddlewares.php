<?php

use AgrosupDijon\BulmaPackage\Middleware\ThemeCustomizationMiddleware;

return [
    'frontend' => [
        'agrosup-dijon/bulma-package/theme-customization' => [
            'target' => ThemeCustomizationMiddleware::class,
            'after' => [
                'typo3/cms-frontend/page-resolver',
            ],
        ],
    ],
];
