<?php

$path = dirname(__DIR__, 2).'/resources/views/partials/home-content.blade.php';
$content = file_get_contents($path);

$content = preg_replace(
    "/\{\{\s*asset\('assets\/([^'\"]+)\"/",
    "{{ asset('assets/$1') }}\"",
    $content
);

$content = preg_replace(
    "/\{\{\s*url\('\/projects\/([^'\"]+)\"/",
    "{{ route('projects.show', '$1') }}\"",
    $content
);

$content = preg_replace(
    "/\{\{\s*url\('\/blog\/([^'\"]+)\"/",
    "{{ route('blog.show', '$1') }}\"",
    $content
);

$content = preg_replace(
    '/@lang\(\'portfolio\.([^\']+)\'\)([^>]*)>([^<]+)</',
    '@lang(\'portfolio.$1\')$2>{{ __(\'portfolio.$1\') }}<',
    $content
);

$content = str_replace(".html')", "')", $content);

$content = preg_replace(
    "/@lang\('portfolio\.[^']+'\)\>/",
    '>',
    $content
);

file_put_contents($path, $content);
echo "Fixed home-content.blade.php\n";
