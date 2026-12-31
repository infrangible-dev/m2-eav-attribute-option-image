<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\EavAttributeOptionImage\Test\Unit\Model;

use FeWeDev\Base\Variables;
use Infrangible\EavAttributeOptionImage\Model\ImageSaver;
use Infrangible\EavAttributeOptionImage\Model\Options;
use Infrangible\EavAttributeOptionImage\Model\ResourceModel\OptionImage;
use Magento\Framework\App\Cache\TypeListInterface;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Filesystem;
use Magento\Framework\Filesystem\Directory\ReadInterface;
use Magento\Framework\Image;
use Magento\Framework\Image\Factory;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Tests saving the images of the form.
 */
class ImageSaverTest extends TestCase
{
    /**
     * Only changed images of the own options are saved.
     *
     * @return void
     * @throws LocalizedException
     */
    public function testSave(): void
    {
        $resource = $this->createMock(OptionImage::class);
        $resource->method('getImages')->willReturn(
            [
                1 => ['path' => 'catalog/attribute/option/1.png', 'width' => 1, 'height' => 1],
                2 => ['path' => 'catalog/attribute/option/2.png', 'width' => 1, 'height' => 1]
            ]
        );
        $resource->expects($this->once())->method('deleteImage')->with(2);
        $resource->expects($this->once())->method('saveImage')->with(3, 'catalog/attribute/option/3.png', 30, 20);

        $cacheTypeList = $this->createMock(TypeListInterface::class);
        $cacheTypeList->expects($this->once())->method('invalidate');

        $this->createImageSaver($resource, $cacheTypeList)->save(
            5,
            [
                1  => 'catalog/attribute/option/1.png',
                2  => '',
                3  => 'catalog/attribute/option/3.png',
                99 => 'catalog/attribute/option/99.png'
            ]
        );
    }

    /**
     * Files outside of the directory of the uploader are refused.
     *
     * @param string $path
     *
     * @dataProvider getInvalidPaths
     * @return void
     * @throws LocalizedException
     */
    #[DataProvider('getInvalidPaths')]
    public function testInvalidPath(string $path): void
    {
        $resource = $this->createMock(OptionImage::class);
        $resource->method('getImages')->willReturn([]);
        $resource->expects($this->never())->method('saveImage');

        $this->expectException(LocalizedException::class);

        $this->createImageSaver($resource, $this->createStub(TypeListInterface::class))->save(5, [3 => $path]);
    }

    /**
     * Returns paths that are not allowed.
     *
     * @return array<string, array{string}>
     */
    public static function getInvalidPaths(): array
    {
        return [
            'parent directory' => ['catalog/attribute/option/../../secret.png'],
            'other directory'  => ['customer/1.png'],
            'other type'       => ['catalog/attribute/option/1.php'],
            'line break'       => ["catalog/attribute/option/1.png\n"]
        ];
    }

    /**
     * Creates the image saver for an attribute with the options 1, 2 and 3. All files exist.
     *
     * @param OptionImage $resource
     * @param TypeListInterface $cacheTypeList
     *
     * @return ImageSaver
     */
    private function createImageSaver(OptionImage $resource, TypeListInterface $cacheTypeList): ImageSaver
    {
        $options = $this->createStub(Options::class);
        $options->method('getOptions')->willReturn([1 => 'One', 2 => 'Two', 3 => 'Three']);

        $directory = $this->createStub(ReadInterface::class);
        $directory->method('isFile')->willReturn(true);
        $directory->method('getAbsolutePath')->willReturn('/media/image.png');

        $filesystem = $this->createStub(Filesystem::class);
        $filesystem->method('getDirectoryRead')->willReturn($directory);

        $image = $this->createStub(Image::class);
        $image->method('getOriginalWidth')->willReturn(30);
        $image->method('getOriginalHeight')->willReturn(20);

        $imageFactory = $this->createStub(Factory::class);
        $imageFactory->method('create')->willReturn($image);

        return new ImageSaver($resource, $options, $filesystem, $imageFactory, $cacheTypeList, new Variables());
    }
}
