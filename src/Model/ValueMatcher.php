<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogAttributeShipping\Model;

/**
 * Compares the values of a product with the value of a rate.
 */
class ValueMatcher
{
    /**
     * Checks the values.
     *
     * @param string[] $productValues no value, one value, or several ones of a multiselect attribute
     * @param string $operator operator of the rules of Magento
     * @param string $value
     * @param bool $hasOptions true if the values are IDs of options, which are only compared as a whole
     *
     * @return bool
     */
    public function matches(array $productValues, string $operator, string $value, bool $hasOptions): bool
    {
        return match ($operator) {
            '=='    => $this->isAnyEqual($productValues, [$value]),
            '!='    => ! $this->isAnyEqual($productValues, [$value]),
            '()'    => $this->isAnyEqual($productValues, explode(',', $value)),
            '!()'   => ! $this->isAnyEqual($productValues, explode(',', $value)),
            '{}'    => $this->isAnyContaining($productValues, $value, $hasOptions),
            '!{}'   => ! $this->isAnyContaining($productValues, $value, $hasOptions),
            '>='    => $this->isAnyCompared($productValues, $value, static fn (int $result): bool => $result >= 0),
            '>'     => $this->isAnyCompared($productValues, $value, static fn (int $result): bool => $result > 0),
            '<='    => $this->isAnyCompared($productValues, $value, static fn (int $result): bool => $result <= 0),
            '<'     => $this->isAnyCompared($productValues, $value, static fn (int $result): bool => $result < 0),
            '<=>'   => $productValues === [],
            default => false
        };
    }

    /**
     * Checks if one of the values of the product equals one of the values of the rate.
     *
     * @param string[] $productValues
     * @param string[] $values
     *
     * @return bool
     */
    private function isAnyEqual(array $productValues, array $values): bool
    {
        foreach ($productValues as $productValue) {
            foreach ($values as $value) {
                if ($this->compare($productValue, trim($value)) === 0) {
                    return true;
                }
            }
        }

        return false;
    }

    /**
     * Checks if one of the values of the product contains one of the values of the rate.
     *
     * @param string[] $productValues
     * @param string $value
     * @param bool $hasOptions
     *
     * @return bool
     */
    private function isAnyContaining(array $productValues, string $value, bool $hasOptions): bool
    {
        $values = array_filter(
            array_map(trim(...), explode(',', $value)),
            static fn (string $part): bool => $part !== ''
        );

        if ($hasOptions) {
            return $this->isAnyEqual($productValues, $values);
        }

        foreach ($productValues as $productValue) {
            foreach ($values as $part) {
                if (mb_stripos($productValue, $part) !== false) {
                    return true;
                }
            }
        }

        return false;
    }

    /**
     * Compares the order of the values. A product without value never matches.
     *
     * @param string[] $productValues
     * @param string $value
     * @param callable $check
     *
     * @phpstan-param callable(int): bool $check
     *
     * @return bool
     */
    private function isAnyCompared(array $productValues, string $value, callable $check): bool
    {
        foreach ($productValues as $productValue) {
            if ($check($this->compare($productValue, trim($value)))) {
                return true;
            }
        }

        return false;
    }

    /**
     * Compares two values, numbers regardless of their decimals: 5.0000 equals 5.
     *
     * @param string $productValue
     * @param string $value
     *
     * @return int
     */
    private function compare(string $productValue, string $value): int
    {
        if (is_numeric($productValue) && is_numeric($value)) {
            return (float)$productValue <=> (float)$value;
        }

        return strcmp(mb_strtolower(trim($productValue)), mb_strtolower($value));
    }
}
