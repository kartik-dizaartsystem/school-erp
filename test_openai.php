<?php
require_once __DIR__ . '/application/config/openai.php';
$apiKey = $config['openai_api_key'];
$model = $config['openai_model'];
$payload = [
    'model' => $model,
    'messages' => [
        ['role' => 'system', 'content' => 'You are a test assistant. Answer briefly.'],
        ['role' => 'user', 'content' => 'What is 2+2?']
    ],
    'temperature' => 0.7
];
$ch = curl_init('https://api.openai.com/v1/chat/completions');
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    "Authorization: Bearer {$apiKey}"
]);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($ch);
$http = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "HTTP Code: $http\n";
echo "Response: $response\n";
?>
