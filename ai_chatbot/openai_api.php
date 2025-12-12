<?php
header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);
$message = $data['message'] ?? '';

if (!$message) {
  echo json_encode(['response' => 'No message received.']);
  exit;
}

$api_key = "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"; 

$url = "https://openrouter.ai/api/v1/chat/completions";

$payload = [
  "model" => "gpt-4o-mini",
  "messages" => [
    ["role" => "system", "content" => "You are a helpful AI assistant."],
    ["role" => "user", "content" => $message]
  ]
];

// Send API request
$ch = curl_init();
curl_setopt_array($ch, [
  CURLOPT_URL => $url,
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_HTTPHEADER => [
    "Authorization: Bearer $api_key",
    "Content-Type: application/json"
  ],
  CURLOPT_POST => true,
  CURLOPT_POSTFIELDS => json_encode($payload)
]);

$response = curl_exec($ch);
curl_close($ch);

if ($response) {
  $decoded = json_decode($response, true);
  echo json_encode([
    "response" => $decoded["choices"][0]["message"]["content"] ?? "No response received."
  ]);
} else {
  echo json_encode(["response" => "Error connecting to API."]);
}
?>
