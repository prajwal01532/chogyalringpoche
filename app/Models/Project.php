<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\HasPublicImage;

class Project extends Model
{
    use HasPublicImage;

    protected $guarded = [];

    /**
     * Get the attributes that should be cast.
     */
    protected function casts(): array
    {
        return [
            'description' => 'array',
            'details' => 'array',
        ];
    }

    /**
     * Resolve the public URL of the project image.
     */
    public function getImageUrlAttribute(): ?string
    {
        return $this->resolveImageUrl($this->image);
    }
}

