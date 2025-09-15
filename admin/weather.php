<?php
// Simple proxy to fetch weather for Antique, Philippines using Open-Meteo
// Docs: https://open-meteo.com/

header('Content-Type: application/json');

// Antique, Philippines approx coords (San Jose de Buenavista)
$latitude = isset($_GET['lat']) ? $_GET['lat'] : '10.7667';
$longitude = isset($_GET['lon']) ? $_GET['lon'] : '121.9333';

$url = sprintf(
    'https://api.open-meteo.com/v1/forecast?latitude=%s&longitude=%s&current=temperature_2m,relative_humidity_2m,precipitation,wind_speed_10m,weather_code&hourly=temperature_2m,precipitation_probability&daily=weather_code,temperature_2m_max,temperature_2m_min,precipitation_sum,precipitation_probability_max&timezone=auto',
    urlencode($latitude),
    urlencode($longitude)
);

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 10);
$response = curl_exec($ch);

if ($response === false) {
    http_response_code(502);
    echo json_encode(['status' => 'error', 'message' => 'Failed to fetch weather']);
    exit;
}

$status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($status >= 400) {
    http_response_code(502);
    echo json_encode(['status' => 'error', 'message' => 'Weather API error', 'code' => $status]);
    exit;
}

$data = json_decode($response, true);
if (!$data) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Invalid weather response']);
    exit;
}

// Map Open-Meteo weather codes to simple emoji/icons
$codeToIcon = [
    0 => '☀️', 1 => '🌤️', 2 => '⛅', 3 => '☁️',
    45 => '🌫️', 48 => '🌫️',
    51 => '🌦️', 53 => '🌦️', 55 => '🌦️',
    56 => '🌧️', 57 => '🌧️',
    61 => '🌧️', 63 => '🌧️', 65 => '🌧️',
    66 => '🌧️', 67 => '🌧️',
    71 => '🌨️', 73 => '🌨️', 75 => '🌨️', 77 => '🌨️',
    80 => '🌦️', 81 => '🌦️', 82 => '🌧️',
    85 => '🌨️', 86 => '🌨️',
    95 => '⛈️', 96 => '⛈️', 99 => '⛈️',
];

function icon_for_code($code, $map) {
    return isset($map[$code]) ? $map[$code] : '☁️';
}

$current = $data['current'] ?? [];
$daily = $data['daily'] ?? [];

$result = [
    'status' => 'success',
    'data' => [
        'location' => 'Antique, Philippines',
        'current' => [
            'icon' => icon_for_code($current['weather_code'] ?? 3, $codeToIcon),
            'temperature_c' => $current['temperature_2m'] ?? null,
            'humidity' => $current['relative_humidity_2m'] ?? null,
            'wind_kmh' => isset($current['wind_speed_10m']) ? round($current['wind_speed_10m']) : null,
            'precip_mm' => $current['precipitation'] ?? 0,
        ],
        'forecast' => []
    ]
];

// Build next 4 days forecast
if (!empty($daily['time'])) {
    $days = count($daily['time']);
    for ($i = 0; $i < min(4, $days); $i++) {
        $code = $daily['weather_code'][$i] ?? 3;
        $result['data']['forecast'][] = [
            'date' => $daily['time'][$i] ?? null,
            'icon' => icon_for_code($code, $codeToIcon),
            'tmax' => $daily['temperature_2m_max'][$i] ?? null,
            'tmin' => $daily['temperature_2m_min'][$i] ?? null,
            'precip_mm' => $daily['precipitation_sum'][$i] ?? 0,
            'precip_prob_max' => $daily['precipitation_probability_max'][$i] ?? null,
        ];
    }
}

echo json_encode($result);
?>