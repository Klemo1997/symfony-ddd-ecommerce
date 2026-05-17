<?php

declare(strict_types=1);

namespace App\Ordering\Infrastructure;

use App\Common\Domain\Value\CustomerId;
use App\Common\Domain\Value\OrderId;
use App\Ordering\Domain\Order;
use App\Ordering\Domain\OrderRepository;
use App\Ordering\Domain\Value\OrderItem;
use App\Ordering\Infrastructure\Entity\OrderEntity;
use Doctrine\ORM\EntityManagerInterface;

final readonly class DoctrineOrderRepository implements OrderRepository
{
    public function __construct(private EntityManagerInterface $em) {}

    public function save(Order $order): void
    {
        $entity = new OrderEntity();
        $entity->id = $order->getId()->toString();
        $entity->status = $order->getStatus();
        $entity->customerId = $order->getCustomerId()->toString();
        $entity->currency = $order->getCurrency();
        $entity->createdAt = $order->getCreatedAt();
        $entity->items = array_map(
            static fn (OrderItem $item) => [
                'sku' => $item->getSku(),
                'quantity' => $item->getQuantity(),
                'unitPrice' => $item->getUnitPrice(),
            ],
            $order->getItems(),
        );

        $this->em->persist($entity);
        $this->em->flush();
    }

    public function get(OrderId $id): ?Order
    {
        $entity = $this->em->find(OrderEntity::class, $id->toString());
        if ($entity === null) {
            return null;
        }

        $items = array_map(
            static fn (array $item) => new OrderItem($item['sku'], $item['quantity'], $item['unitPrice']),
            $entity->items,
        );

        return new Order(
            OrderId::fromString($entity->id),
            $entity->status,
            $items,
            CustomerId::fromString($entity->customerId),
            $entity->currency,
            $entity->createdAt,
        );
    }
}
