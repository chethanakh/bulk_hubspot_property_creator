<?php

namespace App\Console\Commands;

use App\Jobs\SyncHubspotPropertiesToTargetAccount;
use App\Traits\FilesTrait;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class ReadPropertyInputCSV extends Command
{
    use FilesTrait;
    protected $signature = 'app:read-property-input-csv';

    protected $description = 'This command reads property input CSV files.';
    public function handle()
    {
        $inputDirectory = storage_path('inputs');

        $importCSV = $this->choice(
            'Select the CSV file to import',
            array_map(fn($file) => $file->getFilename(), File::files($inputDirectory)),
            0
        );


        $objectType = $this->choice(
            'Select the import type',
            config('hubspot.object_type_ids')
        );

        $objectTypeId = config('hubspot.object_type_ids' . $objectType);

        $this->info("Selected CSV File: " . $importCSV);

        $generatedPayload = [];
        $groupId = 'school_registration_portal';
        $this->readCSV(
            file: $inputDirectory . '/' . $importCSV,
            delimiter: ',',
            count: 100,
            isWithHeader: true,
            callback: function ($record) use (&$generatedPayload, $groupId, $objectType) {
                foreach ($record as $key => $value) {
                    $payload = [
                        'name' => $value['name'],
                        'label' => $value['label'],
                        'type' => $value['type'],
                        'fieldType' => $value['fieldType'],
                        'groupName' => $groupId,
                        'formField' => true,
                    ];
                    if ($value['type'] === 'bool') {
                        $payload['options'] = [
                            [
                                'label' => 'Yes',
                                'value' => true,
                            ],
                            [
                                'label' => 'No',
                                'value' => false,
                            ],
                        ];
                    }
                    if ($value['type'] === 'enumeration') {
                        $payload['options'] = [
                            [
                                'label' => 'Sample Option 1',
                                'value' => 'option_1',
                            ]
                        ];
                    }
                    $generatedPayload[] = $payload;
                }
                SyncHubspotPropertiesToTargetAccount::dispatchSync($objectType, $generatedPayload);
            }
        );
    }
}
