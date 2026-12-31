<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\EavAttributeOptionImage\Controller\Adminhtml\Image;

use Infrangible\Core\Controller\Adminhtml\ImageUpload;
use Infrangible\EavAttributeOptionImage\Model\ImageSaver;

/**
 * Uploads the image of an option.
 */
class Upload extends ImageUpload
{
    public const ADMIN_RESOURCE = 'Magento_Catalog::attributes_attributes';

    /**
     * Returns the directory of the images in the media directory.
     *
     * @return string
     */
    protected function getDirectory(): string
    {
        return ImageSaver::DIRECTORY;
    }
}
