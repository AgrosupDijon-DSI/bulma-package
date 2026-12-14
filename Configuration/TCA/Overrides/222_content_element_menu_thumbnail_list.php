<?php

use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;

/*
 * This file is part of the package agrosup-dijon/bulma-package.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

defined('TYPO3') or die();

ExtensionManagementUtility::addRecordType(
    [
        'label' => 'bulma_package.backend:menu.thumbnail_list',
        'description' => 'bulma_package.backend:menu.thumbnail_list.description',
        'value' => 'menu_thumbnail_list',
        'icon' => 'content-menu-thumbnail',
        'group' => 'menu',
    ],
    '
            --palette--;;headers,
            pages;frontend.ttc:pages.ALT.menu_formlabel,
            image;bulma_package.backend:field.default_thumbnail,
        --div--;frontend.ttc:tabs.appearance,
            --palette--;frontend.ttc:palette.frames;frames,
            --palette--;bulma_package.backend:palette.thumbnaillayout;thumbnaillayout,
            --palette--;frontend.ttc:palette.appearanceLinks;appearanceLinks,
        --div--;core.form.tabs:categories,
                categories,
    ',
    [
        'columnsOverrides' => [
            'image' => [
                'config' => [
                    'maxitems' => 1,
                ],
            ],
        ],
    ],
    'after:menu_card_dir'
);

ExtensionManagementUtility::addFieldsToPalette(
    'tt_content',
    'thumbnaillayout',
    'cols,table_class'
);
