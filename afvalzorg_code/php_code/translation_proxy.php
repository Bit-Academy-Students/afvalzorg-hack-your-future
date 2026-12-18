<?php
// Dit bestand vraagt de vertaalservice aan via de server zodat de browser geen CORS-problemen krijgt.

header('Content-Type: application/json; charset=utf-8');

$input = json_decode(file_get_contents('php://input'), true);
$texts = $input['q'] ?? [];
$language = $input['lang'] ?? '';

if (
    !is_array($texts) ||
    count($texts) === 0 ||
    count($texts) > 100 ||
    !in_array($language, ['en', 'de'], true)
) {
    http_response_code(400);
    echo json_encode([
        'responseStatus' => 400,
        'responseDetails' => 'Ongeldige vertaalopdracht.'
    ]);
    exit;
}

foreach ($texts as $text) {
    if (!is_string($text) || trim($text) === '') {
        http_response_code(400);
        echo json_encode([
            'responseStatus' => 400,
            'responseDetails' => 'Ongeldige tekst in vertaalopdracht.'
        ]);
        exit;
    }
}

$translations = [];
$chunks = array_chunk($texts, 8);

foreach ($chunks as $chunk) {
    $multiHandle = curl_multi_init();
    $handles = [];

    foreach ($chunk as $index => $text) {
        $url = 'https://api.mymemory.translated.net/get?' . http_build_query([
            'q' => $text,
            'langpair' => 'nl|' . $language
        ]);

        $handle = curl_init($url);
        curl_setopt_array($handle, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 12,
            CURLOPT_USERAGENT => 'Afvalzorg-website/1.0',
            CURLOPT_HTTPHEADER => ['Accept: application/json']
        ]);

        curl_multi_add_handle($multiHandle, $handle);
        $handles[$index] = $handle;
    }

    do {
        $status = curl_multi_exec($multiHandle, $active);
        if ($status !== CURLM_OK) {
            break;
        }
        if ($active) {
            curl_multi_select($multiHandle, 1.0);
        }
    } while ($active);

    foreach ($handles as $index => $handle) {
        $response = curl_multi_getcontent($handle);
        $httpStatus = curl_getinfo($handle, CURLINFO_HTTP_CODE);
        curl_multi_remove_handle($multiHandle, $handle);
        curl_close($handle);

        $result = json_decode($response, true);
        if (
            $httpStatus !== 200 ||
            !is_array($result) ||
            (int) ($result['responseStatus'] ?? 0) !== 200 ||
            empty($result['responseData']['translatedText'])
        ) {
            http_response_code(502);
            echo json_encode([
                'responseStatus' => 502,
                'responseDetails' => 'De vertaalservice is niet beschikbaar.'
            ]);
            curl_multi_close($multiHandle);
            exit;
        }

        $translations[] = $result['responseData']['translatedText'];
    }

    curl_multi_close($multiHandle);
}

echo json_encode([
    'responseStatus' => 200,
    'translations' => $translations
]);
