<?php

declare(strict_types=1);

namespace App\Ordering\Domain;

enum OrderStatus: string
{
    case PLACED = 'placed';
    case CONFIRMED = 'confirmed';
    case CANCELLED = 'cancelled';
}
