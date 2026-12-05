<?php

$ch = curl_init('https://checkout-sandbox.payway.com.kh');

curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 15);
curl_setopt($ch, CURLOPT_TIMEOUT, 30);

$response = curl_exec($ch);

echo "===== RESPONSE =====\n";
var_dump($response);

echo "\n===== CURL ERROR =====\n";
var_dump(curl_error($ch));

echo "\n===== CURL ERRNO =====\n";
var_dump(curl_errno($ch));

echo "\n===== HTTP CODE =====\n";
var_dump(curl_getinfo($ch, CURLINFO_HTTP_CODE));

curl_close($ch);