<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogAttributeShipping\Block\Adminhtml\Rate;

use Exception;
use Infrangible\CatalogAttributeShipping\Model\Config\Source\Calculation;
use Magento\Framework\Data\Collection;
use Magento\Framework\Data\Collection\AbstractDb;
use Magento\Framework\Exception\FileSystemException;

/**
 * Grid of the rates.
 */
class Grid extends \Infrangible\BackendWidget\Block\Grid
{
    /**
     * Sorts the rates by their positions.
     *
     * @return void
     * @throws FileSystemException
     */
    public function _construct(): void
    {
        parent::_construct();

        $this->setDefaultSort('position');
        $this->setDefaultDir(Collection::SORT_ORDER_ASC);
    }

    /**
     * The collection needs no changes.
     *
     * @param AbstractDb $collection
     *
     * @return void
     */
    // phpcs:ignore Magento2.CodeAnalysis.EmptyBlock -- required by the parent class
    protected function prepareCollection(AbstractDb $collection): void
    {
    }

    /**
     * Adds the columns.
     *
     * @return void
     * @throws Exception
     */
    protected function prepareFields(): void
    {
        $this->addCountryColumn('country_id', __('Destination Country')->render());
        $this->addEavAttributeColumn('attribute_id', __('Attribute')->render());
        $this->addOperatorColumn('operator', __('Operator')->render());
        $this->addEavAttributeValueColumn('value', 'attribute_id', __('Value')->render());
        $this->addPriceColumn('price', __('Shipping Price')->render());
        $this->addOptionsClassColumn('calculation', __('Calculation')->render(), Calculation::class);
        $this->addNumberColumn('position', __('Position')->render());
        $this->addYesNoColumn('is_last', __('Stop After Match')->render());
        $this->addYesNoColumn('active', __('Active')->render());
    }

    /**
     * Returns the columns that are hidden by default: none.
     *
     * @return string[]
     */
    protected function getHiddenFieldNames(): array
    {
        return [];
    }
}
