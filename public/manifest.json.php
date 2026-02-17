<?php
header('Content-Type: application/json');

// Define BASE_URL if not already defined
if (!defined('BASE_URL')) {
    define('BASE_URL', '');
}

$manifest = [
    'name' => 'Bootstrap Admin Template',
    'short_name' => 'Admin',
    'description' => 'Modern Bootstrap 5 Admin Dashboard Template',
    'start_url' => BASE_URL . '/',
    'display' => 'standalone',
    'background_color' => '#ffffff',
    'theme_color' => '#6366f1',
    'orientation' => 'portrait-primary',
    'icons' => [
        [
            'src' => BASE_URL . '/assets/favicon-CvUZKS4z.svg',
            'sizes' => 'any',
            'type' => 'image/svg+xml',
            'purpose' => 'any maskable'
        ]
    ],
    'categories' => ['business', 'productivity']
];

echo json_encode($manifest, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
