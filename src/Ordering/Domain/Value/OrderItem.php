<?php

declare(strict_types=1);

namespace App\Ordering\Domain\Value;

final class OrderItem
{
    public function __construct(
        private string $sku,
        private int $quantity,
        private int $unitPrice,
    ) {
        assert($sku !== '', 'SKU must be a non-empty string');
        assert($quantity > 0, 'Quantity must be greater than 0');
        assert($unitPrice >= 0, 'Unit price must be greater or equal than 0');
    }

    public function getSku(): string
    {
        return $this->sku;
    }

    public function getQuantity(): int
    {
        return $this->quantity;
    }

    public function getUnitPrice(): int
    {
        return $this->unitPrice;
    }
}
