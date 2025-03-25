<?php

namespace App\Services;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\ClientException;

class SerperService
{
    protected $client;
    protected $apiKey;

    public function __construct()
    {
        $this->client = new Client();
        $this->apiKey = env('SERPER_API_KEY');
    }

    public function searchImages(string $query, int $count = 10)
    {
        if (empty($query)) {
            return ['error' => 'Query cannot be empty.'];
        }

        if ($count <= 0) {
            return ['error' => 'Count must be a positive integer.'];
        }

        $url = 'https://serpapi.com/search';
        $params = [
            'q' => $query,
            'tbm' => 'isch',
            'api_key' => $this->apiKey,
        ];

        try {
            error_log('API Key: ' . $this->apiKey);
            $response = $this->client->get($url, [
                'query' => $params,
                'verify' => false,
            ]);

            $data = json_decode($response->getBody(), true);

            if (!isset($data['images_results'])) {
                return ['error' => 'Unexpected API response structure.'];
            }

            return array_slice($data['images_results'], 0, $count);
        } catch (ClientException $e) {
            $response = $e->getResponse();
            $statusCode = $response->getStatusCode();
            $errorBody = $response->getBody()->getContents();

            error_log("HTTP $statusCode: $errorBody");

            return [
                'error' => "HTTP $statusCode: " . json_decode($errorBody, true)['error'] ?? 'Unknown error',
            ];
        } catch (\Exception $e) {
            error_log($e->getMessage());
            return ['error' => 'An unexpected error occurred. Please try again later.'];
        }
    }
}
