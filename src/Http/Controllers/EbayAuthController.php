<?php

namespace SandyLake\EbayIntegration\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use SandyLake\EbayIntegration\Services\EbayAuthService;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;
use Exception;

class EbayAuthController extends AbstractEbayController
{
    private EbayAuthService $ebayAuthService;

    public function __construct(EbayAuthService $ebayAuthService)
    {
        $this->ebayAuthService = $ebayAuthService;
    }

    /**
     * Redirect user to eBay Authorization URL
     */
    public function redirectToEbay(): JsonResponse
    {
        try {
            $authUrl = $this->ebayAuthService->generateUserAuthorizationUrl(config("ebay.default_scopes"));

            return response()->json(['url' => $authUrl]);
        } catch (Exception $e) {
            Log::channel('ebay_token_logs')->error('Exception in redirectToEbay: ' . $e->getMessage());
            return response()->json(['error' => 'Exception in redirectToEbay: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Handle eBay callback after user grants permission
     */
    public function handleCallback(Request $request): Response
    {
        if ($request->has('code')) {
            $code = $request->query('code');

            $tokenResponse = $this->ebayAuthService->exchangeCodeForAccessToken($code);

            if (isset($tokenResponse['access_token'])) {
                return response()->view('ebay.callback', [
                    'success' => true
                ]);
            }
            Log::channel('ebay_token_logs')->error('Ebay handleCallback failed response');
            return response()->view('ebay.callback', [
                'success' => false,
                'error'   => $tokenResponse['error'] ?? 'Failed to retrieve token'
            ]);
        }
        Log::channel('ebay_token_logs')->error('Ebay Authorization failed: Missing code');
        return response()->view('ebay.callback', [
            'success' => false,
            'error'   => 'Authorization failed: Missing code'
        ]);
    }

    /**
     * Get application token (client_credentials).
     */
    public function getAppToken(): JsonResponse
    {
        // Get a valid access token (refreshes if necessary)
        $token = $this->ebayAuthService->getAccessToken();

        if (!empty($token['access_token'])) {
            return response()->json([
                'message'      => 'Application token retrieved successfully',
                'access_token' => $token['access_token'],
                'expires_in'   => $token['expires_in'],
            ]);
        }

        Log::error('Ebay Failed to retrieve application token');

        return response()->json([
            'error'   => 'Failed to retrieve application token',
            'details' => 'No valid token found, and refresh attempt failed'
        ], 400);
    }

    /**
     * Refresh access token using stored refresh token
     */
    public function refreshToken(): JsonResponse
    {
        $refreshToken = $this->ebayAuthService->getRefreshToken();

        if (!$refreshToken) {
            Log::info('Ebay error: No refresh token available');
            return response()->json(['error' => 'No refresh token available'], 400);
        }

        $tokenResponse = $this->ebayAuthService->refreshAccessToken(config("ebay.default_scopes"));

        if (isset($tokenResponse['access_token'])) {
            return response()->json([
                'message'       => 'Token refreshed successfully',
                'access_token'  => $tokenResponse['access_token'],
                'expires_in'    => $tokenResponse['expires_in'],
                'refresh_token' => $tokenResponse['refresh_token'] ?? $refreshToken,
            ]);
        }

        Log::info('Ebay Failed to refresh token');
        return response()->json([
            'error'   => 'Failed to refresh token',
            'details' => $tokenResponse['error'] ?? 'Unknown error'
        ], 400);
    }

    public function getTokenStatisticData(): JsonResponse
    {
        return response()->json(['data' => $this->ebayAuthService->getTokenStatisticData()]);
    }
}
