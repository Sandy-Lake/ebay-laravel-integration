<?php

namespace SandyLake\EbayIntegration\Repositories;

use SandyLake\EbayIntegration\Models\EbayToken;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class EbayTokenRepository
{
    /**
     * Get the latest valid access token.
     */
    public function getValidToken(): Model|EbayToken|null
    {
        return EbayToken::query()
            ->where('id', 1)
            ->where('expires_at', '>', now())
            ->first();
    }

    /**
     * Get the latest refresh token.
     */
    public function getLatestRefreshToken(): Model|EbayToken|null
    {
        return EbayToken::query()
            ->where('id', 1)
            ->where('refresh_token_expires_at', '>', now())
            ->first();
    }

    /**
     * Get refresh token.
     */
    public function getRefreshToken(): Model|EbayToken|null
    {
        return EbayToken::query()
            ->where('id', 1)
            ->first();
    }

    /**
     * Save or update an eBay token.
     *
     * This method ensures that only a single row exists in the database for the eBay token.
     * It updates the token based on the type of data received:
     *
     * - **Full data update (exchanging an eBay Authorization Code for an Access Token):**
     *   When all token fields are present (`access_token`, `refresh_token`, `expires_in`, `refresh_token_expires_in`, etc.),
     *   the method updates both the access and refresh tokens along with their expiration times.
     *
     * - **Partial data update (renewing the User Access Token using a Refresh Token):**
     *   When only `access_token`, `expires_in`, and `token_type` are provided, the method updates
     *   only these fields while preserving the existing `refresh_token` and its expiration details.
     *
     * @param array $data Token data from eBay API, which may include either full or partial token fields.
     * @return Model The updated or newly created EbayToken model.
     */
    public function saveToken(array $data): Model
    {
        \Log::info('EbayTokenRepository@saveToken data:', $data);
        $existingToken = EbayToken::query()->where('id', 1)->first();

        $fieldsToUpdate = [
            'access_token' => $data['access_token'],
            'expires_in'   => $data['expires_in'],
            'expires_at'   => Carbon::now()->addSeconds($data['expires_in']),
            'token_type'   => $data['token_type'] ?? ($existingToken->token_type ?? null),
        ];

        // Only update refresh fields if they exist in $data
        if (isset($data['refresh_token'])) {
            $fieldsToUpdate['refresh_token'] = $data['refresh_token'];
            $fieldsToUpdate['refresh_token_expires_in'] = $data['refresh_token_expires_in'];
            $fieldsToUpdate['refresh_token_expires_at'] = Carbon::now()->addSeconds($data['refresh_token_expires_in']);
        } else {
            // Preserve old refresh fields if not provided - in case of using refresh token for retrieving access token
            if ($existingToken) {
                $fieldsToUpdate['refresh_token'] = $existingToken->refresh_token;
                $fieldsToUpdate['refresh_token_expires_in'] = $existingToken->refresh_token_expires_in;
                $fieldsToUpdate['refresh_token_expires_at'] = $existingToken->refresh_token_expires_at;
            }
        }

        // Update or create the single row in the database
        return EbayToken::query()->updateOrCreate(['id' => 1], $fieldsToUpdate);
    }
}
