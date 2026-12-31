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
 * What happens if a product in the cart has no rate.
 */
class Unmatched implements OptionSourceInterface
{
    public const HIDE = 'hide';

    public const FREE = 'free';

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
            self::HIDE => __('Do not offer the shipping method'),
            self::FREE => __('Ship the product for free')
        ];
    }
}
