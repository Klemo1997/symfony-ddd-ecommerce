<?php

declare(strict_types=1);

namespace App\Ordering\Common\Domain;

interface AggregateRoot
{
    /** @return DomainEvent[] */
    public function releaseEvents(): array;
}
