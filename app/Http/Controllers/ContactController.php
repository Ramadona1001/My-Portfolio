<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Models\ContactMessage;
use App\Notifications\ContactMessageReceived;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Notification;

class ContactController extends Controller
{
    public function store(ContactRequest $request): JsonResponse
    {
        $message = ContactMessage::create([
            ...$request->validated(),
            'locale' => app()->getLocale(),
            'ip_address' => $request->ip(),
        ]);

        $adminEmail = config('mail.from.address');

        if ($adminEmail) {
            Notification::route('mail', $adminEmail)
                ->notify(new ContactMessageReceived($message));
        }

        return response()->json([
            'message' => __('portfolio.contact.form.success'),
        ]);
    }
}
