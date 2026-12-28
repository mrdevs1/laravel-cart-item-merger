<?php

namespace CartItemMerger;

use InvalidArgumentException;

class CartItemMerger
{
    private int $maxQuantity;

    public function __construct(int $maxQuantity = 99)
    {
        if ($maxQuantity < 1) {
            throw new InvalidArgumentException(
                'Maximum quantity must be at least 1.'
            );
        }

        $this->maxQuantity = $maxQuantity;
    }

    public function merge(array $items): array
    {
        $merged = [];
        $positions = [];

        foreach ($items as $item) {
            $this->validateItem($item);

            $key = $this->createKey($item);

            if (! array_key_exists($key, $positions)) {
                $item['quantity'] = min(
                    $item['quantity'],
                    $this->maxQuantity
                );

                $positions[$key] = count($merged);
                $merged[] = $item;

                continue;
            }

            $index = $positions[$key];

            $merged[$index]['quantity'] = min(
                $merged[$index]['quantity'] + $item['quantity'],
                $this->maxQuantity
            );
        }

        return array_values($merged);
    }

    private function validateItem(mixed $item): void
    {
        if (! is_array($item)) {
            throw new InvalidArgumentException(
                'Each cart item must be an array.'
            );
        }

        if (
            ! array_key_exists('product_id', $item)
            || ! is_int($item['product_id'])
            || $item['product_id'] < 1
        ) {
            throw new InvalidArgumentException(
                'Each cart item must have a valid product ID.'
            );
        }

        if (
            ! array_key_exists('quantity', $item)
            || ! is_int($item['quantity'])
            || $item['quantity'] < 1
        ) {
            throw new InvalidArgumentException(
                'Each cart item must have a positive integer quantity.'
            );
        }

        if (
            array_key_exists('variant_id', $item)
            && $item['variant_id'] !== null
            && (
                ! is_int($item['variant_id'])
                || $item['variant_id'] < 1
            )
        ) {
            throw new InvalidArgumentException(
                'Variant ID must be a positive integer or null.'
            );
        }
    }

    private function createKey(array $item): string
    {
        return $item['product_id']
            . ':'
            . ($item['variant_id'] ?? 'no-variant');
    }
}
