<?php

declare(strict_types=1);

namespace App\Ordering\Application\GetOrder;

use App\Common\Domain\Value\OrderId;
use App\Ordering\Domain\OrderRepository;
use App\Ordering\Domain\Value\OrderItem;
use DateTimeInterface;

final readonly class GetOrderService
{
    public function __construct(private OrderRepository $orders) {}

    /**
     * @return array<string, mixed>|null
     */
    public function getOrder(string $id): ?array
    {
        $order = $this->orders->get(OrderId::fromString($id));

        if ($order === null) {
            return null;
        }

        return [
            'id' => $order->getId()->toString(),
            'status' => $order->getStatus()->value,
            'customerId' => $order->getCustomerId()->toString(),
            'currency' => $order->getCurrency(),
            'createdAt' => $order->getCreatedAt()->format(DateTimeInterface::ATOM),
            'items' => array_map(
                static fn (OrderItem $item) => [
                    'sku' => $item->getSku(),
                    'quantity' => $item->getQuantity(),
                    'unitPrice' => $item->getUnitPrice(),
                ],
                $order->getItems(),
            ),
            'total' => $order->totalAmount(),
        ];
    }
}
