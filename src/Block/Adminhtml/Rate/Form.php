<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogAttributeShipping\Block\Adminhtml\Rate;

use Infrangible\CatalogAttributeShipping\Model\Config\Source\Calculation;
use Magento\Framework\Exception\LocalizedException;

/**
 * Form of a rate.
 */
class Form extends \Infrangible\BackendWidget\Block\Form
{
    /**
     * Adds the fields.
     *
     * @param \Magento\Framework\Data\Form $form
     *
     * @return void
     * @throws LocalizedException
     */
    protected function prepareFields(\Magento\Framework\Data\Form $form): void
    {
        $fieldSet = $form->addFieldset('general', ['legend' => __('General')]);

        $this->addCountryField($fieldSet, 'country_id', __('Destination Country')->render());
        $this->addEavAttributeProductFieldWithUpdate(
            $fieldSet,
            'attribute_id',
            __('Attribute')->render(),
            ['value'],
            true
        );
        $this->addOperatorField($fieldSet, 'operator', __('Operator')->render(), true);
        $this->addEavAttributeValueField($fieldSet, 'attribute_id', 'value', __('Value')->render());
        $this->addTextField($fieldSet, 'price', __('Shipping Price')->render(), true);
        $this->addOptionsClassField(
            $fieldSet,
            'calculation',
            __('Calculation')->render(),
            Calculation::class,
            Calculation::PIECE,
            true
        );
        $this->addTextField($fieldSet, 'position', __('Position')->render(), true);
        $this->addYesNoField($fieldSet, 'is_last', __('Stop After Match')->render(), true);
        $this->addYesNoField($fieldSet, 'active', __('Active')->render(), true);

        $form->getElement('country_id')?->setData('note', __('Empty: all countries.'));
        $form->getElement('value')?->setData('note', __('Separate several values with commas.'));
        $form->getElement('price')?->setData('note', __('In the base currency of the website.'));
        $form->getElement('position')?->setData('note', __('The rates are checked in this order for every product.'));
        $form->getElement('is_last')?->setData('note', __('The following rates are not added for the same product.'));
    }
}
