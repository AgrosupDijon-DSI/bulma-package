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
    'tx_bulmapackage_accordion_item' => [
        'label' => 'bulma_package.backend:accordion_item',
        'config' => [
            'type' => 'inline',
            'foreign_table' => 'tx_bulmapackage_accordion_item',
            'foreign_field' => 'tt_content',
            'appearance' => [
                'newRecordLinkTitle' => 'bulma_package.backend:accordion_item.add',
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
    'tx_bulmapackage_accordion_item_active' => [
        'config' => [
            'type' => 'select',
            'renderType' => 'selectSingle',
            'items' => [
                ['label' => '-', 'value' => 0],
            ],
            'foreign_table' => 'tx_bulmapackage_accordion_item',
            'foreign_table_where' => 'AND tx_bulmapackage_accordion_item.tt_content = ###THIS_UID###',
            'default' => 0,
        ],
        'exclude' => true,
        'label' => 'bulma_package.backend:field.tx_bulmapackage_accordion_item_active',
    ],
];

ExtensionManagementUtility::addTCAcolumns('tt_content', $additionalColumns);

ExtensionManagementUtility::addRecordType(
    [
        'label' => 'bulma_package.backend:content_element.accordion',
        'description' => 'bulma_package.backend:content_element.accordion.description',
        'value' => 'accordion',
        'icon' => 'content-bulmapackage-accordion',
        'group' => 'default',
    ],
    '
            --palette--;;headers,
            tx_bulmapackage_accordion_item,
            tx_bulmapackage_accordion_item_active,
        --div--;frontend.ttc:tabs.appearance,
            --palette--;frontend.ttc:palette.frames;frames,
            --palette--;frontend.ttc:palette.appearanceLinks;appearanceLinks,
        --div--;core.form.tabs:categories,
            categories,
    ',
    [],
    'after:video'
);
