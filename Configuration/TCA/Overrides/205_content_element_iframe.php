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
        'label' => 'bulma_package.backend:content_element.iframe',
        'description' => 'bulma_package.backend:content_element.iframe.description',
        'value' => 'iframe',
        'icon' => 'content-bulmapackage-iframe',
        'group' => 'special',
    ],
    '
            --palette--;;general,
            header;frontend.ttc:header.ALT.html_formlabel,
            bodytext;bulma_package.backend:field.iframe_bodytext,
        --div--;frontend.ttc:tabs.appearance,
            --palette--;;frames,
            --palette--;bulma_package.backend:palette.iframelayout;iframelayout,
            --palette--;;appearanceLinks,
        --div--;core.form.tabs:categories,
            categories,
    ',
    [
        'columnsOverrides' => [
            'bodytext' => [
                'config' => [
                    'format' => 'html',
                    'renderType' => 'codeEditor',
                ],
            ],
        ],
    ],
    'after:html'
);

ExtensionManagementUtility::addFieldsToPalette(
    'tt_content',
    'iframelayout',
    'table_header_position, gallery_size, table_class'
);
