<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreInquiryRequest;
use App\Mail\InquiryAutoReply;
use App\Mail\NewInquiryNotification;
use App\Models\Inquiry;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class InquiryController extends Controller
{
    /** POST /api/inquiries: used by the contact form and the chat widget (throttled, see routes/api.php). */
    public function store(StoreInquiryRequest $request): JsonResponse
    {
        $success = [
            'message' => 'Thank you. Your message was sent. I will get back to you as soon as I can.',
        ];

        // Honeypot filled in: almost certainly a bot. Pretend it worked, save nothing.
        if ($request->filled('website')) {
            return response()->json($success, 201);
        }

        // 1) Save first, so an inquiry is never lost.
        $inquiry = Inquiry::create($request->validated() + [
            'status' => 'new',
            'ip_address' => $request->ip(),
        ]);

        // 2) Then send emails, after the visitor already has their response.
        $this->sendEmails($inquiry);

        return response()->json($success, 201);
    }

    private function sendEmails(Inquiry $inquiry): void
    {
        $owner = config('admin.notify_email');
        $autoreply = config('admin.autoreply');

        dispatch(function () use ($inquiry, $owner, $autoreply) {
            if ($owner) {
                try {
                    Mail::to($owner)->send(new NewInquiryNotification($inquiry));
                } catch (Throwable $e) {
                    Log::error('Could not send inquiry notification', ['inquiry_id' => $inquiry->getKey(), 'error' => $e->getMessage()]);
                }
            }

            if ($autoreply) {
                try {
                    Mail::to($inquiry->email, $inquiry->name)->send(new InquiryAutoReply($inquiry));
                } catch (Throwable $e) {
                    Log::error('Could not send inquiry auto-reply', ['inquiry_id' => $inquiry->getKey(), 'error' => $e->getMessage()]);
                }
            }
        })->afterResponse();
    }
}
