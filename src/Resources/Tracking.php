<?php

namespace MParcelio\Resources;

use MParcelio\Http\Client;

class Tracking
{
    public function __construct(protected Client $client)
    {
    }

    public function track(string $trackingNumber, array $params = [])
    {
        return $this->client->get('/track/' . $trackingNumber, $params);
    }

    public function batch(array $trackingNumbers, string $lang = 'en')
    {
        return $this->client->post('/track/batch', [
            'tracking_numbers' => $trackingNumbers,
            'lang' => $lang,
        ]);
    }

    public function detect(string $trackingNumber)
    {
        return $this->client->post('/detect', [
            'tracking_number' => $trackingNumber,
        ]);
    }
}