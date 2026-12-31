<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\EavAttributeOptionImage\Test\Unit\Model;

use FeWeDev\Base\Variables;
use Infrangible\Core\Helper\Stores;
use Infrangible\EavAttributeOptionImage\Helper\Data;
use Infrangible\EavAttributeOptionImage\Model\Renderer;
use Infrangible\EavAttributeOptionImage\Model\ResourceModel\OptionImage;
use Magento\Framework\Escaper;
use PHPUnit\Framework\TestCase;

/**
 * Tests the HTML of the options.
 */
class RendererTest extends TestCase
{
    /**
     * Without images, the value of the attribute stays as it is.
     *
     * @return void
     */
    public function testWithoutImages(): void
    {
        $this->assertNull($this->createRenderer([], true)->render([7 => 'Cotton']));
    }

    /**
     * The image gets the highest allowed height, and the text stays readable for everybody.
     *
     * @return void
     */
    public function testImageOnly(): void
    {
        $html = (string)$this->createRenderer([7 => ['path' => 'a.png', 'width' => 200, 'height' => 100]], false)
            ->render([7 => 'Cotton', 8 => 'Silk']);

        $this->assertStringContainsString('src="https://shop/media/a.png" alt="Cotton"', $html);
        $this->assertStringContainsString('width="80" height="40"', $html);
        $this->assertStringNotContainsString('attribute-option-text', $html);
        $this->assertStringContainsString('<span class="attribute-option">Silk</span>', $html);
    }

    /**
     * Small images keep their size, and texts are escaped.
     *
     * @return void
     */
    public function testImageAndText(): void
    {
        $html = (string)$this->createRenderer([7 => ['path' => 'a.png', 'width' => 20, 'height' => 10]], true)
            ->render([7 => 'A & B']);

        $this->assertStringContainsString('alt="" title="A &amp; B" width="20" height="10"', $html);
        $this->assertStringContainsString('<span class="attribute-option-text">A &amp; B</span>', $html);
    }

    /**
     * Texts are separated with commas, images without text are not.
     *
     * @return void
     */
    public function testSeparators(): void
    {
        $images = [7 => ['path' => 'a.png', 'width' => 20, 'height' => 10]];
        $texts = [7 => 'Cotton', 8 => 'Silk', 9 => 'Wool'];

        $this->assertSame(
            'Cotton, Silk, Wool',
            trim(strip_tags((string)$this->createRenderer($images, true)->render($texts)))
        );
        $this->assertSame(
            'Silk, Wool',
            trim(strip_tags((string)$this->createRenderer($images, false)->render($texts)))
        );
    }

    /**
     * Creates the renderer.
     *
     * @param array $images
     * @param bool $isShowingText
     *
     * @phpstan-param array<int, array{path: string, width: int, height: int}> $images
     *
     * @return Renderer
     */
    private function createRenderer(array $images, bool $isShowingText): Renderer
    {
        $helper = $this->createStub(Data::class);
        $helper->method('isShowingText')->willReturn($isShowingText);
        $helper->method('getMaximumHeight')->willReturn(40);

        $optionImageResource = $this->createStub(OptionImage::class);
        $optionImageResource->method('getImages')->willReturn($images);

        $storeHelper = $this->createStub(Stores::class);
        $storeHelper->method('getMediaUrl')->willReturn('https://shop/media/');

        $escape = static fn (string $text): string => htmlspecialchars($text);

        $escaper = $this->createStub(Escaper::class);
        $escaper->method('escapeHtml')->willReturnCallback($escape);
        $escaper->method('escapeHtmlAttr')->willReturnCallback($escape);
        $escaper->method('escapeUrl')->willReturnCallback($escape);

        return new Renderer($helper, $optionImageResource, $storeHelper, $escaper, new Variables());
    }
}
