<?php

namespace App\Http\Middleware;

use App\Models\PostRedirect;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RedirectBlogSlug
{
    public function handle(Request $request, Closure $next): Response
    {
        $locale = app()->getLocale();
        $segments = $request->segments();

        if (count($segments) >= 3 && $segments[1] === 'blog' && ! in_array($segments[2], ['category', 'tag', 'author'], true)) {
            $from = $segments[2];
            $redirect = PostRedirect::query()
                ->where('locale', $locale)
                ->where('from_slug', $from)
                ->first();

            if ($redirect) {
                return redirect(localized_url('/blog/'.$redirect->to_slug, $locale), $redirect->status_code);
            }
        }

        return $next($request);
    }
}