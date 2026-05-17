<?php

declare(strict_types=1);

namespace App\Ordering\Application\PlaceOrder;

use App\Common\Domain\Value\CustomerId;
use App\Common\Domain\Value\OrderId;
use App\Ordering\Domain\Order;
use App\Ordering\Domain\OrderRepository;
use App\Ordering\Domain\Value\OrderItem;
use DateTimeImmutable;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Messenger\MessageBusInterface;

final readonly class PlaceOrderService
{
    public function __construct(
        private OrderRepository $orders,
        private MessageBusInterface $messageBus,
        private EntityManagerInterface $em,
    ) {}

    public function placeOrder(PlaceOrderCommand $command): string
    {
        return $this->em->wrapInTransaction(function () use ($command): string {
            $items = array_map(
                static fn (array $i) => new OrderItem($i['sku'], $i['quantity'], $i['unitPrice']),
                $command->items,
            );

            $order = Order::place(
                OrderId::generate(),
                $items,
                CustomerId::fromString($command->customerId),
                $command->currency,
                new DateTimeImmutable(),
            );

            $this->orders->save($order);

            foreach ($order->releaseEvents() as $event) {
                $this->messageBus->dispatch($event);
            }

            return $order->getId()->toString();
        });
    }
}
