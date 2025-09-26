<?php

namespace SandyLake\EbayIntegration\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;

abstract class AbstractEbayController extends Controller
{
    public function response(array $data): JsonResponse
    {
        $statusCode = $data['status_code'] ?? 200;  // Use error's status_code if exists, otherwise default to 200
        return response()->json($data, $statusCode);
    }
}
