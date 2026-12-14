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
    'tx_bulmapackage_sharing_services' => $GLOBALS['TCA']['tx_bulmapackage_settings']['columns']['sharing_services'],
    'tx_bulmapackage_sharing_services_label' => [
        'exclude' => true,
        'label' => 'bulma_package.backend:field.tx_bulmapackage_sharing_services_label',
        'config' => [
            'type' => 'input',
            'nullable' => true,
            'default' => null,
            'eval' => 'trim',
            'size' => 50,
            'max' => 255,
            'placeholder' => 'bulma_package.messages:social_media_buttons.shareon.share',
        ],
    ],
];

ExtensionManagementUtility::addTCAcolumns('tt_content', $additionalColumns);

ExtensionManagementUtility::addRecordType(
    [
        'label' => 'bulma_package.backend:content_element.sharing_buttons',
        'description' => 'bulma_package.backend:content_element.sharing_buttons.description',
        'value' => 'sharing_buttons',
        'icon' => 'actions-share-alt',
        'group' => 'plugins',
    ],
    '
            --palette--;;headers,
            tx_bulmapackage_sharing_services,
            tx_bulmapackage_sharing_services_label,
        --div--;frontend.ttc:tabs.appearance,
            --palette--;frontend.ttc:palette.frames;frames,
            --palette--;bulma_package.backend:palette.sharingbuttonslayout;sharingbuttonslayout,
            --palette--;frontend.ttc:palette.appearanceLinks;appearanceLinks,
        --div--;core.form.tabs:categories,
            categories
    ',
    [
        'columnsOverrides' => [
            'tx_bulmapackage_sharing_services' => [
                'description' => '',
                'config' => [
                    'minitems' => 1,
                ],
            ],
        ],
    ],
);

ExtensionManagementUtility::addFieldsToPalette(
    'tt_content',
    'sharingbuttonslayout',
    'table_header_position'
);
