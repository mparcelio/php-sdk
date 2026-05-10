<?php

namespace MParcelio\Resources;

use MParcelio\Http\Client;

class Carrier
{
    public function __construct(protected Client $client)
    {
    }

    public function all(array $params = [])
    {
        return $this->client->get('/carriers', $params);
    }
}