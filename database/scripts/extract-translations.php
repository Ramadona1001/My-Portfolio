<?php

/**
 * One-time script: extract JS translations into Laravel lang files.
 * Usage: php database/scripts/extract-translations.php
 */

$basePath = dirname(__DIR__, 2);
$scriptJs = file_get_contents($basePath.'/legacy-static/js/script.js');
$detailJs = file_get_contents($basePath.'/legacy-static/js/detail-i18n.js');

function extractLocaleBlock(string $content, string $locale): string
{
    $patterns = [
        "{$locale}: Object.assign({",
        "{$locale}: {",
    ];

    foreach ($patterns as $marker) {
        $start = strpos($content, $marker);

        if ($start === false) {
            continue;
        }

        $start += strlen($marker);
        $depth = 1;
        $length = strlen($content);
        $block = '';

        for ($i = $start; $i < $length; $i++) {
            $char = $content[$i];

            if ($char === '{') {
                $depth++;
            } elseif ($char === '}') {
                $depth--;

                if ($depth === 0) {
                    return $block;
                }
            }

            $block .= $char;
        }
    }

    return '';
}

function parseKeyValues(string $block): array
{
    $result = [];
    preg_match_all("/'([^']+)':\s*(\[[^\]]*\]|'(?:\\\\'|[^'])*')/s", $block, $matches, PREG_SET_ORDER);

    foreach ($matches as $match) {
        $key = $match[1];
        $value = $match[2];

        if (str_starts_with($value, '[')) {
            preg_match_all("/'((?:\\\\'|[^'])*)'/", $value, $arrayMatches);
            $result[$key] = array_map(
                fn ($item) => stripcslashes(str_replace("\\'", "'", $item)),
                $arrayMatches[1] ?? []
            );
        } else {
            $result[$key] = stripcslashes(trim($value, "'"));
        }
    }

    return $result;
}

function nestKeys(array $flat): array
{
    $nested = [];

    foreach ($flat as $key => $value) {
        $parts = explode('.', $key);
        $ref = &$nested;

        foreach ($parts as $index => $part) {
            if ($index === count($parts) - 1) {
                $ref[$part] = $value;
            } else {
                if (! isset($ref[$part]) || ! is_array($ref[$part])) {
                    $ref[$part] = [];
                }
                $ref = &$ref[$part];
            }
        }
    }

    return $nested;
}

function exportPhpArray(array $array, int $indent = 1): string
{
    $pad = str_repeat('    ', $indent);
    $lines = ['['];

    foreach ($array as $key => $value) {
        $exportedKey = var_export($key, true);

        if (is_array($value)) {
            $lines[] = "{$pad}{$exportedKey} => ".trim(exportPhpArray($value, $indent + 1)).',';
        } else {
            $lines[] = "{$pad}{$exportedKey} => ".var_export($value, true).',';
        }
    }

    $lines[] = str_repeat('    ', $indent - 1).']';

    return implode(PHP_EOL, $lines);
}

foreach (['en', 'ar'] as $locale) {
    $block = extractLocaleBlock($scriptJs, $locale);
    $detailBlock = extractLocaleBlock($detailJs, $locale);
    $translations = array_merge(parseKeyValues($detailBlock), parseKeyValues($block));

    $translations['meta'] = [
        'title' => $locale === 'ar'
            ? 'أليكس مورغان | مطور Full-Stack ومستشار مستقل'
            : 'Alex Morgan | Full-Stack Developer & Freelance Consultant',
        'description' => $locale === 'ar'
            ? 'مطور full-stack ومستشار مستقل متخصص في تطبيقات الويب الحديثة وتصميم UI/UX والحلول الرقمية القابلة للتوسع.'
            : 'Premium full-stack developer and freelance consultant specializing in modern web applications, UI/UX design, and scalable digital solutions.',
        'keywords' => $locale === 'ar'
            ? 'مطور full-stack, مطور مستقل, مطور ويب, مصمم UI UX, portfolio, React, Node.js'
            : 'full stack developer, freelance developer, web developer, UI UX designer, portfolio, hire developer, React, Node.js',
    ];

    $nested = nestKeys($translations);
    $dir = $basePath."/lang/{$locale}";

    if (! is_dir($dir)) {
        mkdir($dir, 0777, true);
    }

    $content = "<?php\n\nreturn ".exportPhpArray($nested).";\n";
    file_put_contents("{$dir}/portfolio.php", $content);

    echo "Generated lang/{$locale}/portfolio.php with ".count($translations)." keys".PHP_EOL;
}
