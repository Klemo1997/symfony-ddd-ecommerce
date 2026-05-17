<?php

declare(strict_types=1);

namespace App\Ordering\Infrastructure\Entity;

use App\Ordering\Domain\OrderStatus;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'orders')]
class OrderEntity
{
    #[ORM\Id]
    #[ORM\Column(type: 'guid')]
    public string $id;

    #[ORM\Column(enumType: OrderStatus::class)]
    public OrderStatus $status;

    #[ORM\Column(type: 'guid')]
    public string $customerId;

    #[ORM\Column(length: 3)]
    public string $currency;

    #[ORM\Column(type: 'datetime_immutable')]
    public \DateTimeImmutable $createdAt;

    /** @var list<array{sku: string, quantity: int, unitPrice: int}> */
    #[ORM\Column(type: 'json')]
    public array $items;
}
