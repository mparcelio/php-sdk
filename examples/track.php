<?php

require_once __DIR__ . '/../vendor/autoload.php';

use MParcelio\MParcelio;

$client = new MParcelio('mp_live_xxxxxxxxx');

$result = $client->tracking->track('GM1234567890123456');

print_r($result);