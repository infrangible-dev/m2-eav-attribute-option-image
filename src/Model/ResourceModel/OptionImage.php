<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\EavAttributeOptionImage\Model\ResourceModel;

use FeWeDev\Base\Variables;
use Magento\Framework\App\ResourceConnection;

/**
 * Stores the images of the options.
 */
class OptionImage
{
    private const TABLE = 'infrangible_eav_attribute_option_image';

    /**
     * @param ResourceConnection $resourceConnection
     * @param Variables $variables
     */
    public function __construct(
        protected ResourceConnection $resourceConnection,
        protected Variables $variables
    ) {
    }

    /**
     * Returns the images of options by the IDs of the options. Options without image are missing.
     *
     * @param int[] $optionIds
     *
     * @return array
     * @phpstan-return array<int, array{path: string, width: int, height: int}>
     */
    public function getImages(array $optionIds): array
    {
        if ($optionIds === []) {
            return [];
        }

        $connection = $this->resourceConnection->getConnection();

        $select = $connection->select();

        $select->from(['option_image' => $this->getTable()], ['option_id', 'path', 'width', 'height']);
        $select->where('option_image.option_id IN (?)', $optionIds);

        $images = [];

        foreach ($connection->fetchAll($select) as $row) {
            if (is_array($row)) {
                $images[ $this->variables->intValue($row[ 'option_id' ] ?? 0) ] = [
                    'path'   => $this->variables->stringValueOrDefault($row[ 'path' ] ?? ''),
                    'width'  => $this->variables->intValue($row[ 'width' ] ?? 0),
                    'height' => $this->variables->intValue($row[ 'height' ] ?? 0)
                ];
            }
        }

        return $images;
    }

    /**
     * Saves the image of an option.
     *
     * @param int $optionId
     * @param string $path path in the media directory
     * @param int $width
     * @param int $height
     *
     * @return void
     */
    public function saveImage(int $optionId, string $path, int $width, int $height): void
    {
        $this->resourceConnection->getConnection()->insertOnDuplicate(
            $this->getTable(),
            ['option_id' => $optionId, 'path' => $path, 'width' => $width, 'height' => $height],
            ['path', 'width', 'height']
        );
    }

    /**
     * Removes the image of an option.
     *
     * @param int $optionId
     *
     * @return void
     */
    public function deleteImage(int $optionId): void
    {
        $this->resourceConnection->getConnection()->delete($this->getTable(), ['option_id = ?' => $optionId]);
    }

    /**
     * Returns the table of the images.
     *
     * @return string
     */
    private function getTable(): string
    {
        return $this->resourceConnection->getTableName(self::TABLE);
    }
}
