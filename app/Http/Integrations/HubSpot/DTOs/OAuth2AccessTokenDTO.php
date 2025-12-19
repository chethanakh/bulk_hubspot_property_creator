<?php

namespace App\Http\Integrations\HubSpot\DTOs;

use Carbon\Carbon;
use Illuminate\Contracts\Support\Arrayable;

class OAuth2AccessTokenDTO implements Arrayable
{
    public function __construct(
        public string $accessToken,
        public string $refreshToken,
        public Carbon $expiresAt
    ) {}

    /**
     * Check if the access token has expired.
     */
    public function hasExpired(): bool
    {
        return now()->greaterThanOrEqualTo($this->expiresAt);
    }

    /**
     * Convert the DTO to an array (for caching).
     */
    public function toArray(): array
    {
        return [
            'access_token' => $this->accessToken,
            'refresh_token' => $this->refreshToken,
            'expires_at' => $this->expiresAt->toIso8601String(),
        ];
    }

    /**
     * Reconstruct the object from an array (from cache).
     */
    public static function fromArray(array $data): self
    {
        return new self(
            accessToken: $data['access_token'],
            refreshToken: $data['refresh_token'],
            expiresAt: Carbon::parse($data['expires_at'])
        );
    }
}
