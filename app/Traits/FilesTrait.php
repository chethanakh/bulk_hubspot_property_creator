<?php

namespace App\Traits;

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\LazyCollection;

trait FilesTrait
{
    public function readCSV($file, $delimiter, $callback, $count = null, bool $isWithHeader = true)
    {
        if (empty($delimiter)) {
            $delimiter = ',';
        }
        if (empty($count)) {
            $count = 100;
        }
        try {
            LazyCollection::make(function () use ($file, $delimiter, $isWithHeader) {
                $handle = fopen($file, 'r');
                $i = 0;
                $headings = [];

                $bom = "\xEF\xBB\xBF";
                if (fread($handle, 3) !== $bom) {
                    rewind($handle);
                }

                while ($csvRow = fgetcsv($handle, null, $delimiter, '"', '')) {
                    $csvRow = Arr::map($csvRow, function ($value) use ($csvRow) {
                        try {
                            $decoded = iconv('UTF-8', 'ASCII//TRANSLIT', mb_convert_encoding($value, 'UTF-8', 'UTF-8'));

                            return trim($decoded, '"');
                        } catch (\Throwable $th) {
                            Log::warning('CSV Record Parse Failed.', [
                                'record' => $csvRow,
                                'failedCellValue' => $value,
                                'error' => $th->getMessage(),
                            ]);

                            return '';
                        }
                    });

                    if ($i === 0 && $isWithHeader) {
                        $headings = $csvRow;
                        $i++;

                        continue; // Skip header row
                    }

                    $i++;

                    try {
                        $line_of_text[] = $isWithHeader ? array_combine($headings, $csvRow) : $csvRow;
                    } catch (\Throwable $th) {
                        Log::error($th->getMessage(), ['headings' => $headings, 'csvRow' => $csvRow]);
                        throw $th;
                    }
                }
                fclose($handle);

                return $line_of_text;
            })
                ->chunk($count)
                ->each(function (LazyCollection $chunk) use ($callback) {
                    $callback($chunk);
                });
        } catch (\Throwable $th) {
            throw $th;
        }
    }
}
