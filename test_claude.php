<?php
$key = trim(file_get_contents(__DIR__ . '/.env'));
preg_match('/ANTHROPIC_API_KEY=(.+)/', $key, $m);
$apiKey = trim($m[1] ?? '');

echo "=== ANTHROPIC API DEBUG ===" . PHP_EOL;
echo "Key (first 30): " . substr($apiKey, 0, 30) . "..." . PHP_EOL;
echo "Key length: " . strlen($apiKey) . PHP_EOL;
echo "Key last 10: ..." . substr($apiKey, -10) . PHP_EOL;
echo PHP_EOL;

$payload = json_encode([
    'model'      => 'claude-sonnet-4-20250514',
    'max_tokens' => 100,
    'messages'   => [['role' => 'user', 'content' => 'Apa itu PPAT? Jawab 1 kalimat saja.']],
]);

$ch = curl_init('https://api.anthropic.com/v1/messages');
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST           => true,
    CURLOPT_HTTPHEADER     => [
        'Content-Type: application/json',
        'x-api-key: ' . $apiKey,
        'anthropic-version: 2023-06-01',
    ],
    CURLOPT_POSTFIELDS     => $payload,
    CURLOPT_TIMEOUT        => 30,
    CURLOPT_SSL_VERIFYPEER => false,
    CURLOPT_VERBOSE        => false,
]);

$response  = curl_exec($ch);
$httpCode  = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curlError = curl_error($ch);
curl_close($ch);

echo "HTTP Code: " . $httpCode . PHP_EOL;
if ($curlError) echo "cURL Error: " . $curlError . PHP_EOL;
echo "Raw Response: " . $response . PHP_EOL;

$data = json_decode($response, true);
echo PHP_EOL . "=== PARSED ===" . PHP_EOL;
if (isset($data['content'][0]['text'])) {
    echo "SUCCESS! Reply: " . $data['content'][0]['text'] . PHP_EOL;
} elseif (isset($data['error'])) {
    echo "API Error type: " . $data['error']['type'] . PHP_EOL;
    echo "API Error msg:  " . $data['error']['message'] . PHP_EOL;
} else {
    echo "Unknown response structure" . PHP_EOL;
}
