<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\FaqResource;
use App\Models\Faq;

class FaqController extends Controller
{
    /** GET /api/faqs */
    public function index()
    {
        return FaqResource::collection(Faq::active()->ordered()->get());
    }
}
