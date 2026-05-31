<?php
require_once __DIR__ . '/includes/auth.php';

header('Content-Type: application/manifest+json; charset=utf-8');

$name = app_name();
$logo = app_logo();
$isSvg = substr(strtolower($logo), -4) === '.svg';
$iconType = $isSvg ? 'image/svg+xml' : ((preg_match('/\.jpe?g(\?.*)?$/i', $logo)) ? 'image/jpeg' : 'image/png');
$manifest = [
    'name' => $name,
    'short_name' => $name,
    'description' => APP_SYSTEM_NAME,
    'start_url' => BASE_PATH . '/',
    'scope' => BASE_PATH . '/',
    'display' => 'fullscreen',
    'background_color' => '#09090b',
    'theme_color' => app_setting('primaryColor', '#dc2626'),
    'orientation' => 'portrait-primary',
    'icons' => [
        [
            'src' => $logo,
            'sizes' => '192x192',
            'type' => $iconType,
            'purpose' => 'any maskable',
        ],
        [
            'src' => $logo,
            'sizes' => '512x512',
            'type' => $iconType,
            'purpose' => 'any maskable',
        ],
    ],
];

echo json_encode($manifest, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
