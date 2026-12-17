<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\HasPublicImage;

class Initiative extends Model
{
    use HasPublicImage;

    protected $guarded = [];

    /**
     * Resolve the public URL of the initiative image.
     */
    public function getImageUrlAttribute(): ?string
    {
        return $this->resolveImageUrl($this->image_path);
    }
}

