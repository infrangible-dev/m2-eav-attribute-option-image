<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\EavAttributeOptionImage\Plugin\Catalog\Helper;

use FeWeDev\Base\Variables;
use Infrangible\EavAttributeOptionImage\Model\Renderer;
use Magento\Catalog\Model\Product;
use Magento\Eav\Model\Config;
use Magento\Eav\Model\Entity\Attribute\Source\Table;
use Magento\Framework\Exception\LocalizedException;

/**
 * Adds the images to the values of attributes, for example in the tab "More Information" of the product page.
 */
class Output
{
    /**
     * @param Config $eavConfig
     * @param Renderer $renderer
     * @param Variables $variables
     */
    public function __construct(
        protected Config $eavConfig,
        protected Renderer $renderer,
        protected Variables $variables
    ) {
    }

    /**
     * Replaces the text of options that have an image.
     *
     * @param \Magento\Catalog\Helper\Output $subject
     * @param mixed $result HTML of the value
     * @param mixed $product
     * @param mixed $attributeHtml
     * @param mixed $attributeName
     *
     * @return mixed
     * @noinspection PhpUnusedParameterInspection
     */
    public function afterProductAttribute(
        \Magento\Catalog\Helper\Output $subject,
        mixed $result,
        mixed $product,
        mixed $attributeHtml,
        mixed $attributeName
    ): mixed {
        if (! $product instanceof Product || ! is_string($attributeName) || $attributeHtml === '') {
            return $result;
        }

        try {
            return $this->renderer->render($this->getTexts($product, $attributeName)) ?? $result;
        } catch (LocalizedException) {
            return $result;
        }
    }

    /**
     * Returns the texts of the options of a product, or an empty list for attributes without options.
     *
     * @param Product $product
     * @param string $attributeCode
     *
     * @return array
     * @phpstan-return array<int, string>
     * @throws LocalizedException
     */
    private function getTexts(Product $product, string $attributeCode): array
    {
        $attribute = $this->eavConfig->getAttribute(Product::ENTITY, $attributeCode);

        if (! $attribute->usesSource()) {
            return [];
        }

        $source = $attribute->getSource();

        // other sources, for example the tax classes, have their own IDs that are no options
        if (! $source instanceof Table) {
            return [];
        }

        $value = $product->getData($attributeCode);
        $optionIds = is_array($value) ? $value : explode(',', $this->variables->stringValueOrDefault($value));

        $texts = [];

        foreach ($optionIds as $optionId) {
            $optionId = $this->variables->stringValueOrDefault($optionId);

            if (ctype_digit($optionId)) {
                $text = $source->getOptionText($optionId);

                if (is_string($text) && $text !== '') {
                    $texts[ (int)$optionId ] = $text;
                }
            }
        }

        return $texts;
    }
}
