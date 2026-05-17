<?php

declare(strict_types=1);

namespace App\Tests\Ordering\Domain;

use App\Common\Domain\Event\OrderPlaced;
use App\Common\Domain\Value\CustomerId;
use App\Common\Domain\Value\OrderId;
use App\Ordering\Domain\Order;
use App\Ordering\Domain\OrderStatus;
use App\Ordering\Domain\Value\OrderItem;
use DateTimeImmutable;
use DomainException;
use PHPUnit\Framework\TestCase;

final class OrderTest extends TestCase
{
    private const string ORDER_ID = '162346d5-4988-49f5-af81-55eccd5e5d5c';
    private const string CUSTOMER_ID = '5fb45dec-7c8a-4771-80cc-cdd43dcbbe85';
    private const string CURRENCY = 'EUR';

    public function testPlacementWithoutItems(): void
    {
        $this->expectException(DomainException::class);
        $this->placeOrderWithItems([]);
    }

    public function testPlacementWithSingleItem(): void
    {
        $order = $this->placeOrderWithItems([new OrderItem('CHAIR-123', 1, 25)]);

        self::assertSame(OrderStatus::PLACED, $order->getStatus());

        $expectedEvent = new OrderPlaced(OrderId::fromString(self::ORDER_ID), CustomerId::fromString(self::CUSTOMER_ID), [['sku' => 'CHAIR-123', 'quantity' => 1, 'unitPrice' => 25.00]]);

        self::assertEquals([$expectedEvent], $order->releaseEvents());
    }

    public function testTotalAmountSumsItemQuantitiesAndPrices(): void
    {
        $order = $this->placeOrderWithItems([
            new OrderItem('CHAIR-123', 2, 25),
            new OrderItem('TABLE-456', 1, 100),
        ]);

        self::assertSame(150, $order->totalAmount());
    }

    /**
     * @param OrderItem[] $items
     */
    public function placeOrderWithItems(array $items): Order
    {
        return Order::place(
            OrderId::fromString(self::ORDER_ID),
            $items,
            CustomerId::fromString(self::CUSTOMER_ID),
            self::CURRENCY,
            new DateTimeImmutable('2026-01-01 16:45:01'),
        );
    }
}
