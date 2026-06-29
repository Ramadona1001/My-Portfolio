<?php

$csvPath = $argv[1] ?? dirname(__DIR__, 3).'/domain-check-batch3-results.csv';
$dataPath = dirname(__DIR__).'/data/live-portfolio-projects.php';
$summaryPath = dirname(__DIR__, 3).'/domain-check-batch3-summary.md';

function isValidPortfolioRedirect(string $domain, string $finalUrl): bool
{
    $domain = strtolower($domain);
    $host = strtolower(parse_url($finalUrl, PHP_URL_HOST) ?? '');

    if ($host === '' || $host === $domain || str_ends_with($host, '.'.$domain)) {
        return true;
    }

    $brand = explode('.', $domain)[0];

    if (strlen($brand) >= 4 && str_contains($host, $brand)) {
        return true;
    }

    $inputBase = preg_replace('/\.(sa|com|net|co|app|shop|me|info|online|vip)(\.[a-z]+)?$/', '', $domain);
    $finalBase = preg_replace('/\.(sa|com|net|co|app|shop|me|info|online|vip)(\.[a-z]+)?$/', '', $host);

    return $inputBase !== '' && (
        str_contains($finalBase, $inputBase) || str_contains($inputBase, $finalBase)
    );
}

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
$skippedDuplicate = [];
$skippedExcluded = [];

foreach ($csv as $row) {
    if (($row[2] ?? '') !== 'OK') {
        continue;
    }

    $domain = $row[0];
    $finalUrl = $row[5] ?: 'https://'.$domain.'/';
    $title = html_entity_decode(strip_tags($row[6] ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8');

    foreach ($excludeTitlePatterns as $pattern) {
        if ($title !== '' && preg_match($pattern, $title)) {
            $skippedExcluded[] = $domain;
            continue 2;
        }
    }

    if (str_contains(strtolower($finalUrl), 'hugedomains.com')) {
        $skippedExcluded[] = $domain;
        continue;
    }

    if (! isValidPortfolioRedirect($domain, $finalUrl)) {
        $skippedExcluded[] = $domain;
        continue;
    }

    if (in_array($domain, $existingDomains, true)) {
        $skippedDuplicate[] = $domain;
        continue;
    }

    if ($title === '' || $title === 'Redirecting...' || str_contains($title, 'site.shared.')) {
        $title = ucwords(str_replace(['-', '.'], ' ', preg_replace('/\.(com|sa|co|net|org|me|app|info|shop|vip)(\.[a-z]+)?$/i', '', $domain)));
    }

    $existing[] = [
        'domain' => $domain,
        'title' => $title,
        'url' => $finalUrl,
    ];

    $existingDomains[] = $domain;
    $added[] = ['domain' => $domain, 'title' => $title, 'url' => $finalUrl];
}

file_put_contents($dataPath, "<?php\n\nreturn ".var_export($existing, true).";\n");

$working = [];
$partial = [];
$down = [];

foreach ($csv as $row) {
    $domain = $row[0];
    $https = $row[2] ?? '';
    $status = $row[4] ?? '';
    $finalUrl = $row[5] ?? '';
    $title = $row[6] ?? '';
    $error = $row[7] ?? '';
    $entry = compact('domain', 'https', 'status', 'finalUrl', 'title', 'error');

    if ($https === 'OK') {
        $excluded = str_contains(strtolower($finalUrl), 'hugedomains.com');
        foreach ($excludeTitlePatterns as $pattern) {
            if ($title !== '' && preg_match($pattern, $title)) {
                $excluded = true;
                break;
            }
        }
        if ($excluded) {
            $partial[] = array_merge($entry, ['note' => 'HTTPS reachable but parking/for-sale page']);
        } else {
            $working[] = $entry;
        }
    } elseif (($row[1] ?? '') === 'YES' && $status !== '') {
        $partial[] = array_merge($entry, ['note' => 'HTTP only or non-HTTPS redirect']);
    } else {
        $down[] = $entry;
    }
}

$lines = [
    '# Domain Check Batch 3 Summary',
    '',
    'Checked: '.count($csv).' domains',
    'Working (HTTPS): '.count($working),
    'Added to seeder: '.count($added),
    'Skipped duplicate: '.count($skippedDuplicate),
    'Partial / excluded: '.count($partial),
    'Down: '.count($down),
    'Total live projects in seeder: '.count($existing),
    '',
    '## Added to portfolio seeder',
    '',
];

foreach ($added as $row) {
    $lines[] = sprintf('- **%s** — %s (%s)', $row['domain'], $row['title'], $row['url']);
}

if ($skippedDuplicate) {
    $lines[] = '';
    $lines[] = '## Already in seeder (skipped)';
    $lines[] = '';
    foreach ($skippedDuplicate as $domain) {
        $lines[] = "- **{$domain}**";
    }
}

$lines[] = '';
$lines[] = '## Partial — not added';
$lines[] = '';
foreach ($partial as $row) {
    $lines[] = sprintf('- **%s** — %s (%s)', $row['domain'], $row['note'], $row['finalUrl'] ?: $row['error']);
}

$lines[] = '';
$lines[] = '## Down — not added';
$lines[] = '';
foreach ($down as $row) {
    $lines[] = sprintf('- **%s** — %s', $row['domain'], $row['error'] ?: 'No DNS / connection failed');
}

file_put_contents($summaryPath, implode(PHP_EOL, $lines).PHP_EOL);

echo 'Added '.count($added)." new projects.\n";
echo 'Skipped duplicates: '.count($skippedDuplicate)."\n";
echo 'Total live projects: '.count($existing)."\n";
echo "Summary: {$summaryPath}\n";
