<?php

namespace MParcelio\Resources;

use MParcelio\Http\Client;

class Webhook
{
    public function __construct(protected Client $client)
    {
    }

    public function create(array $data)
    {
        return $this->client->post('/webhooks', $data);
    }
}