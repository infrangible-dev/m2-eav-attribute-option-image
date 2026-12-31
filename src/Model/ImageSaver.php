<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\EavAttributeOptionImage\Model;

use Exception;
use FeWeDev\Base\Variables;
use Infrangible\EavAttributeOptionImage\Model\ResourceModel\OptionImage;
use Magento\Framework\App\Cache\TypeListInterface;
use Magento\Framework\App\Filesystem\DirectoryList;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Filesystem;
use Magento\Framework\Image\Factory;

/**
 * Saves the images of the form of an attribute.
 */
class ImageSaver
{
    /** The images in the media directory. */
    public const DIRECTORY = 'catalog/attribute/option';

    /** Caches with the pages that contain the images. */
    private const CACHE_TYPES = ['block_html', 'full_page'];

    /**
     * @param OptionImage $optionImageResource
     * @param Options $options
     * @param Filesystem $filesystem
     * @param Factory $imageFactory
     * @param TypeListInterface $cacheTypeList
     * @param Variables $variables
     */
    public function __construct(
        protected OptionImage $optionImageResource,
        protected Options $options,
        protected Filesystem $filesystem,
        protected Factory $imageFactory,
        protected TypeListInterface $cacheTypeList,
        protected Variables $variables
    ) {
    }

    /**
     * Saves the changed images of an attribute. Values of options of other attributes are ignored.
     *
     * @param int $attributeId
     * @param array $paths path of the image by the ID of the option, an empty one removes the image
     *
     * @phpstan-param array<int|string, mixed> $paths
     *
     * @return void
     * @throws LocalizedException
     */
    public function save(int $attributeId, array $paths): void
    {
        $optionIds = array_keys($this->options->getOptions($attributeId));
        $images = $this->optionImageResource->getImages($optionIds);
        $isChanged = false;

        foreach ($optionIds as $optionId) {
            if (! array_key_exists($optionId, $paths)) {
                continue;
            }

            $path = $this->variables->stringValueOrDefault($paths[ $optionId ]);

            if ($path === ($images[ $optionId ][ 'path' ] ?? '')) {
                continue;
            }

            if ($path === '') {
                $this->optionImageResource->deleteImage($optionId);
            } else {
                $this->saveImage($optionId, $path);
            }

            $isChanged = true;
        }

        if ($isChanged) {
            $this->cacheTypeList->invalidate(self::CACHE_TYPES);
        }
    }

    /**
     * Saves an image with its size.
     *
     * @param int $optionId
     * @param string $path
     *
     * @return void
     * @throws LocalizedException
     */
    private function saveImage(int $optionId, string $path): void
    {
        $mediaDirectory = $this->filesystem->getDirectoryRead(DirectoryList::MEDIA);

        // only images of the uploader, no other files of the server
        if (preg_match('#^' . self::DIRECTORY . '/[\w.-]+\.(?:jpe?g|png|gif)$#Di', $path) !== 1 ||
            ! $mediaDirectory->isFile($path)) {
            throw new LocalizedException(__('The image of an option was not found. Please upload it again.'));
        }

        try {
            $image = $this->imageFactory->create($mediaDirectory->getAbsolutePath($path));

            $width = $this->variables->intValue($image->getOriginalWidth());
            $height = $this->variables->intValue($image->getOriginalHeight());
        } catch (Exception $exception) {
            throw new LocalizedException(
                __('The image of an option cannot be read. Please upload it again.'),
                $exception
            );
        }

        $this->optionImageResource->saveImage($optionId, $path, $width, $height);
    }
}
