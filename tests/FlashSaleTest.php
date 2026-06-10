<?php

$url = "http://localhost:8000/api/orders";

$mh = curl_multi_init();

$handles = [];

for ($i = 0; $i < 100; $i++) {

    $ch = curl_init();

    curl_setopt_array($ch, [
        CURLOPT_URL => $url,
        CURLOPT_POST => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => [
            "Content-Type: application/json"
        ],
        CURLOPT_POSTFIELDS => json_encode([
            "product_id" => 1,
            "qty" => 1
        ])
    ]);

    curl_multi_add_handle($mh, $ch);

    $handles[] = $ch;
}

$running = null;

do {
    curl_multi_exec($mh, $running);
} while ($running);

$success = 0;
$failed = 0;

foreach ($handles as $ch) {

    $response = json_decode(
        curl_multi_getcontent($ch),
        true
    );

    if (!empty($response['success'])) {
        $success++;
    } else {
        $failed++;
    }

    curl_multi_remove_handle($mh, $ch);
}

curl_multi_close($mh);

echo "Success : $success\n";
echo "Failed  : $failed\n";
