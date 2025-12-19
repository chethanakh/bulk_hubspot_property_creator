<?php

namespace App\Http\Integrations\HubSpot\Requests;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

class BatchCreateSchemaPropertiesRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    public function __construct(
        protected readonly string $objectType,
        protected array $inputs,
        protected readonly ?string $next = null,
    ) {}

    public function resolveEndpoint(): string
    {
        return '/crm/v3/properties/'.$this->objectType.'/batch/create';
    }

    protected function defaultBody(): array
    {
        return [
            'inputs' => $this->inputs,
        ];
    }
}
