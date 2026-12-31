<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogAttributeShipping\Controller\Adminhtml\Rate;

use Infrangible\CatalogAttributeShipping\Traits\Rate;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Model\AbstractModel;

/**
 * Saves a rate.
 */
class Save extends \Infrangible\BackendWidget\Controller\Backend\Object\Save
{
    use Rate;

    /**
     * Checks the price, because a wrong one would be charged as 0.
     *
     * @param AbstractModel $object
     *
     * @return void
     * @throws LocalizedException
     */
    protected function beforeSave(AbstractModel $object): void
    {
        $price = $object->getData('price');

        if (! is_numeric($price) || (float)$price < 0) {
            throw new LocalizedException(__('Please enter a price from 0, with a point before the decimals.'));
        }
    }

    /**
     * Returns the message after adding.
     *
     * @return string
     */
    protected function getObjectCreatedMessage(): string
    {
        return __('The rate has been created.')->render();
    }

    /**
     * Returns the message after editing.
     *
     * @return string
     */
    protected function getObjectUpdatedMessage(): string
    {
        return __('The rate has been saved.')->render();
    }
}
