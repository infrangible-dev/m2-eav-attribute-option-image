<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\EavAttributeOptionImage\Helper;

use FeWeDev\Base\Variables;
use Infrangible\Core\Helper\Stores;
use Infrangible\EavAttributeOptionImage\Model\Config\Source\Display;

/**
 * Settings of the images of the options.
 */
class Data
{
    private const CONFIG_PATH = 'infrangible_eavattributeoptionimage/general/';

    private const DEFAULT_HEIGHT = 40;

    /**
     * @param Stores $storeHelper
     * @param Variables $variables
     */
    public function __construct(protected Stores $storeHelper, protected Variables $variables)
    {
    }

    /**
     * Tells whether the text of an option is shown next to its image.
     *
     * @return bool
     */
    public function isShowingText(): bool
    {
        return $this->getValue('display') !== Display::IMAGE;
    }

    /**
     * Returns the highest height of the images in pixels.
     *
     * @return int
     */
    public function getMaximumHeight(): int
    {
        $height = $this->getValue('maximum_height');

        return ctype_digit($height) && (int)$height > 0 ? (int)$height : self::DEFAULT_HEIGHT;
    }

    /**
     * Returns a setting of the current store as string.
     *
     * @param string $field
     *
     * @return string
     */
    private function getValue(string $field): string
    {
        return trim(
            $this->variables->stringValueOrDefault($this->storeHelper->getStoreConfig(self::CONFIG_PATH . $field, ''))
        );
    }
}
