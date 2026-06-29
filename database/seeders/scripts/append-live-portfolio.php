<?php

$csvPath = dirname(__DIR__, 3).'/domain-check-batch2-results.csv';
$dataPath = dirname(__DIR__).'/data/live-portfolio-projects.php';

$existing = file_exists($dataPath) ? require $dataPath : [];
$existingDomains = array_column($existing, 'domain');

$excludeTitlePatterns = [
    '/hugedomains/i',
    '/for sale/i',
    '/redirection page/i',
    '/megaplusredirection/i',
];

$csv = array_map('str_getcsv', file($csvPath));
array_shift($csv);

$added = [];

foreach ($csv as $row) {
    if (($row[2] ?? '') !== 'OK') {
        continue;
    }

    $domain = $row[0];
    $finalUrl = $row[5] ?: 'https://'.$domain.'/';
    $title = html_entity_decode(strip_tags($row[6] ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8');

    foreach ($excludeTitlePatterns as $pattern) {
        if ($title !== '' && preg_match($pattern, $title)) {
            continue 2;
        }
    }

    if (str_contains(strtolower($finalUrl), 'hugedomains.com')) {
        continue;
    }

    if (in_array($domain, $existingDomains, true)) {
        continue;
    }

    if ($title === '' || $title === 'Redirecting...' || str_contains($title, 'site.shared.')) {
        $title = ucwords(str_replace(['-', '.'], ' ', preg_replace('/\.(com|sa|co|net|org|me|app|info)(\.[a-z]+)?$/i', '', $domain)));
    }

    $existing[] = [
        'domain' => $domain,
        'title' => $title,
        'url' => $finalUrl,
    ];

    $existingDomains[] = $domain;
    $added[] = $domain;
}

file_put_contents($dataPath, "<?php\n\nreturn ".var_export($existing, true).";\n");

echo 'Added '.count($added)." new projects.\n";
echo 'Total projects: '.count($existing)."\n";

if ($added) {
    echo "\nNew domains:\n";
    foreach ($added as $domain) {
        echo " - {$domain}\n";
    }
}
