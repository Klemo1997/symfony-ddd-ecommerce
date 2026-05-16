<?php

declare(strict_types=1);

namespace App\Ordering\Domain;

use App\Ordering\Common\Domain\AggregateRoot;
use App\Ordering\Common\Domain\DomainEvent;
use App\Ordering\Common\Domain\Event\OrderPlaced;
use App\Ordering\Common\Domain\Value\CustomerId;
use App\Ordering\Common\Domain\Value\OrderId;
use App\Ordering\Domain\Value\OrderItem;
use DateTimeImmutable;
use DomainException;

final class Order implements AggregateRoot
{
    /**
     * @param OrderItem[] $items
     */
    public function __construct(
        private OrderId $id,
        private OrderStatus $status,
        private array $items,
        private CustomerId $customerId,
        private string $currency,
        private DateTimeImmutable $createdAt,
        private array $recordedEvents = [],
    ) {
        assert(array_all($items, static fn ($item) => $item instanceof OrderItem), 'Expected all items to be OrderItem instances');
    }

    public static function place(
        OrderId $id,
        array $items,
        CustomerId $customerId,
        string $currency,
        DateTimeImmutable $placedAt,
    ): self
    {
        if ($items === []) {
            throw new DomainException('Cannot place an order with no items');
        }

        $order = new self($id, OrderStatus::PLACED, $items, $customerId, $currency, $placedAt);
        $order->recordThat(
            new OrderPlaced(
                $order->id,
                $order->customerId,
                array_map(static fn (OrderItem $item) => ['sku' => $item->getSku(), 'quantity' => $item->getQuantity(), 'unitPrice' => $item->getUnitPrice()], $order->items)
            )
        );

        return $order;
    }

    private function recordThat(DomainEvent $event): void
    {
        $this->recordedEvents[] = $event;
    }

    public function releaseEvents(): array
    {
        $events = $this->recordedEvents;
        $this->recordedEvents = [];
        return $events;
    }

    // For infrastructure and testing purposes

    public function getId(): OrderId
    {
        return $this->id;
    }

    public function getStatus(): OrderStatus
    {
        return $this->status;
    }

    public function getItems(): array
    {
        return $this->items;
    }

    public function getCustomerId(): CustomerId
    {
        return $this->customerId;
    }

    public function getCurrency(): string
    {
        return $this->currency;
    }

    public function getCreatedAt(): DateTimeImmutable
    {
        return $this->createdAt;
    }
}
