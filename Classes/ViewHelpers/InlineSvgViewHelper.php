<?php

declare(strict_types=1);

/*
 * This file is part of the package agrosup-dijon/bulma-package.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace AgrosupDijon\BulmaPackage\ViewHelpers;

use TYPO3\CMS\Core\Resource\Exception\ResourceDoesNotExistException;
use TYPO3\CMS\Core\Resource\Security\SvgSanitizer;
use TYPO3\CMS\Extbase\Service\ImageService;
use TYPO3Fluid\Fluid\Core\ViewHelper\AbstractViewHelper;

/**
 * InlineSvgViewHelper
 */
class InlineSvgViewHelper extends AbstractViewHelper
{
    /**
     * @var bool
     */
    protected $escapeOutput = false;

    public function __construct(
        private readonly ImageService $imageService,
        private readonly SvgSanitizer $svgSanitizer,
    ) {
    }

    /**
     * Initialize arguments.
     *
     * @throws \TYPO3Fluid\Fluid\Core\ViewHelper\Exception
     */
    public function initializeArguments(): void
    {
        parent::initializeArguments();
        $this->registerArgument('image', 'object', 'a FAL object');
        $this->registerArgument('src', 'string', 'a path to a file');
        $this->registerArgument('class', 'string', 'Css class for the svg');
        $this->registerArgument('width', 'string', 'Width of the svg.', false);
        $this->registerArgument('height', 'string', 'Height of the svg.', false);
    }

    public function render(): string
    {
        $src = (string)$this->arguments['src'];
        $image = $this->arguments['image'];

        if (($src === '' && $image === null) || ($src !== '' && $image !== null)) {
            throw new \Exception('You must either specify a string src or a File object.', 1530601100);
        }

        try {
            $processedImage = $this->imageService->getImage($src, $image, false);
            if ($processedImage->getProperty('extension') !== 'svg') {
                return '';
            }

            $rawSvgContent = $processedImage->getContents();
            if (trim($rawSvgContent) === '') {
                return '';
            }

            $sanitizedSvg = $this->svgSanitizer->sanitizeContent($rawSvgContent);
            if ($sanitizedSvg === '') {
                return '';
            }

            $dom = new \DOMDocument();
            if (!$dom->loadXML($sanitizedSvg, LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING)) {
                return '';
            }

            $svgElement = $dom->documentElement;
            if (!$svgElement instanceof \DOMElement || strtolower($svgElement->tagName) !== 'svg') {
                return '';
            }

            // Override attributes
            $class = trim((string)$this->arguments['class']);
            if ($class !== '' && preg_match('/^[a-zA-Z0-9_\-\s]+$/', $class)) {
                $svgElement->setAttribute('class', $class);
            }
            $width = (int)$this->arguments['width'];
            if ($width > 0) {
                $svgElement->setAttribute('width', (string)$width);
            }
            $height = (int)$this->arguments['height'];
            if ($height > 0) {
                $svgElement->setAttribute('height', (string)$height);
            }

            return (string)$dom->saveXML($svgElement);
        } catch (ResourceDoesNotExistException $e) {
            // thrown if file does not exist
            throw new \Exception($e->getMessage(), 1530601100, $e);
        } catch (\UnexpectedValueException $e) {
            // thrown if a file has been replaced with a folder
            throw new \Exception($e->getMessage(), 1530601101, $e);
        } catch (\RuntimeException $e) {
            // RuntimeException thrown if a file is outside of a storage
            throw new \Exception($e->getMessage(), 1530601102, $e);
        } catch (\InvalidArgumentException $e) {
            // thrown if file storage does not exist
            throw new \Exception($e->getMessage(), 1530601103, $e);
        }
    }
}
