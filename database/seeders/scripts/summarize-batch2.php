<?php

$csvPath = dirname(__DIR__, 3).'/domain-check-batch2-results.csv';
$csv = array_map('str_getcsv', file($csvPath));
array_shift($csv);

$working = [];
$partial = [];
$down = [];

$excludeTitlePatterns = [
    '/hugedomains/i',
    '/for sale/i',
    '/redirection page/i',
    '/megaplusredirection/i',
];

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

$reportPath = dirname(__DIR__, 3).'/domain-check-batch2-summary.md';
$lines = [
    '# Domain Check Batch 2 Summary',
    '',
    'Checked: '.count($csv).' domains',
    'Working (HTTPS, added to seeder): '.count($working),
    'Partial / excluded: '.count($partial),
    'Down: '.count($down),
    '',
    '## Working — added to portfolio seeder',
    '',
];

foreach ($working as $row) {
    $lines[] = sprintf('- **%s** — %s (%s)', $row['domain'], $row['title'] ?: 'No title', $row['finalUrl']);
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

file_put_contents($reportPath, implode(PHP_EOL, $lines).PHP_EOL);

echo "Report written to {$reportPath}\n";
