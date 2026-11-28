<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PackageResource;
use App\Models\Package;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PackageController extends Controller
{
    /** GET /api/packages?category=website|store|system|addon */
    public function index(Request $request)
    {
        $request->validate([
            'category' => ['nullable', Rule::in(Package::CATEGORIES)],
        ]);

        $packages = Package::active()
            ->when($request->query('category'), fn ($q, $category) => $q->where('category', $category))
            ->ordered()
            ->get();

        return PackageResource::collection($packages);
    }
}
