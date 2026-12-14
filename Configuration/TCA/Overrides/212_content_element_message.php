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
    'message_class' => [
        'label' => 'bulma_package.backend:field.message_class',
        'config' => [
            'type' => 'select',
            'renderType' => 'selectSingle',
            'items' => [
                ['label' => 'bulma_package.backend:option.default', 'value' => ''],
                ['label' => 'bulma_package.backend:option.primary', 'value' => 'is-primary'],
                ['label' => 'bulma_package.backend:option.success', 'value' => 'is-success'],
                ['label' => 'bulma_package.backend:option.info', 'value' => 'is-info'],
                ['label' => 'bulma_package.backend:option.warning', 'value' => 'is-warning'],
                ['label' => 'bulma_package.backend:option.danger', 'value' => 'is-danger'],
                ['label' => 'bulma_package.backend:option.light', 'value' => 'is-light'],
                ['label' => 'bulma_package.backend:option.dark', 'value' => 'is-dark'],
            ],
        ],
    ],
];

ExtensionManagementUtility::addTCAcolumns('tt_content', $additionalColumns);

ExtensionManagementUtility::addRecordType(
    [
        'label' => 'bulma_package.backend:content_element.message',
        'description' => 'bulma_package.backend:content_element.message.description',
        'value' => 'message',
        'icon' => 'content-message',
        'group' => 'default',
    ],
    '
            --palette--;frontend.ttc:palette.general;general,
            header,
            bodytext,
            message_class,
        --div--;frontend.ttc:tabs.appearance,
            --palette--;frontend.ttc:palette.frames;frames,
            --palette--;frontend.ttc:palette.appearanceLinks;appearanceLinks,
        --div--;core.form.tabs:categories,
            categories,
    ',
    [
        'columnsOverrides' => [
            'bodytext' => [
                'label' => 'frontend.ttc:bodytext_formlabel',
                'config' => [
                    'enableRichtext' => true,
                ],
            ],
        ],
    ],
    'after:tab'
);
