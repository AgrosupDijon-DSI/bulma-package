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
    'tx_bulmapackage_carousel_item' => [
        'label' => 'bulma_package.backend:carousel_item',
        'config' => [
            'type' => 'inline',
            'foreign_table' => 'tx_bulmapackage_carousel_item',
            'foreign_field' => 'tt_content',
            'appearance' => [
                'newRecordLinkTitle' => 'bulma_package.backend:carousel_item.add',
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
        'label' => 'bulma_package.backend:content_element.carousel',
        'description' => 'bulma_package.backend:content_element.carousel.description',
        'value' => 'carousel',
        'icon' => 'content-bulmapackage-carousel',
        'group' => 'default',
    ],
    '
            --palette--;;headers,
            tx_bulmapackage_carousel_item,
        --div--;bulma_package.backend:carousel.options,
            pi_flexform;bulma_package.backend:advanced,
        --div--;frontend.ttc:tabs.appearance,
            --palette--;frontend.ttc:palette.frames;frames,
            --palette--;frontend.ttc:palette.appearanceLinks;appearanceLinks,
       --div--;core.form.tabs:categories,
            categories,
    ',
    [
        'columnsOverrides' => [
            'pi_flexform' => [
                'config' => [
                    'ds' => 'FILE:EXT:bulma_package/Configuration/FlexForms/Carousel.xml',
                ],
            ],
        ],
    ],
    'after:message'
);
