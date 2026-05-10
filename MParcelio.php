<?php
namespace MParcelio;

use MParcelio\Http\Client;
use MParcelio\Resources\Tracking;
use MParcelio\Resources\Carrier;
use MParcelio\Resources\Webhook;

class MParcelio
{
    protected Client $client;

    public Tracking $tracking;
    public Carrier $carriers;
    public Webhook $webhooks;

    public function __construct(string $apiKey)
    {
        $this->client = new Client($apiKey);

        $this->tracking = new Tracking($this->client);
        $this->carriers = new Carrier($this->client);
        $this->webhooks = new Webhook($this->client);
    }
}