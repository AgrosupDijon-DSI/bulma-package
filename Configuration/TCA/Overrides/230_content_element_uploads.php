<?php

use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;

/*
 * This file is part of the package agrosup-dijon/bulma-package.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

defined('TYPO3') or die();

/***************
 * Configure element type
 */
$GLOBALS['TCA']['tt_content']['types']['uploads'] = array_replace_recursive(
    $GLOBALS['TCA']['tt_content']['types']['uploads'],
    [
        'showitem' => '
            --div--;core.form.tabs:general,
                --palette--;;general,
                --palette--;;headers,
                --palette--;;uploads,
                --palette--;;uploadslayout,
            --div--;frontend.ttc:tabs.appearance,
                --palette--;;frames,
                --palette--;bulma_package.backend:palette.cardlayout;cardlayout,
                --palette--;;appearanceLinks,
            --div--;core.form.tabs:language,
                --palette--;;language,
            --div--;core.form.tabs:access,
                --palette--;;hidden,
                --palette--;;access,
            --div--;core.form.tabs:categories,
                categories,
            --div--;core.form.tabs:notes,
                rowDescription,
            --div--;core.form.tabs:extended,
        ',
    ]
);
ExtensionManagementUtility::addRecordType(
    [
        'label' => 'frontend.ttc:CType.uploads',
        'description' => 'frontend.ttc:CType.uploads.description',
        'value' => 'uploads',
        'icon' => 'content-special-uploads',
        'group' => 'lists',
    ],
    '
            --palette--;;headers,
            --palette--;;uploads,
            --palette--;;uploadslayout,
        --div--;frontend.ttc:tabs.appearance,
            --palette--;frontend.ttc:palette.frames;frames,
            --palette--;bulma_package.backend:palette.cardlayout;cardlayout,
            --palette--;frontend.ttc:palette.appearanceLinks;appearanceLinks,
        --div--;core.form.tabs:categories,
            categories
    ',
    [
        'columnsOverrides' => [
            'table_class' => [
                'displayCond' => 'FIELD:layout:=:3',
            ],
            'cols' => [
                'displayCond' => 'FIELD:layout:=:3',
            ],
            'table_header_position' => [
                'displayCond' => 'FIELD:layout:=:3',
            ],
        ],
    ],
    'replace:uploads'
);
