<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\EavAttributeOptionImage\Observer;

use FeWeDev\Base\Variables;
use Infrangible\EavAttributeOptionImage\Model\ImageSaver;
use Magento\Catalog\Model\ResourceModel\Eav\Attribute;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Magento\Framework\Exception\LocalizedException;

/**
 * Saves the images of the options with their attribute.
 */
class CatalogEntityAttributeSaveAfter implements ObserverInterface
{
    /**
     * @param RequestInterface $request
     * @param ImageSaver $imageSaver
     * @param Variables $variables
     */
    public function __construct(
        protected RequestInterface $request,
        protected ImageSaver $imageSaver,
        protected Variables $variables
    ) {
    }

    /**
     * Saves the images, if the form contains them.
     *
     * @param Observer $observer
     *
     * @return void
     * @throws LocalizedException
     */
    public function execute(Observer $observer): void
    {
        $attribute = $observer->getData('attribute');
        $paths = $this->request->getParam('option_image');

        if ($attribute instanceof Attribute && is_array($paths)) {
            $this->imageSaver->save($this->variables->intValue($attribute->getId()), $paths);
        }
    }
}
