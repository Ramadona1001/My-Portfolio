<?php

/**
 * Convert legacy index.html body to Blade partial.
 * Usage: php database/scripts/convert-home-blade.php
 */

$basePath = dirname(__DIR__, 2);
$html = file_get_contents($basePath.'/legacy-static/index.html');

if (! preg_match('/<body[^>]*>(.*)<\/body>/s', $html, $matches)) {
    exit("Could not find body content\n");
}

$body = $matches[1];

$replacements = [
    'href="assets/' => 'href="{{ asset(\'assets/',
    'src="assets/' => 'src="{{ asset(\'assets/',
    'href="css/' => 'href="{{ asset(\'css/',
    'src="css/' => 'src="{{ asset(\'css/',
    'href="js/' => 'href="{{ asset(\'js/',
    'src="js/' => 'src="{{ asset(\'js/',
    'href="projects/' => 'href="{{ url(\'/projects/',
    'href="blog/' => 'href="{{ url(\'/blog/',
];

foreach ($replacements as $search => $replace) {
    $body = str_replace($search, $replace, $body);
}

$body = preg_replace('/(\{\{ asset\(\'assets\/[^\']+\'\))(?![\}])/', '$1) }}', $body);
$body = preg_replace('/(\{\{ asset\(\'css\/[^\']+\'\))(?![\}])/', '$1) }}', $body);
$body = preg_replace('/(\{\{ asset\(\'js\/[^\']+\'\))(?![\}])/', '$1) }}', $body);
$body = preg_replace('/(\{\{ url\(\'\/projects\/[^\']+\'\))(?![\}])/', '$1) }}', $body);
$body = preg_replace('/(\{\{ url\(\'\/blog\/[^\']+\'\))(?![\}])/', '$1) }}', $body);

$body = str_replace('data-i18n="', 'data-i18n="@lang(\'portfolio.', $body);
$body = preg_replace('/data-i18n="@lang\(\'portfolio\.([^"\']+)"([^>]*)>/', '@lang(\'portfolio.$1\')$2>', $body);

$targetDir = $basePath.'/resources/views/partials';
if (! is_dir($targetDir)) {
    mkdir($targetDir, 0777, true);
}

file_put_contents($targetDir.'/home-content.blade.php', $body);
echo "Generated resources/views/partials/home-content.blade.php\n";
