<?php

namespace App\Traits;

use Illuminate\Support\Arr;
use Saloon\Exceptions\Request\Statuses\UnprocessableEntityException;
use Saloon\Http\Response;
use Throwable;

trait ApiResponse
{
    public function customizeException(Response $response, ?Throwable $senderException, $platform = 'hubspot')
    {
        $status = $response->status();

        if ($platform != 'hubspot') {
            return $senderException;
        }

        $body = $response->json();
        $message = Arr::get($body, 'message', '');

        if (str_contains($message, 'Property values were not valid')) {
            $pos = strpos($message, ':');

            // Extract the text after the first semicolon
            $result = substr($message, $pos + 1);
            $filteredErrors = [];

            $responseErrors = json_decode(trim($result), true);

            foreach ($responseErrors as $error) {
                array_push($filteredErrors, Arr::only($error, ['error', 'name', 'propertyValue', 'message']));
            }

            return new UnprocessableEntityException($response, json_encode($filteredErrors), $status);
        } elseif (str_contains($message, 'already has that value')) {
            return $senderException;
        }
    }
}
