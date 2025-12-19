<?php

namespace App\Http\Integrations\HubSpot\Requests;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

class ReadBatchSchemaPropertiesRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    public function __construct(
        protected string $objectType,
        protected array $inputs,
        protected bool $archived = false
    ) {}

    public function resolveEndpoint(): string
    {
        return "/crm/v3/properties/{$this->objectType}/batch/read";
    }

    protected function defaultBody(): array
    {
        return [
            'archived' => $this->archived,
            'inputs' => $this->inputs,
        ];
    }
}
