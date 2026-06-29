<?php

/**
 * Split home-content.blade.php into section partials.
 * Usage: php database/scripts/split-home-sections.php
 */

$basePath = dirname(__DIR__, 2);
$content = file_get_contents($basePath.'/resources/views/partials/home-content.blade.php');
$sectionsDir = $basePath.'/resources/views/sections';

if (! is_dir($sectionsDir)) {
    mkdir($sectionsDir, 0777, true);
}

preg_match_all('/<!-- ([^-]+) -->\s*\n\s*<section id="([^"]+)"[^>]*>.*?<\/section>/s', $content, $matches, PREG_SET_ORDER);

foreach ($matches as $match) {
    $key = $match[2];
    $sectionHtml = $match[0];
    file_put_contents("{$sectionsDir}/{$key}.blade.php", "@php(\$locale = app()->getLocale();)\n".$sectionHtml."\n");
    echo "Created sections/{$key}.blade.php\n";
}

// Extract loader (before main)
if (preg_match('/(<!-- Loading Screen.*?<\/div>\s*)/s', $content, $loaderMatch)) {
    $siteDir = $basePath.'/resources/views/partials/site';
    if (! is_dir($siteDir)) {
        mkdir($siteDir, 0777, true);
    }
    file_put_contents("{$siteDir}/loader.blade.php", trim($loaderMatch[1]));
    echo "Created partials/site/loader.blade.php\n";
}

// Extract nav + overlay from home content lines 29-79
if (preg_match('/(<!-- Navigation -->.*?<div class="mobile-nav-overlay"[^>]*><\/div>)/s', $content, $navMatch)) {
    file_put_contents("{$basePath}/resources/views/partials/site/nav.blade.php", trim($navMatch[1]));
    echo "Created partials/site/nav.blade.php\n";
}

// Extract footer from home content
if (preg_match('/(<footer class="site-footer".*?<\/footer>)/s', $content, $footerMatch)) {
    file_put_contents("{$basePath}/resources/views/partials/site/footer.blade.php", trim($footerMatch[1]));
    echo "Created partials/site/footer.blade.php\n";
}

if (preg_match('/(<!-- Mobile Bottom Navigation -->.*?<\/nav>)/s', $content, $mobileNavMatch)) {
    file_put_contents("{$basePath}/resources/views/partials/site/mobile-nav.blade.php", trim($mobileNavMatch[1]));
    echo "Created partials/site/mobile-nav.blade.php\n";
}

echo "Done.\n";
