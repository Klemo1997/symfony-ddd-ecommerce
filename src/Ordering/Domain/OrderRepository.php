<?php

declare(strict_types=1);

namespace App\Ordering\Domain;

use App\Common\Domain\Value\OrderId;

interface OrderRepository
{
    public function save(Order $order): void;

    public function get(OrderId $id): ?Order;
}
