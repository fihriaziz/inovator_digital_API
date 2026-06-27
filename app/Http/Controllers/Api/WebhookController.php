<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ShopeeOrderWebhookRequest;
use App\Services\OrderWebhookService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WebhookController extends Controller
{
    protected OrderWebhookService $orderService;

    public function __construct(OrderWebhookService $orderService)
    {
        $this->orderService = $orderService;
    }

    public function handleShopeeOrder(ShopeeOrderWebhookRequest $request): JsonResponse
    {
        try {
            $result = $this->orderService->processShopeeOrder($request->validated());

            return response()->json([
                'status' => 'success',
                'message' => 'Order processed and stock deducted successfully.',
                'data' => $result
            ], 201);

        } catch (Exception $e) {
            $statusCode = in_array($e->getCode(), [400, 409, 422]) ? $e->getCode() : 400;

            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], $statusCode);
        }
    }
}
