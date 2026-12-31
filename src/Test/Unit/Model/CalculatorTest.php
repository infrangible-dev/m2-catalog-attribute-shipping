<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogAttributeShipping\Test\Unit\Model;

use FeWeDev\Base\Variables;
use Infrangible\CatalogAttributeShipping\Model\ActiveRate;
use Infrangible\CatalogAttributeShipping\Model\Calculator;
use Infrangible\CatalogAttributeShipping\Model\ProductValues;
use Infrangible\CatalogAttributeShipping\Model\ValueMatcher;
use Magento\Catalog\Model\Product;
use Magento\Framework\Exception\LocalizedException;
use Magento\Quote\Model\Quote\Item;
use PHPUnit\Framework\TestCase;

/**
 * Tests the shipping price of carts. Products 1 and 2 have the value A, 3 has B, 4 has C and 5 has none.
 */
class CalculatorTest extends TestCase
{
    /**
     * The price is charged per piece, per product or once.
     *
     * @return void
     * @throws LocalizedException
     */
    public function testCalculation(): void
    {
        $items = [$this->createItem(1, 2), $this->createItem(2, 3)];

        $this->assertSame(25.0, $this->getPrice([$this->createRate('A', 5, 'piece')], $items));
        $this->assertSame(10.0, $this->getPrice([$this->createRate('A', 5, 'product')], $items));
        $this->assertSame(5.0, $this->getPrice([$this->createRate('A', 5, 'cart')], $items));
    }

    /**
     * Stopping only affects the same product, the other ones are still charged.
     *
     * @return void
     * @throws LocalizedException
     */
    public function testStop(): void
    {
        $items = [$this->createItem(1, 1), $this->createItem(3, 1)];

        $rates = [$this->createRate('A', 5, 'piece'), $this->createRate('A,B', 7, 'piece', '()')];

        $this->assertSame(19.0, $this->getPrice($rates, $items));

        $rates[ 0 ] = $this->createRate('A', 5, 'piece', '==', true);

        $this->assertSame(12.0, $this->getPrice($rates, $items));
    }

    /**
     * A product without rate hides the shipping method, or ships for free.
     *
     * @return void
     * @throws LocalizedException
     */
    public function testWithoutRate(): void
    {
        $rates = [$this->createRate('A', 5, 'piece')];
        $items = [$this->createItem(1, 1), $this->createItem(4, 1)];

        $this->assertNull($this->getPrice($rates, $items));
        $this->assertSame(5.0, $this->getPrice($rates, $items, false));
        $this->assertNull($this->getPrice($rates, [$this->createItem(4, 1)], false));
        $this->assertNull($this->getPrice($rates, []));
    }

    /**
     * Products with free shipping cost nothing, and virtual products need no rate.
     *
     * @return void
     * @throws LocalizedException
     */
    public function testFreeAndVirtual(): void
    {
        $rates = [$this->createRate('A', 5, 'piece')];

        $this->assertSame(0.0, $this->getPrice($rates, [$this->createItem(1, 2, true)]));
        $this->assertSame(
            5.0,
            $this->getPrice($rates, [$this->createItem(1, 1), $this->createItem(4, 1, false, true)])
        );
    }

    /**
     * The variant decides, and the configurable product if the variant has no value.
     *
     * @return void
     * @throws LocalizedException
     */
    public function testVariants(): void
    {
        $rates = [$this->createRate('A', 5, 'piece')];

        $variant = $this->createItem(4, 2, false, false, [$this->createItem(1, 1)]);
        $otherVariant = $this->createItem(1, 2, false, false, [$this->createItem(4, 1)]);
        $variantWithoutValue = $this->createItem(1, 2, false, false, [$this->createItem(5, 1)]);

        $this->assertSame(10.0, $this->getPrice($rates, [$variant]));
        $this->assertNull($this->getPrice($rates, [$otherVariant]));
        $this->assertSame(10.0, $this->getPrice($rates, [$variantWithoutValue]));
    }

    /**
     * Calculates the price.
     *
     * @param ActiveRate[] $rates
     * @param Item[] $items
     * @param bool $isRateRequired
     *
     * @return float|null
     * @throws LocalizedException
     */
    private function getPrice(array $rates, array $items, bool $isRateRequired = true): ?float
    {
        $productValues = $this->createStub(ProductValues::class);
        $productValues->method('getValues')->willReturnMap(
            [[1, 9, 1, ['A']], [2, 9, 1, ['A']], [3, 9, 1, ['B']], [4, 9, 1, ['C']], [5, 9, 1, []]]
        );

        return (new Calculator($productValues, new ValueMatcher(), new Variables()))->getPrice(
            $rates,
            $items,
            1,
            $isRateRequired
        );
    }

    /**
     * Creates a rate.
     *
     * @param string $value
     * @param float $price
     * @param string $calculation
     * @param string $operator
     * @param bool $isLast
     *
     * @return ActiveRate
     */
    private function createRate(
        string $value,
        float $price,
        string $calculation,
        string $operator = '==',
        bool $isLast = false
    ): ActiveRate {
        return new ActiveRate(9, $operator, $value, $price, $calculation, $isLast);
    }

    /**
     * Creates an item of the cart.
     *
     * @param int $productId
     * @param int $qty
     * @param bool $isFree
     * @param bool $isVirtual
     * @param Item[] $children
     *
     * @return Item
     */
    private function createItem(
        int $productId,
        int $qty,
        bool $isFree = false,
        bool $isVirtual = false,
        array $children = []
    ): Item {
        $product = $this->createStub(Product::class);
        $product->method('getId')->willReturn((string)$productId);
        $product->method('isVirtual')->willReturn($isVirtual);

        $item = $this->createStub(Item::class);
        $item->method('getProduct')->willReturn($product);
        $item->method('getQty')->willReturn($qty);
        $item->method('getChildren')->willReturn($children);
        $item->method('getData')->willReturnMap([['free_shipping', null, $isFree]]);

        return $item;
    }
}
