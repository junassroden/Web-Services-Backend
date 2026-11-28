<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreInquiryRequest;
use App\Mail\InquiryReceived;
use App\Models\Inquiry;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class InquiryController extends Controller
{
    /** POST /api/inquiries (throttled, see routes/api.php) */
    public function store(StoreInquiryRequest $request): JsonResponse
    {
        $success = [
            'message' => 'Thank you! Your inquiry was sent. I will get back to you as soon as I can.',
        ];

        // Honeypot filled in: almost certainly a bot. Pretend it worked, save nothing.
        if ($request->filled('website')) {
            return response()->json($success, 201);
        }

        $inquiry = Inquiry::create($request->validated() + [
            'status' => 'new',
            'ip_address' => $request->ip(),
        ]);

        $this->notifyOwner($inquiry);

        return response()->json($success, 201);
    }

    /**
     * Email the owner about the new inquiry, after the visitor already has their response.
     * The inquiry is saved in the database either way, so a mail problem never loses a message.
     */
    private function notifyOwner(Inquiry $inquiry): void
    {
        $to = config('admin.notify_email');
        if (! $to) {
            return;
        }

        dispatch(function () use ($inquiry, $to) {
            try {
                Mail::to($to)->send(new InquiryReceived($inquiry));
            } catch (Throwable $e) {
                Log::error('Could not send inquiry email', ['inquiry_id' => $inquiry->id, 'error' => $e->getMessage()]);
            }
        })->afterResponse();
    }
}
