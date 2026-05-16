<?php

declare(strict_types=1);

namespace App\Ordering\Common\Domain;

interface DomainEvent
{
    /**
     * Must not be changed and must be used to derive an event type, this prevents invalidating payloads when renaming the event class
     */
    public static function eventName(): string;
}
