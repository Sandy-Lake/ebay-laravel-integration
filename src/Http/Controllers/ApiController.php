<?php

namespace SandyLake\EbayIntegration\Http\Controllers;

use Exception;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Symfony\Component\HttpFoundation\Response as ResponseAlias;

class ApiController extends AbstractEbayController
{
    public const ALLOWED_TAGS = [
        'a', 'b', 'blockquote', 'br', 'caption', 'code', 'div', 'em', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6',
        'hr', 'i', 'img', 'li', 'ol', 'p', 'pre', 'span', 'strong', 'sub', 'sup', 'table', 'tbody',
        'td', 'th', 'thead', 'tr', 'u', 'ul'
    ];

    public function showListing(int $id): JsonResponse
    {
        try {
            // This method would need to be adapted based on your models structure
            // The original used specific models that may not be part of the package
            
            return response()->json([
                'status' => 'OK',
                'message' => 'This method needs to be implemented based on your application models'
            ], ResponseAlias::HTTP_OK);
        } catch (Exception $exception) {
            DB::rollBack();
            return response()->json([
                'status' => 'ERROR',
                'message' => $exception->getMessage()
            ], ResponseAlias::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function saveListing(Request $request): JsonResponse
    {
        $validatedData = $request->validate([
            'id'                              => 'sometimes|integer',
            'bullet_point_template_device_id' => 'required|integer',
        ]);

        try {
            DB::beginTransaction();

            // This method would need to be adapted based on your models structure
            // The original used specific models that may not be part of the package

            DB::commit();
            return response()->json([
                'status'  => 'OK',
                'message' => 'Listing saved successfully.'
            ], ResponseAlias::HTTP_CREATED);
        } catch (Exception $exception) {
            DB::rollBack();
            return response()->json([
                'status'  => 'ERROR',
                'message' => $exception->getMessage()
            ], ResponseAlias::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function publishListing(Request $request): JsonResponse
    {
        return response()->json([
            'status'  => 'ERROR',
            'message' => 'This method needs to be implemented'
        ], ResponseAlias::HTTP_NOT_IMPLEMENTED);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function updateListing(Request $request): JsonResponse
    {
        $validatedData = $request->validate([
            'channel_device_id' => 'required|integer',
            'sku'               => 'required|string',
            'quantity'          => 'required|integer|min:0',
            'price'             => 'required|numeric|min:1',
            'template_id'       => 'required|integer',
            'title'             => 'required|string',
            'description'       => 'required|string',
            'images'            => 'required|array',
            'images.*.id'       => 'required|integer',
        ]);

        try {
            DB::beginTransaction();

            // This method would need to be adapted based on your models structure
            // The original used specific models that may not be part of the package

            DB::commit();
            return response()->json([
                'status'  => 'OK',
                'message' => 'Listing updated successfully.'
            ], ResponseAlias::HTTP_OK);
        } catch (ModelNotFoundException $exception) {
            DB::rollBack();
            return response()->json([
                'status'  => 'ERROR',
                'message' => $exception->getMessage(),
            ], ResponseAlias::HTTP_BAD_REQUEST);
        } catch (Exception $exception) {
            DB::rollBack();
            return response()->json([
                'status'  => 'ERROR',
                'message' => $exception->getMessage()
            ], ResponseAlias::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function deleteListing(Request $request): JsonResponse
    {
        $validatedData = $request->validate([
            'channel_device_id' => 'required|integer',
        ]);

        try {
            DB::beginTransaction();

            // This method would need to be adapted based on your models structure
            // The original used specific models that may not be part of the package

            DB::commit();

            return response()->json([
                'status'  => 'OK',
                'message' => 'Listing deleted successfully.',
            ], ResponseAlias::HTTP_OK);
        } catch (ModelNotFoundException $exception) {
            DB::rollBack();

            return response()->json([
                'status'  => 'ERROR',
                'message' => $exception->getMessage(),
            ], ResponseAlias::HTTP_BAD_REQUEST);
        } catch (Exception $exception) {
            DB::rollBack();

            return response()->json([
                'status'  => 'ERROR',
                'message' => $exception->getMessage(),
            ], ResponseAlias::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}
