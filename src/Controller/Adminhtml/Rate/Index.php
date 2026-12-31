<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogAttributeShipping\Controller\Adminhtml\Rate;

use Infrangible\CatalogAttributeShipping\Traits\Rate;

/**
 * Shows the grid of the rates.
 */
class Index extends \Infrangible\BackendWidget\Controller\Backend\Object\Index
{
    use Rate;
}
