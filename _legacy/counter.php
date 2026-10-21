<?php
header('Content-Type: application/json; charset=utf-8');
header('X-Robots-Tag: noindex');

if (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit;
}

$dataFile = __DIR__ . '/counter.json';

// Page mapping for human-readable names in English and Hindi
$pageNames = [
    'index.html' => ['en' => 'Home', 'hi' => 'होम'],
    'passport-photo-maker.html' => ['en' => 'Passport Photo Maker', 'hi' => 'पासपोर्ट फोटो मेकर'],
    'photo-signature-resize.html' => ['en' => 'Photo & Signature Resize', 'hi' => 'फोटो और सिग्नेचर रिसाइज़'],
    'photo-sheet-print.html' => ['en' => 'Photo Sheet Print', 'hi' => 'फोटो शीट प्रिंट'],
    'a4-print.html' => ['en' => 'ID Card A4 Print', 'hi' => 'ID कार्ड A4 प्रिंट'],
    'english-to-hindi-typing.html' => ['en' => 'English to Hindi Typing', 'hi' => 'इंग्लिश टू हिंदी टाइपिंग'],
    'compress-image.html' => ['en' => 'Compress Image', 'hi' => 'इमेज कंप्रेस'],
    'compress-video.html' => ['en' => 'Compress Video', 'hi' => 'वीडियो कंप्रेस'],
    'pdf-tools.html' => ['en' => 'PDF Tools', 'hi' => 'PDF टूल्स'],
    'image-to-pdf.html' => ['en' => 'Image to PDF', 'hi' => 'इमेज से PDF'],
    'doc-to-pdf.html' => ['en' => 'Word to PDF', 'hi' => 'Word से PDF'],
    'pdf-to-word.html' => ['en' => 'PDF to Word', 'hi' => 'PDF से Word'],
    'compress-pdf.html' => ['en' => 'Compress PDF', 'hi' => 'PDF कंप्रेस'],
    'pdf-manager.html' => ['en' => 'PDF Manager', 'hi' => 'PDF मैनेजर'],
    'privacy.html' => ['en' => 'Privacy', 'hi' => 'प्राइवेसी'],
    'terms.html' => ['en' => 'Terms of use', 'hi' => 'नियम व शर्तें']
];

// Default baseline data
$defaultData = [
    'total_visitors' => 0,
    'total_views' => 0,
    'pages' => [
        'index.html' => ['views' => 0, 'visitors' => 0],
        'passport-photo-maker.html' => ['views' => 0, 'visitors' => 0],
        'photo-signature-resize.html' => ['views' => 0, 'visitors' => 0],
        'photo-sheet-print.html' => ['views' => 0, 'visitors' => 0],
        'a4-print.html' => ['views' => 0, 'visitors' => 0],
        'english-to-hindi-typing.html' => ['views' => 0, 'visitors' => 0],
        'compress-image.html' => ['views' => 0, 'visitors' => 0],
        'compress-video.html' => ['views' => 0, 'visitors' => 0],
        'pdf-tools.html' => ['views' => 0, 'visitors' => 0],
        'image-to-pdf.html' => ['views' => 0, 'visitors' => 0],
        'doc-to-pdf.html' => ['views' => 0, 'visitors' => 0],
        'pdf-to-word.html' => ['views' => 0, 'visitors' => 0],
        'compress-pdf.html' => ['views' => 0, 'visitors' => 0],
        'pdf-manager.html' => ['views' => 0, 'visitors' => 0]
    ],
    'visitors' => [], // unique visitor hashes
    'last_updated' => date('c')
];

// Polyfill for PHP 7 (XAMPP older versions)
if (!function_exists('str_ends_with')) {
    function str_ends_with($h, $n) { return $n === '' || substr($h, -strlen($n)) === $n; }
}

// Helper to sanitize page name
$reqPage = isset($_GET['page']) ? trim($_GET['page']) : (isset($_POST['page']) ? trim($_POST['page']) : 'index.html');
$reqPage = basename(parse_url($reqPage, PHP_URL_PATH) ?: 'index.html');
if (!$reqPage || $reqPage === '/' || $reqPage === '.') {
    $reqPage = 'index.html';
}
if (!str_ends_with($reqPage, '.html') && !str_ends_with($reqPage, '.php')) {
    $reqPage .= '.html';
}

