<?php

require __DIR__.'/chromePhp.php';

$config = array(
    'brightcove' => array(
        'oauth-endpoint' => 'https://oauth.brightcove.com/v3',
        'analytics-endpoint' => 'https://analytics.api.brightcove.com/v1',
        'account-name' => 'abc',
        'account-id' => '55814260001',
        'client-id' => '12a8619d-149e-4217-a09d-09b90c0cefb4',
        'client-secret' => 'iZJ_7J-wiHFiOIb_vgLcy7rObKgwDdJJQJRO2qBMlYT_1XOMqG0bA6ae3c-YciUD4PhPYLIRFfvo4vyKd0lZrw'
    )
);

require __DIR__.'/brightcove.php';

$token = $bc_client->createAccessToken();
echo $token;
//echo $bc_client->getVideoViews('55814260001', '5326955342001', $token);
