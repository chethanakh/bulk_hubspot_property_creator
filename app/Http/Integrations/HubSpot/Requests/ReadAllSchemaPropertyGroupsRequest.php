<?php

namespace App\Http\Integrations\HubSpot\Requests;

use Saloon\Enums\Method;
use Saloon\Http\Request;

class ReadAllSchemaPropertyGroupsRequest extends Request
{
    protected Method $method = Method::GET;

    public function __construct(
        protected readonly string $objectType,
        protected readonly ?string $next = null,
    ) {}

    public function resolveEndpoint(): string
    {
        return '/crm/v3/properties/'.$this->objectType.'/groups';
    }
}
