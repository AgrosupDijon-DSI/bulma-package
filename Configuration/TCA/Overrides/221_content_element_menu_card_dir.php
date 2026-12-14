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
        'label' => 'bulma_package.backend:menu.card_dir',
        'description' => 'bulma_package.backend:menu.card_dir.description',
        'value' => 'menu_card_dir',
        'icon' => 'content-bulmapackage-menu-card',
        'group' => 'menu',
    ],
    '
            --palette--;;headers,
            pages;frontend.ttc:pages.ALT.menu_formlabel,
            --palette--;;menu_dir_settings,
            readmore_label,
        --div--;frontend.ttc:tabs.appearance,
            --palette--;frontend.ttc:palette.frames;frames,
            --palette--;bulma_package.backend:palette.cardlayout;cardlayout,
            --palette--;frontend.ttc:palette.appearanceLinks;appearanceLinks,
            --div--;core.form.tabs:categories,
                categories,
    ',
    [],
    'after:menu_card_list'
);
