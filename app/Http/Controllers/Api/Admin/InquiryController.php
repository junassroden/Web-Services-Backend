<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\InquiryResource;
use App\Models\Inquiry;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class InquiryController extends Controller
{
    /** GET /api/admin/inquiries?status=&search=&page= */
    public function index(Request $request)
    {
        $request->validate([
            'status' => ['nullable', Rule::in(Inquiry::STATUSES)],
            'search' => ['nullable', 'string', 'max:100'],
            'source' => ['nullable', Rule::in(Inquiry::SOURCES)],
        ]);

        $inquiries = Inquiry::with('package')
            ->when($request->query('status'), fn ($q, $status) => $q->where('status', $status))
            ->when($request->query('source'), fn ($q, $source) => $q->where('source', $source))
            ->when($request->query('search'), function ($q, $search) {
                $q->where(fn ($q) => $q
                    ->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('business_name', 'like', "%{$search}%"));
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return InquiryResource::collection($inquiries)->additional([
            'counts' => Inquiry::selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status'),
        ]);
    }

    /** GET /api/admin/inquiries/{inquiry} */
    public function show(Inquiry $inquiry)
    {
        return new InquiryResource($inquiry->load('package'));
    }

    /** PATCH /api/admin/inquiries/{inquiry} */
    public function update(Request $request, Inquiry $inquiry)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(Inquiry::STATUSES)],
        ]);

        $inquiry->update($data);

        return new InquiryResource($inquiry->load('package'));
    }

    /** DELETE /api/admin/inquiries/{inquiry} */
    public function destroy(Inquiry $inquiry)
    {
        $inquiry->delete();

        return response()->noContent();
    }
}
