<?php

namespace App\Http\Controllers;

use App\Mail\LeadCreated;
use App\Models\Lead;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;

class ContactController extends Controller
{
    public function submit(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:50',
            'service' => 'nullable|string|max:100',
            'location' => 'nullable|string|max:255',
            'message' => 'required|string',
        ]);

        $lead = Lead::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'service' => $validated['service'] ?? null,
            'location' => $validated['location'] ?? null,
            'message' => $validated['message'],
            'source' => 'website_contact_form',
        ]);

        // Defer email notification to queue for faster response
        $this->notifyLeadByEmailAsync($lead);

        return redirect()->route('contact')
            ->with('success', 'Thank you! Your message has been sent. We\'ll get back to you within 24 hours.');
    }

    /**
     * Queue email notification for async processing (faster response).
     */
    public static function notifyLeadByEmailAsync(Lead $lead): void
    {
        // If queue is not configured, send synchronously as fallback
        if (config('queue.default') === 'sync') {
            self::notifyLeadByEmail($lead);
            return;
        }

        // Defer to queue for faster page response
        Queue::push(function () use ($lead) {
            self::notifyLeadByEmail($lead);
        });
    }

    public static function notifyLeadByEmail(Lead $lead): void
    {
        $mailFrom = config('mail.from.address');
        $notifyTo = config('mail.lead_notify_to');

        if (! is_string($notifyTo) || $notifyTo === '' || $notifyTo === 'hello@example.com') {
            if (! is_string($mailFrom) || $mailFrom === '' || $mailFrom === 'hello@example.com') {
                Log::info('Lead created (email not sent — mail not configured)', ['lead_id' => $lead->id]);

                return;
            }
            $notifyTo = $mailFrom;
        }

        try {
            Mail::to($notifyTo)->send(new LeadCreated($lead));
        } catch (\Throwable $e) {
            Log::warning('Lead notification email failed', [
                'lead_id' => $lead->id,
                'to' => $notifyTo,
                'error' => $e->getMessage(),
            ]);
        }
    }
}
