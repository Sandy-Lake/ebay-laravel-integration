<?php

namespace SandyLake\EbayIntegration\Tests\Unit;

use SandyLake\EbayIntegration\Tests\TestCase;
use SandyLake\EbayIntegration\Repositories\EbayTokenRepository;
use SandyLake\EbayIntegration\Models\EbayToken;
use Carbon\Carbon;

class EbayTokenRepositoryTest extends TestCase
{
    private EbayTokenRepository $repository;

    protected function setUp(): void
    {
        parent::setUp();
        $this->repository = new EbayTokenRepository();
    }

    /** @test */
    public function it_can_save_a_token()
    {
        $tokenData = [
            'access_token' => 'test_access_token',
            'expires_in' => 3600,
            'token_type' => 'bearer',
            'refresh_token' => 'test_refresh_token',
            'refresh_token_expires_in' => 86400
        ];

        $token = $this->repository->saveToken($tokenData);

        $this->assertInstanceOf(EbayToken::class, $token);
        $this->assertEquals('test_access_token', $token->access_token);
        $this->assertEquals('bearer', $token->token_type);
        $this->assertEquals('test_refresh_token', $token->refresh_token);
        $this->assertNotNull($token->expires_at);
        $this->assertNotNull($token->refresh_token_expires_at);
    }

    /** @test */
    public function it_can_get_valid_token()
    {
        // Create a valid token (expires in the future)
        EbayToken::create([
            'id' => 1,
            'access_token' => 'valid_token',
            'expires_in' => 3600,
            'expires_at' => Carbon::now()->addHour(),
            'token_type' => 'bearer'
        ]);

        $token = $this->repository->getValidToken();

        $this->assertInstanceOf(EbayToken::class, $token);
        $this->assertEquals('valid_token', $token->access_token);
    }

    /** @test */
    public function it_returns_null_for_expired_token()
    {
        // Create an expired token
        EbayToken::create([
            'id' => 1,
            'access_token' => 'expired_token',
            'expires_in' => 3600,
            'expires_at' => Carbon::now()->subHour(),
            'token_type' => 'bearer'
        ]);

        $token = $this->repository->getValidToken();

        $this->assertNull($token);
    }

    /** @test */
    public function it_can_update_existing_token()
    {
        // Create initial token
        EbayToken::create([
            'id' => 1,
            'access_token' => 'old_token',
            'expires_in' => 3600,
            'expires_at' => Carbon::now()->addHour(),
            'token_type' => 'bearer',
            'refresh_token' => 'old_refresh_token'
        ]);

        // Update with new data
        $newTokenData = [
            'access_token' => 'new_access_token',
            'expires_in' => 7200,
            'token_type' => 'bearer'
        ];

        $token = $this->repository->saveToken($newTokenData);

        $this->assertEquals('new_access_token', $token->access_token);
        $this->assertEquals('old_refresh_token', $token->refresh_token); // Should preserve old refresh token
        $this->assertEquals(1, EbayToken::count()); // Should update, not create new
    }
}
