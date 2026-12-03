<?php

declare(strict_types=1);

namespace AgrosupDijon\BulmaPackage\Middleware;

use AgrosupDijon\BulmaPackage\Palette\ColorPalette;
use AgrosupDijon\BulmaPackage\Utility\PageLayoutUtility;
use AgrosupDijon\BulmaPackage\Utility\TypoScriptUtility;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface;
use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\Page\AssetCollector;
use TYPO3\CMS\Core\SystemResource\Publishing\SystemResourcePublisherInterface;
use TYPO3\CMS\Core\SystemResource\SystemResourceFactory;

final readonly class ThemeCustomizationMiddleware implements MiddlewareInterface
{
    public function __construct(
        private readonly AssetCollector $assetCollector,
        private readonly SystemResourceFactory $systemResourceFactory,
        private readonly SystemResourcePublisherInterface $resourcePublisher,
        private readonly ConnectionPool $connectionPool
    ) {
    }

    public function process(
        ServerRequestInterface $request,
        RequestHandlerInterface $handler
    ): ResponseInterface {

        $layoutUid = $this->getPageLayout($request);

        if ($layoutUid > 0) {
            if ($layoutUid < PageLayoutUtility::CUSTOM_LAYOUT_THRESHOLD) {
                // Fetch customization from typoscript constants and load matching css
                $this->addLayoutStaticStylesheet($request, $layoutUid);
            } else {
                $this->addLayoutInlineStyle($request, intdiv($layoutUid, PageLayoutUtility::CUSTOM_LAYOUT_THRESHOLD));
            }
        }

        return $handler->handle($request);
    }

    protected function getPageLayout(ServerRequestInterface $request): int
    {
        $rootLine = $request->getAttribute('frontend.page.information')?->getRootLine() ?? [];
        foreach ($rootLine as $rootLinePage) {
            if (!empty($rootLinePage['layout'])) {
                return (int)$rootLinePage['layout'];
            }
        }
        return 0;
    }

    /**
     * Look for layout matching stylesheet path in Typoscript constants
     * Format: plugin.bulma_package.layout.1 = EXT:my_ext/path/to/stylesheet.css
     *
     */
    protected function addLayoutStaticStylesheet(ServerRequestInterface $request, int $layoutUid): void
    {
        $constants = TypoScriptUtility::getConstantsByPrefix($request, 'plugin.bulma_package.layout');

        if ($path = $constants[$layoutUid] ?? '') {
            $this->assetCollector->addStyleSheet(
                'theme-customization-' . $layoutUid,
                $path,
                [],
                ['priority' => false]
            );
        }
    }

    protected function addLayoutInlineStyle(ServerRequestInterface $request, int $layoutUid): void
    {
        // Fetch customization from database
        $palette = $this->getColorPaletteFromDatabase($layoutUid);

        $style = '';
        if (
            $palette
            && $variables = $palette->collectVariables()
        ) {
            $baseCustomizationCss = $this->systemResourceFactory->createPublicResource('EXT:asd_cem/Resources/Public/Css/Customization/customization.css');
            $declarations = [
                '@import "' . (string)$this->resourcePublisher->generateUri($baseCustomizationCss, $request) . '";',
                ':root {',
                ...$variables,
                '}'
            ];
            $style = implode("\n", $declarations);
        }

        if ($style) {
            $this->assetCollector->addInlineStyleSheet(
                'theme-customization-' . $layoutUid,
                $style,
                [],
                ['priority' => false]
            );
        }
    }

    protected function getColorPaletteFromDatabase(int $layoutUid): ?ColorPalette
    {
        $palette = [];
        $result = $this->connectionPool
            ->getConnectionForTable('tx_bulmapackage_custom_color')
            ->select(
                ['*'],
                'tx_bulmapackage_custom_color',
                ['uid' => $layoutUid]
            )
            ->fetchAssociative();
        if (!empty($result)) {
            $prefix = 'var_';
            // Get rid of fields that aren't variables
            foreach ($result as $key => $value) {
                if (str_starts_with($key, $prefix)   && !empty($value)) {
                    $variableName = substr($key, strlen($prefix));
                    $palette[$variableName] = $value;
                }
            }
        }

        return $palette ? ColorPalette::fromRecord($palette) : null;
    }
}
