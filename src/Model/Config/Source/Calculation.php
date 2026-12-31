<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogAttributeShipping\Model\Config\Source;

use Magento\Framework\Data\OptionSourceInterface;
use Magento\Framework\Phrase;

/**
 * How often the price of a rate is charged.
 */
class Calculation implements OptionSourceInterface
{
    public const CART = 'cart';

    public const PRODUCT = 'product';

    public const PIECE = 'piece';

    /**
     * Returns the options for a select field.
     *
     * @return array
     * @phpstan-return array<int, array{value: string, label: Phrase}>
     */
    public function toOptionArray(): array
    {
        $options = [];

        foreach ($this->toOptions() as $value => $label) {
            $options[] = ['value' => $value, 'label' => $label];
        }

        return $options;
    }

    /**
     * Returns the options as value => label.
     *
     * @return array<string, Phrase>
     */
    public function toOptions(): array
    {
        return [
            self::PIECE => __('Per piece'),
            self::PRODUCT => __('Per product in the cart'),
            self::CART => __('Once per cart')
        ];
    }
}
