<?php

use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;

/*
 * This file is part of the package agrosup-dijon/bulma-package.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

defined('TYPO3') or die();

$additionalColumns = [
    'tx_bulmapackage_thumbnail_group_item' => [
        'label' => 'bulma_package.backend:thumbnail_group_item',
        'config' => [
            'type' => 'inline',
            'foreign_table' => 'tx_bulmapackage_thumbnail_group_item',
            'foreign_field' => 'tt_content',
            'appearance' => [
                'newRecordLinkTitle' => 'bulma_package.backend:thumbnail_group_item.add',
                'useSortable' => true,
                'showSynchronizationLink' => true,
                'showAllLocalizationLink' => true,
                'showPossibleLocalizationRecords' => true,
                'expandSingle' => true,
                'enabledControls' => [
                    'localize' => true,
                ],
            ],
            'behaviour' => [
                'mode' => 'select',
            ],
        ],
    ],
];

ExtensionManagementUtility::addTCAcolumns('tt_content', $additionalColumns);

ExtensionManagementUtility::addRecordType(
    [
        'label' => 'bulma_package.backend:content_element.thumbnail_group',
        'description' => 'bulma_package.backend:content_element.thumbnail_group.description',
        'value' => 'thumbnail_group',
        'icon' => 'content-menu-thumbnail',
        'group' => 'default',
    ],
    '
            --palette--;;headers,
            tx_bulmapackage_thumbnail_group_item,
        --div--;frontend.ttc:tabs.appearance,
            --palette--;frontend.ttc:palette.frames;frames,
            --palette--;bulma_package.backend:palette.thumbnaillayout;thumbnaillayout,
            --palette--;frontend.ttc:palette.appearanceLinks;appearanceLinks,
        --div--;core.form.tabs:categories,
            categories
    ',
    [],
    'after:icon_group'
);
