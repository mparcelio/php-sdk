<?php

namespace MParcelio\Http;

use GuzzleHttp\Client as GuzzleClient;
use GuzzleHttp\Exception\GuzzleException;
use MParcelio\Exceptions\ApiException;
use MParcelio\Exceptions\AuthenticationException;

class Client
{
    protected string $baseUrl = 'https://api.mparcelio.com/v2';

    protected GuzzleClient $http;

    public function __construct(protected string $apiKey)
    {
        $this->http = new GuzzleClient([
            'base_uri' => $this->baseUrl,
            'timeout' => 30,
        ]);
    }

    public function get(string $uri, array $query = [])
    {
        return $this->request('GET', $uri, [
            'query' => $query,
        ]);
    }

    public function post(string $uri, array $data = [])
    {
        return $this->request('POST', $uri, [
            'json' => $data,
        ]);
    }

    protected function request(string $method, string $uri, array $options = [])
    {
        try {
            $response = $this->http->request($method, $uri, array_merge_recursive([
                'headers' => [
                    'Authorization' => 'Bearer ' . $this->apiKey,
                    'Accept' => 'application/json',
                    'Content-Type' => 'application/json',
                ]
            ], $options));

            $body = json_decode($response->getBody()->getContents(), true);

            if (($body['ok'] ?? false) === false) {
                throw new ApiException($body['message'] ?? 'API Error');
            }

            return $body;

        } catch (GuzzleException $e) {
            throw new ApiException($e->getMessage());
        }
    }
}