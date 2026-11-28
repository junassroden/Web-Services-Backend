<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdatePackageRequest;
use App\Http\Resources\PackageResource;
use App\Models\Package;

class PackageController extends Controller
{
    /** GET /api/admin/packages: all packages, including hidden ones. */
    public function index()
    {
        return PackageResource::collection(Package::orderBy('category')->ordered()->get());
    }

    /** PATCH /api/admin/packages/{package}: edit name, price, features, visibility. */
    public function update(UpdatePackageRequest $request, Package $package)
    {
        $data = $request->validated();

        if (array_key_exists('features', $data)) {
            $data['features'] = array_values(array_filter(array_map('trim', $data['features'] ?? [])));
        }

        $package->update($data);

        return new PackageResource($package);
    }
}
