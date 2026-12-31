<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogAttributeShipping\Model;

use FeWeDev\Base\Variables;
use Infrangible\CatalogAttributeShipping\Model\Config\Source\Unmatched;
use Infrangible\CatalogAttributeShipping\Model\ResourceModel\ActiveRates;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\DataObject;
use Magento\Framework\Exception\LocalizedException;
use Magento\Quote\Model\Quote\Address\RateRequest;
use Magento\Quote\Model\Quote\Address\RateResult\ErrorFactory;
use Magento\Quote\Model\Quote\Address\RateResult\MethodFactory;
use Magento\Quote\Model\Quote\Item\AbstractItem;
use Magento\Shipping\Model\Carrier\AbstractCarrier;
use Magento\Shipping\Model\Carrier\CarrierInterface;
use Magento\Shipping\Model\Rate\Result;
use Magento\Shipping\Model\Rate\ResultFactory;
use Psr\Log\LoggerInterface;

/**
 * Shipping method with prices that depend on the attributes of the products in the cart.
 */
class Carrier extends AbstractCarrier implements CarrierInterface
{
    private const METHOD = 'rate';

    /** @var string without underscore, because Magento splits the code of the method at the first one */
    protected $_code = 'attributeshipping'; // cspell:ignore attributeshipping

    /**
     * @param ScopeConfigInterface $scopeConfig
     * @param ErrorFactory $rateErrorFactory
     * @param LoggerInterface $logger
     * @param ResultFactory $resultFactory
     * @param MethodFactory $methodFactory
     * @param ActiveRates $activeRates
     * @param Calculator $calculator
     * @param Variables $variables
     * @param array $data
     *
     * @phpstan-param array<string, mixed> $data
     */
    public function __construct(
        ScopeConfigInterface $scopeConfig,
        ErrorFactory $rateErrorFactory,
        LoggerInterface $logger,
        protected ResultFactory $resultFactory,
        protected MethodFactory $methodFactory,
        protected ActiveRates $activeRates,
        protected Calculator $calculator,
        protected Variables $variables,
        array $data = []
    ) {
        parent::__construct($scopeConfig, $rateErrorFactory, $logger, $data);
    }

    /**
     * Offers the shipping method with the price of the cart.
     *
     * @param RateRequest $request
     *
     * @return Result|DataObject|bool|null
     */
    public function collectRates(RateRequest $request): Result|DataObject|bool|null
    {
        if (! $this->getConfigFlag('active')) {
            return false;
        }

        $items = $request->getData('all_items');

        try {
            $price = $this->calculator->getPrice(
                $this->activeRates->getRates(
                    $this->variables->stringValueOrDefault($request->getData('dest_country_id'))
                ),
                array_filter(
                    is_array($items) ? $items : [],
                    static fn (mixed $item): bool => $item instanceof AbstractItem
                ),
                $this->variables->intValue($request->getData('store_id') ?? 0),
                $this->getConfigData('unmatched') !== Unmatched::FREE
            );
        } catch (LocalizedException $exception) {
            $this->_logger->error($exception);

            return false;
        }

        if ($price === null) {
            return false;
        }

        // free shipping of the whole cart
        $price = $request->getData('free_shipping') ? 0.0 : $price;

        $method = $this->methodFactory->create();

        $method->setData('carrier', $this->_code);
        $method->setData('carrier_title', $this->getConfigData('title'));
        $method->setData('method', self::METHOD);
        $method->setData('method_title', $this->getConfigData('name'));
        $method->setPrice($price);
        $method->setData('cost', $price);

        $result = $this->resultFactory->create();

        $result->append($method);

        return $result;
    }

    /**
     * Returns the shipping method, for example for cart price rules.
     *
     * @return array<string, mixed>
     */
    public function getAllowedMethods(): array
    {
        return [self::METHOD => $this->getConfigData('name')];
    }
}
