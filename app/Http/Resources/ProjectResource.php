<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\Project */
class ProjectResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'category' => $this->category,
            'industry' => $this->industry,
            'description' => $this->description,
            'tech_stack' => $this->tech_stack ?? [],
            // Paths are stored relative (images/projects/...) and turned into full URLs here,
            // so the database stays the same when the site is deployed.
            'desktop_image' => $this->imageUrl($this->desktop_image),
            'mobile_image' => $this->imageUrl($this->mobile_image),
            'thumbnail' => $this->imageUrl($this->desktop_image ? str_replace('-d.webp', '-thumb.webp', $this->desktop_image) : null),
            // Square Facebook post graphic for this sample (used as the Work card cover).
            'post_image' => $this->imageUrl($this->desktop_image ? str_replace('-d.webp', '-post.webp', $this->desktop_image) : null),
            'live_url' => $this->live_url,
            'is_sample' => $this->is_sample,
        ];
    }

    private function imageUrl(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        if (str_starts_with($path, 'http')) {
            return $path;
        }

        $full = public_path($path);

        return file_exists($full) ? asset($path) : null;
    }
}
