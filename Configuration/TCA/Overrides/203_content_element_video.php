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
        'label' => 'bulma_package.backend:content_element.video',
        'description' => 'bulma_package.backend:content_element.video.description',
        'value' => 'video',
        'icon' => 'mimetypes-x-content-multimedia',
        'group' => 'default',
    ],
    '
            --palette--;;headers,
        --div--;frontend.ttc:tabs.media,
            assets,
            file_folder,
            filelink_sorting,
            --palette--;frontend.database:tt_content.palette.mediaAdjustments;mediaAdjustments,
            --palette--;frontend.database:tt_content.palette.gallerySettings;gallerySettings,
            --palette--;frontend.ttc:palette.imagelinks;imagelinks,
        --div--;frontend.ttc:tabs.appearance,
            --palette--;frontend.ttc:palette.frames;frames,
            --palette--;frontend.ttc:palette.appearanceLinks;appearanceLinks,
            --div--;core.form.tabs:categories,
                categories,
    ',
    [
        'columnsOverrides' => [
            'assets' => [
                'config' => [
                    'filter' => [
                        0 => [
                            'parameters' => [
                                'allowedFileExtensions' => 'youtube, vimeo',
                            ],
                        ],
                    ],
                    'overrideChildTca' => [
                        'columns' => [
                            'uid_local' => [
                                'config' => [
                                    'appearance' => [
                                        'elementBrowserAllowed' => 'youtube, vimeo',
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ],
    ],
    'after:textmedia'
);
