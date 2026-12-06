<?php

namespace App\Http\Controllers;

use App\Mail\NewContactMessage;
use App\Models\ContactMessage;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactMessageController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'email' => ['required', 'email', 'max:255'],
            'subject' => ['required', 'string', 'max:120'],
            'message' => ['required', 'string', 'max:2000'],
        ]);

        $contactMessage = ContactMessage::create($validated);
        $siteSettings = SiteSetting::current();

        if ($siteSettings->contact_form_notifications_enabled) {
            Mail::to($siteSettings->contact_notification_email ?: $siteSettings->support_email)
                ->send(new NewContactMessage($contactMessage, $siteSettings->site_name));
        }

        return back()->with('success', 'Thanks! Your message has been received.');
    }
}
