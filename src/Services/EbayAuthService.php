<?php

namespace SandyLake\EbayIntegration\Services;

use SandyLake\EbayIntegration\Repositories\EbayTokenRepository;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;

class EbayAuthService
{
    private Client $client;
    private string $clientId;
    private string $clientSecret;
    private string $redirectUri;
    private string $environment;
    private EbayTokenRepository $tokenRepository;

    /**
     * @param EbayTokenRepository $tokenRepository
     */
    public function __construct(EbayTokenRepository $tokenRepository)
    {
        $this->client          = new Client();
        $this->clientId        = config('ebay.credentials.app_id');
        $this->clientSecret    = config('ebay.credentials.cert_id');
        $this->redirectUri     = config('ebay.credentials.redirect_uri');
        $this->environment     = config('ebay.environment', 'production');
        $this->tokenRepository = $tokenRepository;
    }

    /**
     * Get the OAuth token endpoint based on the environment.
     */
    private function getTokenUrl(): string
    {
        return config("ebay.oauth.api.{$this->environment}");
    }

    /**
     * Get the user authorization URL for login and consent.
     */
    public function generateUserAuthorizationUrl(
        array $scopes  = [],
        string $state  = null,
        string $prompt = null
    ): string
    {
        $baseUrl     = config("ebay.oauth.web.{$this->environment}");
        $scopeString = implode('%20', $scopes);
        $queryParams = http_build_query([
            'client_id'     => $this->clientId,
            'redirect_uri'  => $this->redirectUri,
            'response_type' => 'code',
            'scope'         => $scopeString,
            'state'         => $state,
            'prompt'        => $prompt
        ]);

        return "{$baseUrl}?{$queryParams}";
    }

    /**
     * Exchange an authorization code for an access token.
     */
    public function exchangeCodeForAccessToken(string $code): ?array
    {
        $url = $this->getTokenUrl();

        $formParams = [
            'grant_type'   => 'authorization_code',
            'code'         => $code,
            'redirect_uri' => $this->redirectUri
        ];

        return $this->sendTokenRequest($url, $formParams);
    }

    /**
     * Refresh the access token using the refresh token.
     */
    public function refreshAccessToken(array $scopes = []): ?array
    {
        $refreshToken = $this->tokenRepository->getLatestRefreshToken()?->refresh_token;

        if (!$refreshToken) {
            return null;
        }

        $url = $this->getTokenUrl();
        $scopeString = implode('%20', $scopes);

        $formParams = [
            'grant_type'    => 'refresh_token',
            'refresh_token' => $refreshToken,
            'scope'         => $scopeString
        ];

        return $this->sendTokenRequest($url, $formParams);
    }

    /**
     * Get an application access token (client credentials flow).
     */
    public function getApplicationToken(array $scopes = []): ?array
    {
        $url = $this->getTokenUrl();
        $scopeString = implode('%20', $scopes);

        $formParams = [
            'grant_type' => 'client_credentials',
            'scope'      => $scopeString
        ];

        return $this->sendTokenRequest($url, $formParams);
    }

    /**
     * Sends a token request to eBay's OAuth endpoint and stores it.
     */
    private function sendTokenRequest(string $url, array $formParams): ?array
    {
        $headers = [
            'Authorization' => 'Basic ' . base64_encode("{$this->clientId}:{$this->clientSecret}"),
            'Content-Type'  => 'application/x-www-form-urlencoded'
        ];

        try {
            $response = $this->client->post($url, [
                'form_params' => $formParams,
                'headers'     => $headers
            ]);

            $responseBody = json_decode($response->getBody()->getContents(), true);

            $this->tokenRepository->saveToken($responseBody);

            Log::info(
                'Successful response for eBay Auth token with params:',
                ['grant_type' => $formParams['grant_type']]
            );

            return $responseBody;
        } catch (GuzzleException $e) {

            $errorDetails = json_decode($e->getMessage(), true);

            if (isset($errorDetails['error'])) {
                $errorMessage = $errorDetails['error'];
                if (isset($errorDetails['error_description'])) {
                    $errorMessage .= $errorDetails['error_description'];
                }
            } else {
                $errorMessage = $e->getMessage();
            }

            Log::error('EbayAuthService@sendTokenRequest exception: ', ['error' => $errorMessage]);
            return ['error' => $errorMessage];
        }
    }

    /**
     * Get a valid access token from the database or refresh it if expired.
     */
    public function getAccessToken(): array
    {
        $token = $this->tokenRepository->getValidToken();

        if (!$token) {
            return $this->refreshAccessToken();
        }

        return $token->toArray();
    }

    /**
     * Get the stored refresh token.
     */
    public function getRefreshToken(): Model|null
    {
        return $this->tokenRepository->getLatestRefreshToken();
    }

    /**
     * Get the token statistic data.
     */
    public function getTokenStatisticData(): Collection|null
    {
        $tokenData = $this->tokenRepository->getRefreshToken();
        if (!$tokenData) {
            return null;
        }

        return collect([
            'access_token_expires_at'  => $tokenData['expires_at'],
            'refresh_token_expires_at' => $tokenData['refresh_token_expires_at'],
        ]);
    }
}
