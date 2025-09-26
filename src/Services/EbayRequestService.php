<?php

namespace SandyLake\EbayIntegration\Services;

use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;
use Psr\Http\Message\ResponseInterface;
use GuzzleHttp\Exception\GuzzleException;
use GuzzleHttp\Exception\RequestException;

class EbayRequestService
{
    private Client $client;
    private EbayAuthService $authService;

    const GET_METHOD    = 'GET';
    const POST_METHOD   = 'POST';
    const PUT_METHOD    = 'PUT';
    const DELETE_METHOD = 'DELETE';
    private string $baseUrl;
    private string $environment;

    public function __construct(EbayAuthService $authService, string $baseUrl)
    {
        $this->baseUrl = rtrim($baseUrl, '/');
        $this->client = new Client([
            'base_uri' => $baseUrl
        ]);
        $this->authService = $authService;
        $this->environment = config('app.env', 'production');
    }

    /**
     * Makes a request to eBay API with authentication and error handling.
     *
     * @param string $method
     * @param string $endpoint
     * @param array $data
     * @param array $extraHeaders
     * @return array
     */
    public function createRequest(
        string $method,
        string $endpoint,
        array $data = [],
        array $extraHeaders = []
    ): array
    {
        $accessToken = $this->authService->getAccessToken();

        $headers = [
            'Authorization' => "Bearer {$accessToken['access_token']}",
            'Content-Type'  => 'application/json',
            'Accept'        => 'application/json',
        ];

        if (!empty($extraHeaders)) {
            $headers = array_merge($headers, $extraHeaders);
        }

        $options = [
            'headers' => $headers,
        ];

        if (!empty($data)) {
            $options['json'] = $data;
        }

        Log::info("eBay API {$method} Request to the route {$endpoint}:");

        try {
            $response = $this->client->request($method, $endpoint, $options);
            $statusCode = $response->getStatusCode();

            // Handle 204 No Content explicitly
            if ($statusCode === 204) {
                Log::notice("eBay API: Successful response for the request to {$endpoint} but without content inside.");
                return [
                    'status'      => 'Success',
                    'status_code' => 204,
                    'data'        => [],
                ];
            }

            // Decode JSON response if available without consuming the stream (i.e. getContents()),
            // so it can be used later if needed
            $body = (string) $response->getBody();
            $decodedResponse = !empty($body) ? json_decode($body, true) : [];

            $fullUrl = "{$this->baseUrl}/" . ltrim($endpoint, '/');

            Log::notice(
                "eBay API: Successful response for the request to {$fullUrl}:",
                $decodedResponse
            );

            return [
                'status'      => 'Success',
                'status_code' => $statusCode,
                'data'        => $decodedResponse,
            ];
        } catch (GuzzleException|RequestException $e) {
            return $this->handleEbayApiError($e);
        }
    }

    public function createXmlRequest(
        string $callName,
        string $xmlBody,
    ): array {
        $siteId = config('ebay.default_xml_request_params.site_id');
        $compatLevel = config('ebay.default_xml_request_params.compat_level');

        $headers = [
            'X-EBAY-API-CALL-NAME'           => $callName,
            'X-EBAY-API-SITEID'              => $siteId,
            'X-EBAY-API-COMPATIBILITY-LEVEL' => $compatLevel,
            'X-EBAY-API-DEV-NAME'            => config('ebay.credentials.dev_id'),
            'X-EBAY-API-APP-NAME'            => config('ebay.credentials.app_id'),
            'X-EBAY-API-CERT-NAME'           => config('ebay.credentials.cert_id'),
            'Content-Type'                   => 'text/xml',
        ];

        try {
            $response = $this->client->post(self::getXmlUrl(), [
                'headers' => $headers,
                'body'    => $xmlBody,
            ]);

            $body = (string) $response->getBody();

            Log::notice("eBay XML API [$callName] Response:", ['xml' => $body]);

            $parsedXml = simplexml_load_string($body, "SimpleXMLElement", LIBXML_NOCDATA);

            if ($parsedXml === false) {
                Log::error("Failed to parse eBay XML response", ['body' => $body]);
                return [
                    'status'      => 'Error',
                    'message'     => 'Invalid XML response received.',
                    'status_code' => $response->getStatusCode(),
                    'details'     => [],
                ];
            }

            $json = json_decode(json_encode($parsedXml), true);

            return [
                'status'      => 'Success',
                'status_code' => $response->getStatusCode(),
                'data'        => $json,
            ];
        } catch (GuzzleException $e) {
            Log::error("eBay Trading API [$callName] Error: " . $e->getMessage());

            return [
                'status'      => 'Error',
                'message'     => $e->getMessage(),
                'status_code' => $e->getCode(),
                'details'     => [],
            ];
        }
    }

    /**
     * @param RequestException $e
     * @return array{error: bool, message: mixed|string, status_code: int, details: array|mixed}
     */
    private function handleEbayApiError(RequestException $e): array
    {
        $response     = $e->getResponse();
        $statusCode   = $response ? $response->getStatusCode() : 500;
        $errorMessage = $e->getMessage();
        $errorDetails = [];

        if ($response instanceof ResponseInterface) {
            $responseBody = json_decode($response->getBody()->getContents(), true);
            $errorMessage = $responseBody['errors'][0]['message'] ?? $errorMessage;

            // Handle bulk errors differently
            if (isset($responseBody['responses'])) {
                foreach ($responseBody['responses'] as $item) {
                    if (isset($item['errors'])) {
                        $errorDetails[] = [
                            'sku'         => $item['sku'] ?? 'unknown',
                            'status_code' => $item['statusCode'],
                            'message'     => $item['errors'][0]['message'] ?? 'Unknown error',
                            'error_id'    => $item['errors'][0]['errorId'] ?? null,
                        ];
                    }
                }
            } else {
                $errorDetails = $responseBody['errors'] ?? [];
            }
        }

        Log::error(
            "eBay API Error: [{$statusCode}] {$errorMessage}",
            ['errors' => $errorDetails]
        );

        return [
            'status'      => 'Error',
            'message'     => $errorMessage,
            'status_code' => $statusCode,
            'details'     => $errorDetails,
        ];
    }

    /**
     * Helper that builds HTTP Query string.
     *
     * @param string $endpoint
     * @param string|null $limit
     * @param string|null $offset
     * @return string
     */
    public static function buildQueryString(
        string $endpoint,
        ?string $limit  = null,
        ?string $offset = null
    ): string
    {
        $queryParams = array_filter([
            'limit'  => $limit,
            'offset' => $offset,
        ]);

        return $endpoint . (!empty($queryParams) ? '?' . http_build_query($queryParams) : '');
    }

    private function getXmlUrl(): string
    {
        return config("ebay.xml.api.{$this->environment}");
    }
}
