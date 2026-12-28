# Laravel Cart Item Merger

A reusable Laravel package for merging duplicate cart items.

It helps e-commerce applications combine guest cart and authenticated user cart items without creating duplicate product entries.

## Features

- Merge duplicate products.
- Identify products by product ID and variant ID.
- Keep different variants separate.
- Combine quantities for matching items.
- Enforce a configurable maximum quantity.
- Preserve additional cart item attributes.
- Validate product IDs, variant IDs, and quantities.

## Requirements

- PHP 8.1 or higher
- Laravel 10, 11, or 12

## Installation

Install the package using Composer:

```bash
composer require your-vendor/laravel-cart-item-merger
```

Replace `your-vendor` with your actual Composer vendor name before publishing.

Laravel package auto-discovery registers the service provider.

## Configuration

Publish the configuration file:

```bash
php artisan vendor:publish --tag=cart-merger-config
```

The configuration file is:

```text
config/cart-merger.php
```

Default configuration:

```php
return [
    'max_quantity' => 99,
];
```

## Usage

Inject the merger into your controller or service:

```php
use CartItemMerger\CartItemMerger;

class CartController
{
    public function merge(CartItemMerger $merger)
    {
        $items = [
            [
                'product_id' => 1,
                'variant_id' => 10,
                'quantity' => 2,
            ],
            [
                'product_id' => 1,
                'variant_id' => 10,
                'quantity' => 3,
            ],
            [
                'product_id' => 2,
                'quantity' => 1,
            ],
        ];

        $mergedItems = $merger->merge($items);

        return response()->json([
            'items' => $mergedItems,
        ]);
    }
}
```

## Example Result

The two entries for product ID 1 and variant ID 10 are combined into one item with a quantity of 5.

Different products and variants remain separate.

## Validation

The merger validates:

- Product ID must be a positive integer.
- Quantity must be a positive integer.
- Variant ID must be a positive integer or null.
- Every cart item must be an array.

Invalid items throw an `InvalidArgumentException`.

## Important Notes

This package only handles cart item merging.

It does not manage:

- Cart database storage.
- Product stock validation.
- Price calculation.
- Discount calculation.
- Checkout processing.
- Guest or authenticated user sessions.

Your application should perform stock and price validation before checkout.

## Running Tests

Install development dependencies:

```bash
composer install
```

Run PHPUnit:

```bash
vendor/bin/phpunit
```

## License

This package is open-source software licensed under the MIT license.
