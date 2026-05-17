<?php

declare(strict_types=1);

namespace App\Ordering\Presentation;

use App\Ordering\Application\GetOrder\GetOrderService;
use App\Ordering\Application\PlaceOrder\PlaceOrderCommand;
use App\Ordering\Application\PlaceOrder\PlaceOrderService;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class OrderController
{
    #[Route('/order', methods: ['POST'])]
    public function place(Request $request, PlaceOrderService $service): JsonResponse
    {
        $body = json_decode($request->getContent(), true, flags: JSON_THROW_ON_ERROR);

        $orderId = $service->placeOrder(new PlaceOrderCommand(
            customerId: $body['customerId'],
            currency: $body['currency'],
            items: $body['items'],
        ));

        return new JsonResponse(['orderId' => $orderId], Response::HTTP_CREATED);
    }

    #[Route('/order/{id}', methods: ['GET'])]
    public function get(string $id, GetOrderService $service): JsonResponse
    {
        $data = $service->getOrder($id);

        return $data === null
            ? new JsonResponse(['error' => 'Order not found'], Response::HTTP_NOT_FOUND)
            : new JsonResponse($data);
    }
}
