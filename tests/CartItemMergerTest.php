<?php

namespace CartItemMerger\Tests;

use CartItemMerger\CartItemMerger;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class CartItemMergerTest extends TestCase
{
    private CartItemMerger $merger;

    protected function setUp(): void
    {
        parent::setUp();

        $this->merger = new CartItemMerger(99);
    }

    public function test_it_merges_duplicate_products(): void
    {
        $items = [
            ['product_id' => 1, 'quantity' => 2],
            ['product_id' => 1, 'quantity' => 3],
        ];

        $result = $this->merger->merge($items);

        $this->assertCount(1, $result);
        $this->assertSame(5, $result[0]['quantity']);
    }

    public function test_it_keeps_different_products_separate(): void
    {
        $items = [
            ['product_id' => 1, 'quantity' => 2],
            ['product_id' => 2, 'quantity' => 3],
        ];

        $result = $this->merger->merge($items);

        $this->assertCount(2, $result);
    }

    public function test_it_keeps_different_variants_separate(): void
    {
        $items = [
            [
                'product_id' => 1,
                'variant_id' => 10,
                'quantity' => 2,
            ],
            [
                'product_id' => 1,
                'variant_id' => 20,
                'quantity' => 3,
            ],
        ];

        $result = $this->merger->merge($items);

        $this->assertCount(2, $result);
    }

    public function test_it_merges_items_with_the_same_variant(): void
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
                'quantity' => 4,
            ],
        ];

        $result = $this->merger->merge($items);

        $this->assertCount(1, $result);
        $this->assertSame(6, $result[0]['quantity']);
    }

    public function test_it_keeps_variant_and_non_variant_items_separate(): void
    {
        $items = [
            ['product_id' => 1, 'quantity' => 2],
            [
                'product_id' => 1,
                'variant_id' => 10,
                'quantity' => 3,
            ],
        ];

        $result = $this->merger->merge($items);

        $this->assertCount(2, $result);
    }

    public function test_it_limits_merged_quantity(): void
    {
        $items = [
            ['product_id' => 1, 'quantity' => 70],
            ['product_id' => 1, 'quantity' => 50],
        ];

        $result = $this->merger->merge($items);

        $this->assertSame(99, $result[0]['quantity']);
    }

    public function test_it_preserves_additional_item_attributes(): void
    {
        $items = [
            [
                'product_id' => 1,
                'quantity' => 2,
                'name' => 'Leather Shoe',
                'price' => 2160,
            ],
            [
                'product_id' => 1,
                'quantity' => 3,
                'name' => 'Leather Shoe',
                'price' => 2160,
            ],
        ];

        $result = $this->merger->merge($items);

        $this->assertSame('Leather Shoe', $result[0]['name']);
        $this->assertSame(2160, $result[0]['price']);
        $this->assertSame(5, $result[0]['quantity']);
    }

    public function test_it_returns_an_empty_array_for_empty_cart(): void
    {
        $this->assertSame([], $this->merger->merge([]));
    }

    public function test_it_rejects_invalid_product_id(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->merger->merge([
            ['product_id' => 0, 'quantity' => 2],
        ]);
    }

    public function test_it_rejects_invalid_quantity(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->merger->merge([
            ['product_id' => 1, 'quantity' => 0],
        ]);
    }

    public function test_it_rejects_invalid_variant_id(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->merger->merge([
            [
                'product_id' => 1,
                'variant_id' => 'invalid',
                'quantity' => 2,
            ],
        ]);
    }

    public function test_it_rejects_non_array_cart_items(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->merger->merge(['invalid-item']);
    }

    public function test_it_rejects_invalid_maximum_quantity(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new CartItemMerger(0);
    }
}
