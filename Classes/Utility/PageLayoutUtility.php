<?php

/*
 * This file is part of the package agrosup-dijon/bulma-package.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace AgrosupDijon\BulmaPackage\Utility;

use Doctrine\DBAL\Driver\Exception;
use TYPO3\CMS\Core\Database\ConnectionPool;

/**
 * PageLayoutUtility
 */
class PageLayoutUtility
{
    public const CUSTOM_LAYOUT_THRESHOLD = 100;

    public function __construct(
        private readonly ConnectionPool $connectionPool
    ) {
    }

    /**
     * @param array $parameters
     * @throws Exception
     */
    public function addLayoutItems(array $parameters): void
    {
        $resultRows = $this->connectionPool
            ->getConnectionForTable('tx_bulmapackage_custom_color')
            ->select(
                ['uid', 'label'],
                'tx_bulmapackage_custom_color'
            )
            ->fetchAllAssociative();

        if (!empty($resultRows)) {
            $parameters['items'][] = ['bulma_package.backend:tx_bulmapackage_custom_color.layout_category', '--div--'];
        }

        foreach ($resultRows as $row) {
            // Multiply uid by CUSTOM_LAYOUT_THRESHOLD to differenciate from "normal" items
            $parameters['items'][] = [$row['label'], $row['uid'] * self::CUSTOM_LAYOUT_THRESHOLD];
        }
    }
}
