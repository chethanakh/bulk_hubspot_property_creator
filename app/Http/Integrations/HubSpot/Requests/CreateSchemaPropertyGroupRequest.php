<?php

namespace App\Http\Integrations\HubSpot\Requests;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

class CreateSchemaPropertyGroupRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    public function __construct(
        protected readonly string $objectType,
        protected readonly string $label,
        protected readonly string $name,
    ) {}

    public function resolveEndpoint(): string
    {
        return '/crm/v3/properties/'.$this->objectType.'/groups';
    }

    protected function defaultBody(): array
    {
        return [
            'label' => $this->label,
            'name' => $this->name,
        ];
    }
}
