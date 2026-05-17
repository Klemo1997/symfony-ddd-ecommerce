<?php

declare(strict_types=1);

namespace App\Tests\Ordering\Presentation;

use App\Common\Domain\Event\OrderPlaced;
use Doctrine\ORM\EntityManagerInterface;
use PHPUnit\Framework\Attributes\Depends;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\Messenger\Transport\InMemory\InMemoryTransport;

final class OrderControllerTest extends WebTestCase
{
    private const string CUSTOMER_ID = '5fb45dec-7c8a-4771-80cc-cdd43dcbbe85';
    private const array ITEMS = [
        ['sku' => 'CHAIR-123', 'quantity' => 2, 'unitPrice' => 25],
        ['sku' => 'TABLE-321', 'quantity' => 1, 'unitPrice' => 100]
    ];
    private const int TOTAL = 150;
    const string CURRENCY = 'EUR';

    private KernelBrowser $client;

    public static function setUpBeforeClass(): void
    {
        parent::setUpBeforeClass();
        self::bootKernel();
        self::getContainer()->get(EntityManagerInterface::class)
            ->getConnection()
            ->executeStatement('TRUNCATE TABLE orders');
        self::ensureKernelShutdown();
    }

    protected function setUp(): void
    {
        parent::setUp();
        $this->client = static::createClient();
    }

    public function testGetUnknownOrderReturns404(): void
    {
        $this->client->request('GET', '/order/00000000-0000-0000-0000-000000000000');

        self::assertResponseStatusCodeSame(404);
    }

    public function testPlaceOrderPersistsOrderAndEmitsEvent(): string
    {
        $this->client->request('POST', '/order',
            server: ['CONTENT_TYPE' => 'application/json'],
            content: json_encode([
                'customerId' => self::CUSTOMER_ID,
                'currency' => self::CURRENCY,
                'items' => self::ITEMS,
            ], JSON_THROW_ON_ERROR),
        );
        $body = json_decode($this->client->getResponse()->getContent(), true, flags: JSON_THROW_ON_ERROR);

        self::assertResponseStatusCodeSame(201);
        self::assertArrayHasKey('orderId', $body);

        $orderId = $body['orderId'];
        $transport = static::getContainer()->get('messenger.transport.async');
        self::assertInstanceOf(InMemoryTransport::class, $transport);

        $sent = $transport->getSent();
        self::assertCount(1, $sent);

        $event = $sent[0]->getMessage();
        self::assertInstanceOf(OrderPlaced::class, $event);
        self::assertSame($orderId, $event->orderId->toString());
        self::assertSame(self::CUSTOMER_ID, $event->customerId->toString());
        self::assertSame('ordering.order_placed', OrderPlaced::eventName());

        return $orderId;
    }

    #[Depends('testPlaceOrderPersistsOrderAndEmitsEvent')]
    public function testPersistedOrderCanBeRetrievedById(string $orderId): void
    {
        $this->client->request('GET', '/order/' . $orderId);

        self::assertResponseStatusCodeSame(200);
        $body = json_decode($this->client->getResponse()->getContent(), true, flags: JSON_THROW_ON_ERROR);

        self::assertSame($orderId, $body['id']);
        self::assertSame('placed', $body['status']);
        self::assertSame(self::CUSTOMER_ID, $body['customerId']);
        self::assertSame(self::CURRENCY, $body['currency']);
        self::assertSame(self::ITEMS, $body['items']);
        self::assertSame(self::TOTAL, $body['total']);
    }
}
