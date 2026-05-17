<?php

declare(strict_types=1);

namespace App\Ordering\Infrastructure;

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
}
