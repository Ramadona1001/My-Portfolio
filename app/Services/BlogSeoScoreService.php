<?php

namespace App\Services;

use App\Models\Post;

class BlogSeoScoreService
{
    /**
     * @return array{score: int, status: string, issues: list<string>, recommendations: list<string>}
     */
    public function analyze(Post $post, string $locale): array
    {
        $issues = [];
        $recommendations = [];
        $score = 0;

        $title = $post->getTranslation('title', $locale, false);
        $description = $post->seo?->getTranslation('meta_description', $locale, false)
            ?: $post->getTranslation('excerpt', $locale, false);
        $focus = $post->getTranslation('focus_keyword', $locale, false)
            ?: $post->seo?->getTranslation('focus_keyword', $locale, false);
        $slug = app(BlogSlugService::class)->slugForLocale($post, $locale);
        $body = strip_tags($post->getTranslation('body', $locale, false) ?: '');
        $alt = $post->getTranslation('featured_image_alt', $locale, false);

        if ($title) {
            $score += 15;
            $len = mb_strlen($title);
            if ($len < 30 || $len > 60) {
                $recommendations[] = __('Keep the meta title between 30 and 60 characters.');
            } else {
                $score += 10;
            }
        } else {
            $issues[] = __('Missing title for this language.');
        }

        if ($description) {
            $score += 15;
            $len = mb_strlen($description);
            if ($len < 120 || $len > 160) {
                $recommendations[] = __('Meta description should be about 120–160 characters.');
            } else {
                $score += 10;
            }
        } else {
            $issues[] = __('Missing meta description or excerpt.');
        }

        if ($focus) {
            $score += 10;
            if ($title && ! str_contains(mb_strtolower($title), mb_strtolower($focus))) {
                $issues[] = __('Focus keyword is not in the title.');
            } else {
                $score += 5;
            }
            if ($slug && str_contains($slug, str($focus)->slug())) {
                $score += 5;
            } else {
                $recommendations[] = __('Include the focus keyword in the slug.');
            }
            if ($description && str_contains(mb_strtolower($description), mb_strtolower($focus))) {
                $score += 5;
            }
        } else {
            $recommendations[] = __('Add a focus keyword for this language.');
        }

        if ($alt) {
            $score += 10;
        } else {
            $issues[] = __('Featured image alt text is missing.');
        }

        if (mb_strlen($body) >= 600) {
            $score += 15;
        } elseif (mb_strlen($body) >= 300) {
            $score += 8;
            $recommendations[] = __('Longer content often performs better (aim for 600+ words).');
        } else {
            $issues[] = __('Content is short for SEO.');
        }

        if (preg_match('/<h2/i', $post->getTranslation('body', $locale, false) ?: '') || $post->getTranslation('heading_1', $locale, false)) {
            $score += 10;
        } else {
            $recommendations[] = __('Use headings (H2) to structure the article.');
        }

        $score = min(100, $score);

        $status = match (true) {
            $score >= 75 => 'success',
            $score >= 50 => 'warning',
            default => 'danger',
        };

        return compact('score', 'status', 'issues', 'recommendations');
    }
}