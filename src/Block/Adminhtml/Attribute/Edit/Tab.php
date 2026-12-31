<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\EavAttributeOptionImage\Block\Adminhtml\Attribute\Edit;

use FeWeDev\Base\Variables;
use Infrangible\Core\Helper\Registry;
use Infrangible\Core\Helper\Stores;
use Infrangible\EavAttributeOptionImage\Model\Options;
use Infrangible\EavAttributeOptionImage\Model\ResourceModel\OptionImage;
use Magento\Backend\Block\Template;
use Magento\Backend\Block\Template\Context;
use Magento\Backend\Block\Widget\Tab\TabInterface;
use Magento\Catalog\Model\ResourceModel\Eav\Attribute;

/**
 * The tab "Option Images" in the form of a product attribute.
 */
class Tab extends Template implements TabInterface
{
    /** @var array<int, string>|null */
    private ?array $options = null;

    /**
     * @param Context $context
     * @param Registry $registryHelper
     * @param Stores $storeHelper
     * @param Options $optionsModel
     * @param OptionImage $optionImageResource
     * @param Variables $variables
     * @param array $data
     *
     * @phpstan-param array<string, mixed> $data
     */
    public function __construct(
        Context $context,
        protected Registry $registryHelper,
        protected Stores $storeHelper,
        protected Options $optionsModel,
        protected OptionImage $optionImageResource,
        protected Variables $variables,
        array $data = []
    ) {
        parent::__construct($context, $data);
    }

    /**
     * Returns the label of the tab.
     *
     * @return string
     */
    public function getTabLabel(): string
    {
        return __('Option Images')->render();
    }

    /**
     * Returns the title of the tab.
     *
     * @return string
     */
    public function getTabTitle(): string
    {
        return __('Option Images')->render();
    }

    /**
     * Shows the tab only for attributes with saved options.
     *
     * @return bool
     */
    public function canShowTab(): bool
    {
        return $this->getOptions() !== [];
    }

    /**
     * The tab is never hidden.
     *
     * @return bool
     */
    public function isHidden(): bool
    {
        return false;
    }

    /**
     * Returns the texts of the saved options by their IDs.
     *
     * @return array
     * @phpstan-return array<int, string>
     */
    public function getOptions(): array
    {
        $this->options ??= $this->loadOptions();

        return $this->options;
    }

    /**
     * Returns the paths of the images by the IDs of their options.
     *
     * @return array
     * @phpstan-return array<int, string>
     */
    public function getPaths(): array
    {
        return array_map(
            static fn (array $image): string => $image[ 'path' ],
            $this->optionImageResource->getImages(array_keys($this->getOptions()))
        );
    }

    /**
     * Returns the URL of the media directory.
     *
     * @return string
     */
    public function getMediaUrl(): string
    {
        return $this->storeHelper->getMediaUrl();
    }

    /**
     * Returns the URL that uploads an image.
     *
     * @return string
     */
    public function getUploadUrl(): string
    {
        return $this->getUrl('attribute_option_image/image/upload');
    }

    /**
     * Loads the options of the attribute of the form.
     *
     * @return array
     * @phpstan-return array<int, string>
     */
    private function loadOptions(): array
    {
        $attribute = $this->registryHelper->registry('entity_attribute');

        if (! $attribute instanceof Attribute || ! $attribute->getId()) {
            return [];
        }

        return $this->optionsModel->getOptions($this->variables->intValue($attribute->getId()));
    }
}
