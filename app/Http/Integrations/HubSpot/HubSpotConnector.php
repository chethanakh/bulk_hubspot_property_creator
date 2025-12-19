<?php

namespace App\Http\Integrations\HubSpot;

use App\Enums\CacheKey;
use App\Http\Integrations\HubSpot\DTOs\OAuth2AccessTokenDTO;
use App\Traits\ApiResponse;
use Exception;
use Illuminate\Http\Client\Response as ClientResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Saloon\Contracts\OAuthAuthenticator;
use Saloon\Helpers\OAuth2\OAuthConfig;
use Saloon\Http\Auth\TokenAuthenticator;
use Saloon\Http\Connector;
use Saloon\Http\Response;
use Saloon\Traits\OAuth2\AuthorizationCodeGrant;
use Saloon\Traits\Plugins\AcceptsJson;
use Saloon\Traits\Plugins\AlwaysThrowOnErrors;
use Throwable;

class HubSpotConnector extends Connector
{
    use AcceptsJson, AlwaysThrowOnErrors, ApiResponse, AuthorizationCodeGrant;

    /**
     * The Base URL of the HubSpot API
     */
    public function resolveBaseUrl(): string
    {
        return config('hubspot.api_base_url');
    }

    /**
     * Determine the authentication method
     */
    protected function defaultAuth(): TokenAuthenticator|OAuthAuthenticator
    {
        if ($privateToken = config('hubspot.private_app_token')) {
            // Use Private App Token authentication
            return new TokenAuthenticator($privateToken);
        }

        // Otherwise, use OAuth authentication
        return $this->ensureTokenValidity();
    }

    /**
     * Configure request options including timeout
     */
    public function defaultConfig(): array
    {
        return [
            'timeout' => 300, // 5 minutes for regular requests
        ];
    }

    /**
     * Default OAuth Configuration for HubSpot
     */
    protected function defaultOauthConfig(): OAuthConfig
    {
        return OAuthConfig::make()
            ->setClientId(config('hubspot.client_id'))
            ->setClientSecret(config('hubspot.client_secret'))
            ->setRedirectUri(route('hubspot.callback'))
            ->setDefaultScopes(explode(',', config('hubspot.scopes')))
            ->setAuthorizeEndpoint(config('hubspot.auth_url').'/oauth/authorize')
            ->setTokenEndpoint(config('hubspot.api_base_url').'/oauth/v1/token');
    }

    /**
     * Ensure Token Validity (Checks, Refreshes, and Returns Valid Token)
     */
    public function ensureTokenValidity(): TokenAuthenticator
    {
        $cacheKey = CacheKey::HUBSPOT_ACCESS_TOKENS->value;

        // Retrieve token from cache
        $accessTokens = Cache::get($cacheKey);

        if (empty($accessTokens)) {
            throw new Exception('HubSpot auth details are not available. Please reconnect.');
        }

        // ✅ Use cache lock to prevent multiple refresh attempts
        if ($accessTokens->hasExpired()) {
            $lock = Cache::lock('hubspot_token_refresh_lock', 10);

            if ($lock->get()) {
                try {
                    $accessTokens = $this->refreshAccessToken($accessTokens->refreshToken);

                    // ✅ Immediately retrieve the latest token after refresh
                    return new TokenAuthenticator($accessTokens->accessToken);
                } finally {
                    $lock->release();
                }
            } else {
                // ✅ If another request is refreshing the token, wait and return the updated one
                sleep(2);
                $accessTokens = Cache::get($cacheKey);
            }
        }

        return new TokenAuthenticator($accessTokens->accessToken);
    }

    /**
     * Refresh OAuth Access Token
     */
    public function refreshAccessToken(string $refreshToken): OAuth2AccessTokenDTO
    {
        try {
            $response = $this->sendTokenRefreshRequest($refreshToken);

            if ($response->failed()) {
                throw new Exception('Failed to refresh HubSpot token: '.$response->body());
            }

            $data = $response->json();
            $tokenExpiryTtl = now()->addSeconds($data['expires_in'] - 30);

            $newTokens = new OAuth2AccessTokenDTO(
                $data['access_token'],
                $data['refresh_token'],
                $tokenExpiryTtl
            );

            Cache::put(CacheKey::HUBSPOT_ACCESS_TOKENS->value, $newTokens);

            return $newTokens;
        } catch (Exception $e) {
            Log::error('HubSpot Token Refresh Exception', ['message' => $e->getMessage()]);
            throw new Exception('Error refreshing HubSpot token.');
        }
    }

    /**
     * Send Token Refresh Request to HubSpot
     */
    private function sendTokenRefreshRequest(string $refreshToken): ClientResponse
    {
        return Http::asForm()->post(config('hubspot.api_base_url').'/oauth/v1/token', [
            'grant_type' => 'refresh_token',
            'client_id' => config('hubspot.client_id'),
            'client_secret' => config('hubspot.client_secret'),
            'refresh_token' => $refreshToken,
        ]);
    }

    /**
     * Custom exception handling
     */
    public function getRequestException(Response $response, ?Throwable $senderException): ?Throwable
    {
        return $this->customizeException(
            response: $response,
            senderException: $senderException,
        );
    }
}
