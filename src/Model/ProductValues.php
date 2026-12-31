<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogAttributeShipping\Model;

use FeWeDev\Base\Variables;
use Infrangible\Core\Helper\Attribute;
use Infrangible\Core\Helper\Database;
use Magento\Catalog\Model\Product;
use Magento\Framework\Exception\LocalizedException;

/**
 * Reads the attributes of products. The products in the cart do not contain all of them.
 *
 * The values are kept, because Magento calculates the shipping prices several times per request.
 */
class ProductValues
{
    /** @var array<string, string[]> */
    private array $values = [];

    /**
     * @param Attribute $attributeHelper
     * @param Database $databaseHelper
     * @param Variables $variables
     */
    public function __construct(
        protected Attribute $attributeHelper,
        protected Database $databaseHelper,
        protected Variables $variables
    ) {
    }

    /**
     * Returns the values of a product, several ones only for multiselect attributes.
     *
     * @param int $productId
     * @param int $attributeId
     * @param int $storeId
     *
     * @return string[]
     * @throws LocalizedException
     */
    public function getValues(int $productId, int $attributeId, int $storeId): array
    {
        $key = sprintf('%d_%d_%d', $productId, $attributeId, $storeId);

        if (! array_key_exists($key, $this->values)) {
            $attribute = $this->attributeHelper->getAttribute(Product::ENTITY, (string)$attributeId);

            $value = $this->attributeHelper->getAttributeValue(
                $this->databaseHelper->getDefaultConnection(),
                Product::ENTITY,
                $attribute->getAttributeCode(),
                $productId,
                $storeId,
                false
            );

            $values = is_array($value) ? $value : [$value];

            if ($attribute->getData('frontend_input') === 'multiselect' && ! is_array($value)) {
                $values = explode(',', $this->variables->stringValueOrDefault($value));
            }

            $this->values[ $key ] = array_values(
                array_filter(
                    array_map($this->variables->stringValueOrDefault(...), $values),
                    static fn (string $singleValue): bool => $singleValue !== ''
                )
            );
        }

        return $this->values[ $key ];
    }

    /**
     * Tells whether the values of an attribute are IDs of options.
     *
     * @param int $attributeId
     *
     * @return bool
     * @throws LocalizedException
     */
    public function hasOptions(int $attributeId): bool
    {
        return $this->attributeHelper->getAttribute(Product::ENTITY, (string)$attributeId)->usesSource();
    }
}
