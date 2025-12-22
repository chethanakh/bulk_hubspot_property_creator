<?php

namespace App\Jobs;

use App\Http\Integrations\HubSpot\HubSpotConnector;
use App\Http\Integrations\HubSpot\Requests\BatchCreateSchemaPropertiesRequest;
use App\Http\Integrations\HubSpot\Requests\ReadBatchSchemaPropertiesRequest;
use App\Http\Integrations\HubSpot\TargetHubSpotConnector;
use App\Models\SkipSync;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Log;

class SyncHubspotPropertiesToTargetAccount implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(private string $objectTypeId, private array $properties)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {

        $hsTargetConnector = new HubSpotConnector;
        $payload=$hsTargetConnector->send(new BatchCreateSchemaPropertiesRequest($this->objectTypeId, $this->properties))->json();
        Log::debug('Payload', $payload);
    }
}