if (!isset($pageNames[$reqPage])) {
    $reqPage = 'index.html';
}

$action = isset($_GET['action']) ? $_GET['action'] : (isset($_POST['action']) ? $_POST['action'] : 'record');
$visitorId = isset($_GET['vid']) ? trim($_GET['vid']) : (isset($_POST['vid']) ? trim($_POST['vid']) : '');

// Safe file lock reading and writing
$fp = fopen($dataFile, 'c+');
if (!$fp) {
    echo json_encode(['error' => 'Cannot open counter data file']);
    exit;
}

flock($fp, LOCK_EX);
$fileSize = filesize($dataFile);
if ($fileSize > 0) {
    $content = fread($fp, $fileSize);
    $data = json_decode($content, true);
    if (!is_array($data)) {
        $data = $defaultData;
    }
} else {
    $data = $defaultData;
}

// Ensure all current pages exist in data
foreach ($pageNames as $p => $names) {
    if (!isset($data['pages'][$p])) {
        $data['pages'][$p] = ['views' => 0, 'visitors' => 0];
    }
}

if ($action === 'record') {
    // Unique identification via visitorId + IP
    $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    $hashKey = md5(($visitorId ?: 'anon') . '_' . $ip);
    
    // Check if new global visitor
    if (!isset($data['visitors'][$hashKey])) {
        $data['visitors'][$hashKey] = ['time' => time(), 'pages' => []];
        $data['total_visitors']++;
    }
    
    // Check if new visitor for this specific page
    $isNewPageVisitor = false;
    if (!in_array($reqPage, $data['visitors'][$hashKey]['pages'] ?? [])) {
        $data['visitors'][$hashKey]['pages'][] = $reqPage;
        $isNewPageVisitor = true;
    }

    // Increment views
    $data['total_views']++;
    if (!isset($data['pages'][$reqPage])) {
        $data['pages'][$reqPage] = ['views' => 0, 'visitors' => 0];
    }
    $data['pages'][$reqPage]['views']++;
    if ($isNewPageVisitor) {
        $data['pages'][$reqPage]['visitors']++;
    }

    // Keep visitors list trimmed to latest 3,000 hashes to prevent large file size
    if (count($data['visitors']) > 3000) {
        $data['visitors'] = array_slice($data['visitors'], -2500, null, true);
    }

    $data['last_updated'] = date('c');

    // Write back
    ftruncate($fp, 0);
    rewind($fp);
    fwrite($fp, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

flock($fp, LOCK_UN);
fclose($fp);

// Format list of all pages for the detailed breakdown
$pagesList = [];
foreach ($data['pages'] as $p => $stat) {
    $names = $pageNames[$p] ?? ['en' => ucfirst(str_replace(['-', '.html'], [' ', ''], $p)), 'hi' => ucfirst(str_replace(['-', '.html'], [' ', ''], $p))];
    $pagesList[] = [
        'page' => $p,
        'name_en' => $names['en'],
        'name_hi' => $names['hi'],
        'views' => $stat['views'] ?? 0,
        'visitors' => $stat['visitors'] ?? 0
    ];
}

// Sort pages by visitors descending
usort($pagesList, function ($a, $b) {
    return ($b['visitors'] ?? 0) <=> ($a['visitors'] ?? 0);
});

$currentPageStats = $data['pages'][$reqPage] ?? ['views' => 0, 'visitors' => 0];

echo json_encode([
    'success' => true,
    'page' => $reqPage,
    'pageViews' => $currentPageStats['views'],
    'pageVisitors' => $currentPageStats['visitors'],
    'totalVisitors' => $data['total_visitors'],
    'totalViews' => $data['total_views'],
    'allPages' => $pagesList,
    'lastUpdated' => $data['last_updated']
], JSON_UNESCAPED_UNICODE);
