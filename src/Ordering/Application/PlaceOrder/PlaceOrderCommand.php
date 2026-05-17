<?php

declare(strict_types=1);

namespace App\Ordering\Application\PlaceOrder;

final readonly class PlaceOrderCommand
{
    /**
     * @param list<array{sku: string, quantity: int, unitPrice: int}> $items
     */
    public function __construct(
        public string $customerId,
        public string $currency,
        public array $items,
    ) {}
}
