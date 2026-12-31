<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\EavAttributeOptionImage\Test\Unit\Plugin\Catalog\Helper;

use FeWeDev\Base\Variables;
use Infrangible\EavAttributeOptionImage\Model\Renderer;
use Infrangible\EavAttributeOptionImage\Plugin\Catalog\Helper\Output;
use Magento\Catalog\Model\Product;
use Magento\Eav\Model\Config;
use Magento\Eav\Model\Entity\Attribute\AbstractAttribute;
use Magento\Eav\Model\Entity\Attribute\Source\AbstractSource;
use Magento\Eav\Model\Entity\Attribute\Source\Table;
use PHPUnit\Framework\TestCase;

/**
 * Tests which values of attributes get images.
 */
class OutputTest extends TestCase
{
    /**
     * All selected options are rendered.
     *
     * @return void
     */
    public function testOptions(): void
    {
        $source = $this->createStub(Table::class);
        $source->method('getOptionText')->willReturnMap([['7', 'Cotton'], ['8', 'Silk']]);

        $renderer = $this->createMock(Renderer::class);
        $renderer->expects($this->once())->method('render')->with([7 => 'Cotton', 8 => 'Silk'])->willReturn('images');

        $this->assertSame('images', $this->getPluginResult($source, $renderer));
    }

    /**
     * The IDs of other sources are no options, so they must not get the images of options with the same ID.
     *
     * @return void
     */
    public function testOtherSource(): void
    {
        $renderer = $this->createMock(Renderer::class);
        $renderer->expects($this->once())->method('render')->with([])->willReturn(null);

        $this->assertSame('text', $this->getPluginResult($this->createStub(AbstractSource::class), $renderer));
    }

    /**
     * Returns the result of the plugin for a product with the options 7 and 8.
     *
     * @param AbstractSource $source
     * @param Renderer $renderer
     *
     * @return mixed
     */
    private function getPluginResult(AbstractSource $source, Renderer $renderer): mixed
    {
        $attribute = $this->createStub(AbstractAttribute::class);
        $attribute->method('usesSource')->willReturn(true);
        $attribute->method('getSource')->willReturn($source);

        $eavConfig = $this->createStub(Config::class);
        $eavConfig->method('getAttribute')->willReturn($attribute);

        $product = $this->createStub(Product::class);
        $product->method('getData')->willReturn('7,8');

        return (new Output($eavConfig, $renderer, new Variables()))->afterProductAttribute(
            $this->createStub(\Magento\Catalog\Helper\Output::class),
            'text',
            $product,
            'text',
            'material'
        );
    }
}
