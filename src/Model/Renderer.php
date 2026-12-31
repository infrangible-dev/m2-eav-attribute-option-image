<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\EavAttributeOptionImage\Model;

use FeWeDev\Base\Variables;
use Infrangible\Core\Helper\Stores;
use Infrangible\EavAttributeOptionImage\Helper\Data;
use Infrangible\EavAttributeOptionImage\Model\ResourceModel\OptionImage;
use Magento\Framework\Escaper;

/**
 * Renders the options of a product with their images.
 */
class Renderer
{
    /**
     * @param Data $helper
     * @param OptionImage $optionImageResource
     * @param Stores $storeHelper
     * @param Escaper $escaper
     * @param Variables $variables
     */
    public function __construct(
        protected Data $helper,
        protected OptionImage $optionImageResource,
        protected Stores $storeHelper,
        protected Escaper $escaper,
        protected Variables $variables
    ) {
    }

    /**
     * Returns the HTML of options, or null if none of them has an image.
     *
     * @param array $texts text of the option in the current store by the ID of the option
     *
     * @phpstan-param array<int, string> $texts
     *
     * @return string|null
     */
    public function render(array $texts): ?string
    {
        $images = $this->optionImageResource->getImages(array_keys($texts));

        if ($images === []) {
            return null;
        }

        $html = '';
        $separator = '';

        foreach ($texts as $optionId => $text) {
            $hasImage = array_key_exists($optionId, $images);

            $html .= $separator . sprintf(
                '<span class="attribute-option">%s</span>',
                $hasImage ? $this->renderImage($images[ $optionId ], $text) : $this->escape($text)
            );

            // like Magento, a comma follows every text
            $separator = $hasImage && ! $this->helper->isShowingText() ? ' ' : ', ';
        }

        return $html;
    }

    /**
     * Returns the HTML of an option with image.
     *
     * If the text is shown, too, the image has no alternative text, so that screen readers do not read it twice.
     *
     * @param array $image
     * @param string $text
     *
     * @phpstan-param array{path: string, width: int, height: int} $image
     *
     * @return string
     */
    private function renderImage(array $image, string $text): string
    {
        $isShowingText = $this->helper->isShowingText();
        [$width, $height] = $this->getSize($image[ 'width' ], $image[ 'height' ]);

        return sprintf(
            '<img class="attribute-option-image" src="%s" alt="%s" title="%s" width="%d" height="%d" loading="lazy">%s',
            $this->escaper->escapeUrl($this->storeHelper->getMediaUrl() . $image[ 'path' ]),
            $isShowingText ? '' : $this->escaper->escapeHtmlAttr($text),
            $this->escaper->escapeHtmlAttr($text),
            $width,
            $height,
            $isShowingText ? sprintf(' <span class="attribute-option-text">%s</span>', $this->escape($text)) : ''
        );
    }

    /**
     * Returns the size of an image that is not higher than allowed.
     *
     * @param int $width
     * @param int $height
     *
     * @return array
     * @phpstan-return array{int, int}
     */
    private function getSize(int $width, int $height): array
    {
        $maximumHeight = $this->helper->getMaximumHeight();

        if ($height <= $maximumHeight) {
            return [$width, $height];
        }

        return [max(1, (int)round($width * $maximumHeight / $height)), $maximumHeight];
    }

    /**
     * Returns a text as HTML.
     *
     * @param string $text
     *
     * @return string
     */
    private function escape(string $text): string
    {
        return $this->variables->stringValueOrDefault($this->escaper->escapeHtml($text));
    }
}
