<?php

declare(strict_types=1);

namespace App\Ordering\Application\EventHandler;

use App\Common\Domain\Event\OrderPlaced;
use Psr\Log\LoggerInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final readonly class LogOrderPlaced
{
    public function __construct(private LoggerInterface $logger) {}

    public function __invoke(OrderPlaced $event): void
    {
        $this->logger->info('Received domain event', [
            'event' => OrderPlaced::eventName(),
            'orderId' => $event->orderId->toString(),
            'customerId' => $event->customerId->toString(),
            'itemCount' => count($event->items),
        ]);
    }
}
