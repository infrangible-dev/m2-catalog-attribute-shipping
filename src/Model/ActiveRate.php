<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogAttributeShipping\Model;

/**
 * An active rate for the calculation.
 */
class ActiveRate
{
    /**
     * @param int $attributeId
     * @param string $operator
     * @param string $value
     * @param float $price
     * @param string $calculation
     * @param bool $isLast true if the following rates are not added for the same product
     */
    public function __construct(
        public readonly int $attributeId,
        public readonly string $operator,
        public readonly string $value,
        public readonly float $price,
        public readonly string $calculation,
        public readonly bool $isLast
    ) {
    }
}
