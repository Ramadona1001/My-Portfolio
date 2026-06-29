<?php

namespace App\Http\Controllers;

use App\Http\Requests\NewsletterRequest;
use App\Models\NewsletterSubscriber;
use Illuminate\Http\JsonResponse;

class NewsletterController extends Controller
{
    public function store(NewsletterRequest $request): JsonResponse
    {
        NewsletterSubscriber::updateOrCreate(
            ['email' => $request->validated('email')],
            [
                'locale' => app()->getLocale(),
                'subscribed_at' => now(),
                'unsubscribed_at' => null,
            ]
        );

        return response()->json([
            'message' => __('portfolio.footer.newsletter.success'),
        ]);
    }
}
