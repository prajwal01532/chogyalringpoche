<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\HasPublicImage;

class GuidanceCard extends Model
{
    use HasPublicImage;

    protected $guarded = [];

    /**
     * Resolve the public URL of the guidance card image.
     */
    public function getImageUrlAttribute(): ?string
    {
        return $this->resolveImageUrl($this->image_path);
    }
}

