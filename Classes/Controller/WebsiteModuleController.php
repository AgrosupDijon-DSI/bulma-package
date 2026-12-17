<?php

declare(strict_types=1);

/*
 * This file is part of the package agrosup-dijon/bulma-package.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace AgrosupDijon\BulmaPackage\Controller;

use Doctrine\DBAL\Exception;
use Psr\Http\Message\ResponseInterface;
use TYPO3\CMS\Backend\Attribute\AsController;
use TYPO3\CMS\Backend\Routing\UriBuilder;
use TYPO3\CMS\Backend\Template\Components\ButtonBar;
use TYPO3\CMS\Backend\Template\Components\ComponentFactory;
use TYPO3\CMS\Backend\Template\ModuleTemplate;
use TYPO3\CMS\Backend\Template\ModuleTemplateFactory;
use TYPO3\CMS\Backend\Utility\BackendUtility;
use TYPO3\CMS\Core\Authentication\BackendUserAuthentication;
use TYPO3\CMS\Core\Configuration\ExtensionConfiguration;
use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\Database\Query\Restriction\HiddenRestriction;
use TYPO3\CMS\Core\Database\Query\Restriction\WorkspaceRestriction;
use TYPO3\CMS\Core\Imaging\IconFactory;
use TYPO3\CMS\Core\Imaging\IconSize;
use TYPO3\CMS\Core\Localization\LanguageService;
use TYPO3\CMS\Core\Site\SiteFinder;
use TYPO3\CMS\Core\Type\Bitmask\Permission;
use TYPO3\CMS\Core\Type\ContextualFeedbackSeverity;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Extbase\Mvc\Controller\ActionController;

#[AsController]
class WebsiteModuleController extends ActionController
{
    private const MODULE_ROUTE = 'system_BulmaPackageWebsitesettings';

    protected ModuleTemplate $moduleTemplate;

    public function __construct(
        protected readonly SiteFinder $siteFinder,
        protected readonly ModuleTemplateFactory $moduleTemplateFactory,
        protected readonly UriBuilder $backendUriBuilder,
        protected readonly IconFactory $iconFactory,
        private readonly ConnectionPool $connectionPool,
        private readonly ComponentFactory $componentFactory,
        private readonly ExtensionConfiguration $extensionConfiguration
    ) {
    }

    public function initializeAction(): void
    {
        $this->moduleTemplate = $this->moduleTemplateFactory->create($this->request);
        $this->moduleTemplate->setTitle($this->getLanguageService()->sL('bulma_package.modules.website:title'));
    }

    /**
     * Display administration interface
     * @throws Exception
     */
    public function overviewAction(): ResponseInterface
    {
        $allSites = $this->siteFinder->getAllSites(false);

        $languages = [];
        foreach ($allSites as $site) {
            foreach ($site->getAllLanguages() as $language) {
                $languages[$language->getLanguageId()] = $language;
            }
        }
        $pages = $this->getAllSitePages($languages);

        $this->getBulmaPackageSettings($pages);

        $this->moduleTemplate->assignMultiple([
            'pages' => $pages,
            'languages' => $languages,
        ]);

        $this->addMainMenu('overview');
        $this->configureCommonDocHeader('overview', $this->getLanguageService()->sL('bulma_package.websitemodule:overview.title'));

        return $this->moduleTemplate->renderResponse('WebsiteModule/Overview');
    }

    public function addMainMenu(string $currentAction): void
    {
        $this->uriBuilder->setRequest($this->request);
        $menu = $this->componentFactory->createMenu();
        $menu->setIdentifier('BulmaPackageWebsiteModuleMenu');
        $menu->addMenuItem(
            $this->componentFactory->createMenuItem()
                ->setTitle($this->getLanguageService()->sL('bulma_package.websitemodule:overview.title'))
                ->setHref($this->uriBuilder->uriFor('overview'))
                ->setActive($currentAction === 'overview')
        );

        if ($this->isTableAccessible('tx_bulmapackage_custom_color', 'disableCustomColorsAction')) {
            $menu->addMenuItem(
                $this->componentFactory->createMenuItem()
                    ->setTitle($this->getLanguageService()->sL('bulma_package.websitemodule:customColors.title'))
                    ->setHref($this->uriBuilder->uriFor('customColors'))
                    ->setActive($currentAction === 'customColors')
            );
        }

        if ($this->isTableAccessible('tx_bulmapackage_meta_tags', 'disableMetaTagsAction')) {
            $menu->addMenuItem(
                $this->componentFactory->createMenuItem()
                    ->setTitle($this->getLanguageService()->sL('bulma_package.websitemodule:metaTags.title'))
                    ->setHref($this->uriBuilder->uriFor('metaTags'))
                    ->setActive($currentAction === 'metaTags')
            );
        }

        $this->moduleTemplate->getDocHeaderComponent()->getMenuRegistry()->addMenu($menu);
    }

    protected function configureCommonDocHeader(string $currentAction, string $shortcutDisplayName): void
    {
        $buttonBar = $this->moduleTemplate->getDocHeaderComponent()->getButtonBar();
        $reloadButton = $this->componentFactory->createLinkButton()
            ->setHref((string)$this->backendUriBuilder->buildUriFromRoute(
                self::MODULE_ROUTE,
                ['action' => $currentAction]
            ))
            ->setTitle($this->getLanguageService()->sL('core.core:labels.reload'))
            ->setIcon($this->iconFactory->getIcon('actions-refresh', IconSize::SMALL));
        $buttonBar->addButton($reloadButton, ButtonBar::BUTTON_POSITION_RIGHT);

        $shortcutButton = $this->componentFactory->createShortcutButton()
            ->setRouteIdentifier(self::MODULE_ROUTE)
            ->setArguments(['action' => $currentAction])
            ->setDisplayName($shortcutDisplayName);
        $buttonBar->addButton($shortcutButton, ButtonBar::BUTTON_POSITION_RIGHT);
    }

    /**
     * Display tx_bulmapackage_custom_color
     * @throws Exception
     */
    public function customColorsAction(): ResponseInterface
    {
        if (!$this->isTableAccessible('tx_bulmapsackage_custom_color', 'disableCustomColorsAction')) {
            return $this->accessDeniedResponse();
        }

        $records = $this->fetchRecords('tx_bulmapackage_custom_color');
        $this->moduleTemplate->assign('customColors', $records);

        $this->addMainMenu('customColors');
        $this->configureCommonDocHeader('customColors', $this->getLanguageService()->sL('bulma_package.websitemodule:customColors.title'));
        $this->configureRecordCreateDocHeader(
            'tx_bulmapackage_custom_color',
            'customColors',
            'bulma_package.websitemodule:customColors.color.create'
        );

        return $this->moduleTemplate->renderResponse('WebsiteModule/CustomColors');
    }

    /**
     * Display tx_bulmapackage_meta_tags
     * @throws Exception
     */
    public function metaTagsAction(): ResponseInterface
    {
        if (!$this->isTableAccessible('tx_bulmapackage_meta_tags', 'disableMetaTagsAction')) {
            return $this->accessDeniedResponse();
        }

        $records = $this->fetchRecords('tx_bulmapackage_meta_tags');
        $this->moduleTemplate->assign('metaTags', $records);

        $this->addMainMenu('metaTags');
        $this->configureCommonDocHeader('metaTags', $this->getLanguageService()->sL('bulma_package.websitemodule:metaTags.title'));
        $this->configureRecordCreateDocHeader(
            'tx_bulmapackage_meta_tags',
            'metaTags',
            'bulma_package.websitemodule:metaTags.meta.create'
        );

        return $this->moduleTemplate->renderResponse('WebsiteModule/MetaTags');
    }

    protected function configureRecordCreateDocHeader(string $table, string $returnAction, string $labelKey): void
    {
        $buttonBar = $this->moduleTemplate->getDocHeaderComponent()->getButtonBar();
        $returnUrl = (string)$this->backendUriBuilder->buildUriFromRoute(
            self::MODULE_ROUTE,
            ['action' => $returnAction]
        );

        $addButton = $this->componentFactory->createLinkButton()
            ->setIcon($this->iconFactory->getIcon('actions-plus', IconSize::SMALL))
            ->setTitle($this->getLanguageService()->sL($labelKey))
            ->setShowLabelText(true)
            ->setHref((string)$this->backendUriBuilder->buildUriFromRoute('record_edit', [
                'edit' => [$table => [0 => 'new']],
                'returnUrl' => $returnUrl,
            ]));
        $buttonBar->addButton($addButton);
    }

    /**
     * @return array<int, array<string, mixed>>
     * @throws Exception
     */
    protected function fetchRecords(string $table): array
    {
        $queryBuilder = $this->connectionPool->getQueryBuilderForTable($table);
        $queryBuilder->getRestrictions()->removeByType(HiddenRestriction::class);
        $queryBuilder->getRestrictions()->add(GeneralUtility::makeInstance(WorkspaceRestriction::class, 0));

        return $queryBuilder
            ->select('*')
            ->from($table)
            ->executeQuery()
            ->fetchAllAssociative();
    }

    /**
     * Returns a list of tx_bulmapackage_settings entries
     * @throws Exception
     */
    protected function getBulmaPackageSettings(array &$pages): void
    {
        if (!$this->getBackendUser()->check('tables_select', 'tx_bulmapackage_settings')) {
            return;
        }

        $queryBuilder = $this->connectionPool->getQueryBuilderForTable('tx_bulmapackage_settings');
        $result = $queryBuilder
            ->select('uid', 'pid', 'sys_language_uid')
            ->from('tx_bulmapackage_settings')
            ->executeQuery();

        while ($row = $result->fetchAssociative()) {
            $pid = (int)$row['pid'];
            // Ignore settings of pages the user is not allowed to see (not listed in $pages)
            if (!isset($pages[$pid])) {
                continue;
            }
            $pages[$pid]['bulmaSettings'][$row['sys_language_uid']] = $row;
        }
    }

    /**
     * Returns a list of pages that have 'is_siteroot' set, or 'module' = "tx_bulmapackage_settings"
     *
     * @param array $languages
     * @return array
     * @throws Exception
     */
    protected function getAllSitePages(array $languages): array
    {
        $backendUser = $this->getBackendUser();
        $queryBuilder = $this->connectionPool->getQueryBuilderForTable('pages');
        $queryBuilder->getRestrictions()->removeByType(HiddenRestriction::class);
        $queryBuilder->getRestrictions()->add(GeneralUtility::makeInstance(WorkspaceRestriction::class, 0));
        $statement = $queryBuilder
            ->select('*')
            ->from('pages')
            ->where(
                $queryBuilder->expr()->or(
                    $queryBuilder->expr()->eq('is_siteroot', 1),
                    $queryBuilder->expr()->eq(
                        'module',
                        $queryBuilder->createNamedParameter('tx_bulmapackage_settings')
                    )
                ),
                // Only pages the current backend user is allowed to see (always true for admins)
                $backendUser->getPagePermsClause(Permission::PAGE_SHOW)
            )
            // Ensure default language records (sys_language_uid = 0) are processed before translations
            ->orderBy('sys_language_uid', 'ASC')
            ->addOrderBy('pid', 'ASC')
            ->addOrderBy('sorting', 'ASC')
            ->executeQuery();

        $pages = [];
        while ($row = $statement->fetchAssociative()) {
            // Page permissions do not cover web mounts
            if (!$backendUser->isAdmin() && !$backendUser->isInWebMount((int)$row['uid'])) {
                continue;
            }

            $languageUid = (int)$row['sys_language_uid'];
            if ($languageUid === 0) {
                // The permission columns are needed to check access to each ancestor
                $row['rootline'] = BackendUtility::BEgetRootLine(
                    (int)$row['uid'],
                    '',
                    false,
                    ['perms_userid', 'perms_groupid', 'perms_user', 'perms_group', 'perms_everybody']
                );
                array_pop($row['rootline']);
                $row['rootline'] = array_reverse($row['rootline']);
                // Do not reveal the titles of ancestors the user cannot see
                $row['rootline'] = array_values(array_filter(
                    $row['rootline'],
                    static fn (array $page): bool => $backendUser->doesUserHaveAccess($page, Permission::PAGE_SHOW)
                ));
                $i = 0;
                foreach ($row['rootline'] as &$record) {
                    $record['margin'] = $i++ * 20;
                }
                unset($record);
                $row['bulmaSettings'][0] = false;
                $pages[(int)$row['uid']] = $row;
            } elseif (isset($languages[$languageUid])) {
                $parentUid = (int)$row['l10n_parent'];
                if (isset($pages[$parentUid])) {
                    $pages[$parentUid]['bulmaSettings'][$languageUid] = false;
                }
            }
        }

        return $pages;
    }

    /**
     * A table is usable if the action is not disabled in the extension configuration
     * and if the backend user is allowed to read the table.
     */
    protected function isTableAccessible(string $table, string $disableConfigKey): bool
    {
        try {
            $configuration = $this->extensionConfiguration->get('bulma_package');
        } catch (\Exception) {
            $configuration = [];
        }

        if (!empty($configuration[$disableConfigKey])) {
            return false;
        }

        return $this->getBackendUser()->check('tables_select', $table);
    }

    protected function accessDeniedResponse(): ResponseInterface
    {
        $this->moduleTemplate->addFlashMessage(
            '',
            $this->getLanguageService()->sL('beuser.mod_permission:A_Denied'),
            ContextualFeedbackSeverity::ERROR
        );
        return $this->moduleTemplate
            ->renderResponse('WebsiteModule/Empty')
            ->withStatus(403);
        ;
    }

    protected function getBackendUser(): BackendUserAuthentication
    {
        return $GLOBALS['BE_USER'];
    }

    protected function getLanguageService(): LanguageService
    {
        return $GLOBALS['LANG'];
    }
}
