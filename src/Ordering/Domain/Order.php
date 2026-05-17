<?php

declare(strict_types=1);

namespace App\Ordering\Domain;

use App\Common\Domain\AggregateRoot;
use App\Common\Domain\DomainEvent;
use App\Common\Domain\Event\OrderPlaced;
use App\Common\Domain\Value\CustomerId;
use App\Common\Domain\Value\OrderId;
use App\Ordering\Domain\Value\OrderItem;
use DateTimeImmutable;
use DomainException;
use Ramsey\Uuid\Uuid;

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
        array $items,
        CustomerId $customerId,
        string $currency,
        DateTimeImmutable $placedAt,
    ): self
    {
        if ($items === []) {
            throw new DomainException('Cannot place an order with no items');
        }

        $id = OrderId::fromString(Uuid::uuid4()->toString());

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
