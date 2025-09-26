<?php

namespace SandyLake\EbayIntegration\Tests\Feature;

use SandyLake\EbayIntegration\Tests\TestCase;
use SandyLake\EbayIntegration\Services\EbayAuthService;

class EbayAuthTest extends TestCase
{
    /** @test */
    public function it_can_generate_authorization_url()
    {
        $authService = app(EbayAuthService::class);
        
        $scopes = ['https://api.ebay.com/oauth/api_scope/sell.inventory'];
        $state = 'test_state';
        
        $url = $authService->generateUserAuthorizationUrl($scopes, $state);
        
        $this->assertStringContainsString('auth.sandbox.ebay.com', $url);
        $this->assertStringContainsString('client_id=test_app_id', $url);
        $this->assertStringContainsString('state=test_state', $url);
        $this->assertStringContainsString('scope=', $url);
    }

    /** @test */
    public function auth_redirect_returns_redirect_response()
    {
        $response = $this->get('/ebay/auth/redirect');
        
        $response->assertStatus(302);
        $response->assertRedirect();
        
        $location = $response->headers->get('Location');
        $this->assertStringContainsString('auth.sandbox.ebay.com', $location);
    }

    /** @test */
    public function auth_status_returns_no_token_initially()
    {
        $response = $this->get('/ebay/auth/status');
        
        $response->assertStatus(200);
        $response->assertJson([
            'success' => false,
            'message' => 'No token data found',
            'data' => null
        ]);
    }

    /** @test */
    public function auth_callback_handles_missing_code()
    {
        $response = $this->get('/ebay/auth/callback');
        
        $response->assertStatus(400);
        $response->assertJson([
            'success' => false,
            'message' => 'No authorization code received'
        ]);
    }

    /** @test */
    public function auth_callback_handles_error()
    {
        $response = $this->get('/ebay/auth/callback?error=access_denied');
        
        $response->assertStatus(400);
        $response->assertJson([
            'success' => false,
            'message' => 'Authorization failed',
            'error' => 'access_denied'
        ]);
    }
}
