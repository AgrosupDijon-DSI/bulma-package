<?php

/*
 * This file is part of the package agrosup-dijon/bulma-package.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace AgrosupDijon\BulmaPackage\ViewHelpers;

use TYPO3\CMS\Extbase\Utility\LocalizationUtility;
use TYPO3Fluid\Fluid\Core\ViewHelper\AbstractViewHelper;

/**
 * FirstIframeViewHelper
 */
class FirstIframeViewHelper extends AbstractViewHelper
{
    /**
     * @var bool
     */
    protected $escapeChildren = false;

    /**
     * @var bool
     */
    protected $escapeOutput = false;

    private const ALLOWED_ATTRIBUTES = [
        'src',
        'title',
        'allow',
        'allowfullscreen',
        'loading',
        'referrerpolicy',
        'name',
        'sandbox',
    ];

    public function initializeArguments(): void
    {
        parent::initializeArguments();
        $this->registerArgument('serviceName', 'string', 'Name of service, for usage with Consent Manager');
    }

    public function render(): string|false
    {
        if (trim($this->renderChildren()) === '') {
            return false;
        }

        $dom = new \DOMDocument();
        try {
            $dom->loadHTML(
                '<meta charset="UTF-8">' . $this->renderChildren(),
                LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING
            );
        } catch (\Exception $e) {
            $headerLabel = LocalizationUtility::translate('tt_content.iframe.invalidHtml', 'BulmaPackage');
            $errorMessage = '';

            if ($error = libxml_get_last_error()) {
                $errorMessage = '<div class="message-body">' . LocalizationUtility::translate('tt_content.iframe.error', 'BulmaPackage') . '<strong>' . $error->message . '</strong></div>';
            }
            $bulmaMessage = <<<EOD
<div class="message is-danger">
    <div class="message-header">$headerLabel</div>
    $errorMessage
</div>
EOD;
            return $bulmaMessage;
        }

        // Retrieving only 1st iframe found
        $iframe = $dom->getElementsByTagName('iframe')->item(0);

        if ($iframe instanceof \DOMElement) {
            // iframe without a src is useless
            $src = $this->normalizeSrc($iframe->getAttribute('src'));
            if ($src === null) {
                return false;
            }

            // Drop fallback content
            while ($iframe->firstChild !== null) {
                $iframe->removeChild($iframe->firstChild);
            }

            // Collect names first: removing attributes while iterating over them skips some of them
            $attributeNames = [];
            foreach ($iframe->attributes as $attribute) {
                $attributeNames[] = $attribute->nodeName;
            }
            foreach ($attributeNames as $name) {
                if (!in_array(strtolower($name), self::ALLOWED_ATTRIBUTES, true)) {
                    $iframe->removeAttribute($name);
                }
            }

            if (!empty($this->arguments['serviceName'])) {
                $iframe->setAttribute('data-src', $src);
                $iframe->removeAttribute('src');
                $iframe->setAttribute('data-name', $this->arguments['serviceName']);
            }

            return $iframe->C14N();
        }

        return false;
    }

    private function normalizeSrc(string $src): ?string
    {
        $src = trim($src);

        // Old embed codes use protocol-relative URLs
        if (str_starts_with($src, '//')) {
            $src = 'https:' . $src;
        }

        // https only, no whitespace/control characters (browsers ignore tabs and newlines inside
        // a scheme, e.g. "java\tscript:"), no quotes, no angle brackets, no backslashes
        if (preg_match('#^https://[^\s\x00-\x1f\x7f"\'<>\\\\]+$#i', $src) !== 1) {
            return null;
        }

        $parts = parse_url($src);
        if ($parts === false) {
            return null;
        }

        $host = strtolower((string)($parts['host'] ?? ''));
        // Reject "https://trusted.example@evil.example/" style URLs
        if ($host === '' || isset($parts['user']) || isset($parts['pass'])) {
            return null;
        }

        return $src;
    }
}
