<?php

$path = dirname(__DIR__).'/data/live-portfolio-projects.php';
$rows = require $path;

$filtered = array_values(array_filter($rows, function (array $row): bool {
    $domain = strtolower($row['domain']);
    $host = strtolower(parse_url($row['url'], PHP_URL_HOST) ?? '');

    if ($host === $domain || str_ends_with($host, '.'.$domain)) {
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
}));

$removed = count($rows) - count($filtered);

file_put_contents($path, "<?php\n\nreturn ".var_export($filtered, true).";\n");

echo "Removed {$removed} invalid redirects. Total: ".count($filtered).PHP_EOL;
