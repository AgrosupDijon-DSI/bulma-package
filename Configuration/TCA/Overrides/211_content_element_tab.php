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
    'tx_bulmapackage_tab_item' => [
        'label' => 'bulma_package.backend:tab_item',
        'config' => [
            'type' => 'inline',
            'foreign_table' => 'tx_bulmapackage_tab_item',
            'foreign_field' => 'tt_content',
            'minitems' => '1',
            'appearance' => [
                'newRecordLinkTitle' => 'bulma_package.backend:tab_item.add',
                'useSortable' => true,
                'showSynchronizationLink' => true,
                'showAllLocalizationLink' => true,
                'showPossibleLocalizationRecords' => true,
                'expandSingle' => true,
                'enabledControls' => [
                    'localize' => true,
                ],
                'levelLinksPosition' => 'both',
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
        'label' => 'bulma_package.backend:content_element.tab',
        'description' => 'bulma_package.backend:content_element.tab.description',
        'value' => 'tab',
        'icon' => 'content-bulmapackage-tab',
        'group' => 'default',
    ],
    '
            --palette--;;headers,
            tx_bulmapackage_tab_item,
        --div--;frontend.ttc:tabs.appearance,
            --palette--;frontend.ttc:palette.frames;frames,
            --palette--;bulma_package.backend:palette.tablayout;tablayout,
            --palette--;frontend.ttc:palette.appearanceLinks;appearanceLinks,
        --div--;core.form.tabs:categories,
            categories
    ',
    [],
    'after:accordion'
);

ExtensionManagementUtility::addFieldsToPalette(
    'tt_content',
    'tablayout',
    'table_class,table_header_position'
);
