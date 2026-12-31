<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogAttributeShipping\Model\ResourceModel;

use FeWeDev\Base\Variables;
use Infrangible\CatalogAttributeShipping\Model\ActiveRate;
use Infrangible\CatalogAttributeShipping\Model\ActiveRateFactory;
use Magento\Framework\App\ResourceConnection;

/**
 * Reads the active rates.
 */
class ActiveRates
{
    /**
     * @param ResourceConnection $resourceConnection
     * @param ActiveRateFactory $activeRateFactory
     * @param Variables $variables
     */
    public function __construct(
        protected ResourceConnection $resourceConnection,
        protected ActiveRateFactory $activeRateFactory,
        protected Variables $variables
    ) {
    }

    /**
     * Returns the active rates of a country, sorted by their position.
     *
     * @param string $countryId
     *
     * @return ActiveRate[]
     */
    public function getRates(string $countryId): array
    {
        $connection = $this->resourceConnection->getConnection();

        $select = $connection->select();

        $select->from($this->resourceConnection->getTableName(Rate::TABLE));
        $select->where('active = 1');
        $select->where("country_id IS NULL OR country_id = '' OR country_id = ?", $countryId);
        $select->order(['position', 'rate_id']);

        $rates = [];

        foreach ($connection->fetchAll($select) as $row) {
            if (is_array($row)) {
                $price = $row[ 'price' ] ?? 0;

                $rates[] = $this->activeRateFactory->create(
                    [
                        'attributeId' => $this->variables->intValue($row[ 'attribute_id' ] ?? 0),
                        'operator'    => $this->variables->stringValueOrDefault($row[ 'operator' ] ?? null),
                        'value'       => $this->variables->stringValueOrDefault($row[ 'value' ] ?? null),
                        'price'       => is_numeric($price) ? (float)$price : 0.0,
                        'calculation' => $this->variables->stringValueOrDefault($row[ 'calculation' ] ?? null),
                        'isLast'      => (bool)($row[ 'is_last' ] ?? false)
                    ]
                );
            }
        }

        return $rates;
    }
}
