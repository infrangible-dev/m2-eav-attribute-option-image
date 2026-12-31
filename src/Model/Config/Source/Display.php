<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\EavAttributeOptionImage\Model\Config\Source;

use Magento\Framework\Data\OptionSourceInterface;
use Magento\Framework\Phrase;

/**
 * What is shown for an option with an image.
 */
class Display implements OptionSourceInterface
{
    /** The image and the text. */
    public const BOTH = 'both';

    /** Only the image; the text is its alternative text. */
    public const IMAGE = 'image';

    /**
     * Returns the options of the setting.
     *
     * @return array
     * @phpstan-return list<array{value: string, label: Phrase}>
     */
    public function toOptionArray(): array
    {
        return [
            ['value' => self::BOTH, 'label' => __('Image and Text')],
            ['value' => self::IMAGE, 'label' => __('Image')]
        ];
    }
}
