<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogAttributeShipping\Model;

use FeWeDev\Base\Variables;
use Infrangible\CatalogAttributeShipping\Model\Config\Source\Calculation;
use Magento\Framework\Exception\LocalizedException;
use Magento\Quote\Model\Quote\Item\AbstractItem;

/**
 * Calculates the shipping price of a cart.
 */
class Calculator
{
    /**
     * @param ProductValues $productValues
     * @param ValueMatcher $valueMatcher
     * @param Variables $variables
     */
    public function __construct(
        protected ProductValues $productValues,
        protected ValueMatcher $valueMatcher,
        protected Variables $variables
    ) {
    }

    /**
     * Returns the price, or null if the shipping method cannot be offered.
     *
     * @param ActiveRate[] $rates in the order of their positions
     * @param AbstractItem[] $items
     * @param int $storeId
     * @param bool $isRateRequired true if every product needs a rate
     *
     * @return float|null
     * @throws LocalizedException
     */
    public function getPrice(array $rates, array $items, int $storeId, bool $isRateRequired): ?float
    {
        $price = 0.0;
        $hasMatch = false;
        $chargedOnce = [];

        foreach ($items as $item) {
            // the items of selected variants and bundled products are checked with their main item
            if ($item->getParentItem() || $item->getProduct()->isVirtual()) {
                continue;
            }

            $itemRates = $this->getItemRates($rates, $item, $storeId);

            if ($itemRates === [] && $isRateRequired) {
                return null;
            }

            $hasMatch = $hasMatch || $itemRates !== [];

            // free shipping of a cart price rule
            if ($item->getData('free_shipping')) {
                continue;
            }

            foreach ($itemRates as $index => $rate) {
                if ($rate->calculation === Calculation::CART) {
                    $chargedOnce[ $index ] = $rate->price;
                } else {
                    $price += $rate->price * ($rate->calculation === Calculation::PIECE ? $this->getQty($item) : 1);
                }
            }
        }

        return $hasMatch ? round($price + array_sum($chargedOnce), 4) : null;
    }

    /**
     * Returns the rates of an item with their index.
     *
     * @param ActiveRate[] $rates
     * @param AbstractItem $item
     * @param int $storeId
     *
     * @return ActiveRate[]
     * @throws LocalizedException
     */
    private function getItemRates(array $rates, AbstractItem $item, int $storeId): array
    {
        $itemRates = [];

        foreach ($rates as $index => $rate) {
            if ($this->hasMatch($rate, $item, $storeId)) {
                $itemRates[ $index ] = $rate;

                if ($rate->isLast) {
                    break;
                }
            }
        }

        return $itemRates;
    }

    /**
     * Checks the selected variant or the bundled products, or the product itself without them.
     *
     * The variant decides, because the configurable product has no own value for the selected attributes. The value of
     * the configurable product is only used if the variant has none.
     *
     * @param ActiveRate $rate
     * @param AbstractItem $item
     * @param int $storeId
     *
     * @return bool
     * @throws LocalizedException
     */
    private function hasMatch(ActiveRate $rate, AbstractItem $item, int $storeId): bool
    {
        $hasOptions = $this->productValues->hasOptions($rate->attributeId);

        $parentValues = $this->getValues($item, $rate, $storeId);

        $children = $item->getChildren();

        if ($children === []) {
            return $this->valueMatcher->matches($parentValues, $rate->operator, $rate->value, $hasOptions);
        }

        foreach ($children as $child) {
            $values = $this->getValues($child, $rate, $storeId) ?: $parentValues;

            if ($this->valueMatcher->matches($values, $rate->operator, $rate->value, $hasOptions)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Returns the values of the product of an item.
     *
     * @param AbstractItem $item
     * @param ActiveRate $rate
     * @param int $storeId
     *
     * @return string[]
     * @throws LocalizedException
     */
    private function getValues(AbstractItem $item, ActiveRate $rate, int $storeId): array
    {
        return $this->productValues->getValues(
            $this->variables->intValue($item->getProduct()->getId()),
            $rate->attributeId,
            $storeId
        );
    }

    /**
     * Returns the quantity of an item.
     *
     * @param AbstractItem $item
     *
     * @return float
     */
    private function getQty(AbstractItem $item): float
    {
        $qty = $item->getQty();

        return is_numeric($qty) ? (float)$qty : 0.0;
    }
}
