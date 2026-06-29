<?php

$csv = array_map('str_getcsv', file(dirname(__DIR__, 3).'/domain-check-results.csv'));
array_shift($csv);

$rows = [];

foreach ($csv as $row) {
    if (($row[2] ?? '') !== 'OK') {
        continue;
    }

    $domain = $row[0];

    if ($domain === 'carwash-sa.com') {
        continue;
    }

    $title = html_entity_decode(strip_tags($row[6] ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8');

    if ($title === '' || $title === 'Redirecting...') {
        $title = ucwords(str_replace(['-', '.'], ' ', preg_replace('/\.(com|sa|co|net|org|kw)(\.[a-z]+)?$/i', '', $domain)));
    }

    $rows[] = [
        'domain' => $domain,
        'title' => $title,
        'url' => $row[5] ?: 'https://'.$domain.'/',
    ];
}

$path = dirname(__DIR__).'/data/live-portfolio-projects.php';
file_put_contents($path, "<?php\n\nreturn ".var_export($rows, true).";\n");

echo count($rows)." projects exported to {$path}\n";
