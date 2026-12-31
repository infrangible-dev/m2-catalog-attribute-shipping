# Infrangible Catalog Attribute Shipping

A shipping method whose price depends on the attributes of the products in the cart: a surcharge for bulky goods, a
higher price for products over 31.5 kg or a special price for a brand.

## Rates

The rates are managed under Infrangible Solutions > Attribute Shipping:

| Field                      | Meaning                                                                         |
|----------------------------|---------------------------------------------------------------------------------|
| Destination Country        | Country of the shipping address. Empty: all countries                           |
| Attribute, Operator, Value | Which products the rate applies to                                              |
| Shipping Price             | In the base currency of the website                                             |
| Calculation                | Per piece, per product in the cart regardless of its quantity, or once per cart |
| Position                   | The rates are checked in this order for every product                           |
| Stop After Match           | The following rates are not added for the same product                          |
| Active                     | Turns the rate on or off                                                        |

The prices of all matching rates of all products are added up.

Example: a parcel costs 5.90 per cart, a bulky product additionally 25.00 per piece.

| Attribute | Operator                 | Value | Shipping Price | Calculation   |
|-----------|--------------------------|-------|----------------|---------------|
| Weight    | is less than or equal to | 1000  | 5.90           | Once per cart |
| Bulky     | is                       | Yes   | 25.00          | Per piece     |

## Behavior

- **Products without rate:** by default, the shipping method is not offered if one of the products has no rate. It can
  also ship these products for free. If none of the products has a rate, the method is never offered.
- **Configurable products and bundles:** the selected variant or one of the bundled products has to match. A variant
  without a value uses the one of its configurable product.
- **Free shipping** of cart price rules applies to the single products or the whole cart.
- **Virtual and downloadable products** are ignored.

## Configuration

Stores > Configuration > Sales > Delivery Methods > Attribute Shipping: enable the method, set its title and name, the
countries, the position and what happens with products without rate. The method is disabled by default.

## Requirements

- Magento Open Source or Adobe Commerce 2.4.6 or newer
- PHP 8.1 or newer

## Installation

```bash
composer require infrangible/m2-catalog-attribute-shipping
bin/magento module:enable Infrangible_CatalogAttributeShipping
bin/magento setup:upgrade
```

In production mode, also run `bin/magento setup:di:compile`.

## License

Infrangible Catalog Attribute Shipping is licensed under the MIT License - see the LICENSE file for details.
