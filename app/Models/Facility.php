<?php

namespace App\Models;

use App\Support\Media;
use Database\Factories\FacilityFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

#[Fillable(['name', 'slug', 'category', 'icon', 'description', 'image'])]
class Facility extends Model
{
    /** @use HasFactory<FacilityFactory> */
    use HasFactory;

    public function getImageUrlAttribute(): ?string
    {
        return Media::url($this->image);
    }

    public function getShortDescriptionAttribute(): string
    {
        return Str::limit((string) $this->description, 70);
    }
}
