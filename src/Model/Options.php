<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\EavAttributeOptionImage\Model;

use FeWeDev\Base\Variables;
use Magento\Eav\Model\Entity\Attribute\Option;
use Magento\Eav\Model\ResourceModel\Entity\Attribute\Option\CollectionFactory;

/**
 * Reads the saved options of an attribute.
 */
class Options
{
    /**
     * @param CollectionFactory $collectionFactory
     * @param Variables $variables
     */
    public function __construct(
        protected CollectionFactory $collectionFactory,
        protected Variables $variables
    ) {
    }

    /**
     * Returns the texts of the options in the admin by the IDs of the options, in the order of the options.
     *
     * @param int $attributeId
     *
     * @return array
     * @phpstan-return array<int, string>
     */
    public function getOptions(int $attributeId): array
    {
        $collection = $this->collectionFactory->create();

        $collection->setAttributeFilter($attributeId);
        // also adds the texts of the admin, a filter by store view would sort by a second column with the same name
        $collection->setPositionOrder('asc', true);

        $options = [];

        foreach ($collection->getItems() as $option) {
            if ($option instanceof Option) {
                $options[ $this->variables->intValue($option->getId()) ] =
                    $this->variables->stringValueOrDefault($option->getData('value'));
            }
        }

        return $options;
    }
}
