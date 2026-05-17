<?php

declare(strict_types=1);

namespace App\Common\Domain\Event;

use App\Common\Domain\DomainEvent;
use App\Common\Domain\Value\CustomerId;
use App\Common\Domain\Value\OrderId;
use Override;

final readonly class OrderPlaced implements DomainEvent
{
    /**
     * @param array<array{sku: string, quantity: positive-int, unitPrice: non-negative-int}> $items
     */
    public function __construct(
        public OrderId $orderId,
        public CustomerId $customerId,
        public array $items,
    ) {
        assert(array_all($items, fn ($item) => $this->assertItemIsValid($item)));
    }

    #[Override]
    public static function eventName(): string
    {
        return 'ordering.order_placed';
    }

    private function assertItemIsValid(array $item): bool
    {
        assert(array_key_exists('sku', $item));
        assert(array_key_exists('quantity', $item));
        assert(array_key_exists('unitPrice', $item));
        return true;
    }
}
