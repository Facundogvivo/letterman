<?php
header('Content-Type: application/json');

// Tu API Key de Audd.io
$apiKey = "b531eeeca03848e09f4fe935738a99da";

if (!isset($_FILES['audio'])) {
    echo json_encode(["error" => "No se recibió audio"]);
    exit;
}

$tmpFile = $_FILES['audio']['tmp_name'];

// Prepara la solicitud a Audd.io
$cfile = new CURLFile($tmpFile, 'audio/webm', 'sample.webm');
$data = [
    'api_token' => $apiKey,
    'return' => 'timecode,apple_music,spotify,lyrics',
    'file' => $cfile
];

$ch = curl_init("https://api.audd.io/");
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($ch);
curl_close($ch);

$result = json_decode($response, true);

if (isset($result['result']) && $result['result']) {
    echo json_encode([
        "title" => $result['result']['title'] ?? "Desconocido",
        "artist" => $result['result']['artist'] ?? "Desconocido",
        "lyrics" => $result['result']['lyrics']['lyrics'] ?? null
    ]);
} else {
    echo json_encode(["error" => "No se pudo reconocer la canción"]);
}