<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\EavAttributeOptionImage\Test\Unit\Helper;

use FeWeDev\Base\Variables;
use Infrangible\Core\Helper\Stores;
use Infrangible\EavAttributeOptionImage\Helper\Data;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Tests reading the settings.
 */
class DataTest extends TestCase
{
    /**
     * Invalid values are replaced with the defaults.
     *
     * @param string|null $value
     * @param int $maximumHeight
     * @param bool $isShowingText
     *
     * @dataProvider getValues
     * @return void
     */
    #[DataProvider('getValues')]
    public function testSettings(?string $value, int $maximumHeight, bool $isShowingText): void
    {
        $storeHelper = $this->createStub(Stores::class);
        $storeHelper->method('getStoreConfig')->willReturn($value);

        $helper = new Data($storeHelper, new Variables());

        $this->assertSame($maximumHeight, $helper->getMaximumHeight());
        $this->assertSame($isShowingText, $helper->isShowingText());
    }

    /**
     * Returns the values of the settings with the expected results.
     *
     * @return array<string, array{string|null, int, bool}>
     */
    public static function getValues(): array
    {
        return [
            'number'  => [' 60 ', 60, true],
            'zero'    => ['0', 40, true],
            'image'   => ['image', 40, false],
            'both'    => ['both', 40, true],
            'missing' => [null, 40, true]
        ];
    }
}
