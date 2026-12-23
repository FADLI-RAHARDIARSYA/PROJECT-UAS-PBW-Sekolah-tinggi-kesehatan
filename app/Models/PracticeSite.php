<?php

namespace App\Models;

use Database\Factories\PracticeSiteFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'study_program_id',
    'name',
    'slug',
    'type',
    'address',
    'city',
    'contact',
    'capacity',
    'description',
    'image',
    'is_active',
])]
class PracticeSite extends Model
{
    /** @use HasFactory<PracticeSiteFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'capacity' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function studyProgram(): BelongsTo
    {
        return $this->belongsTo(StudyProgram::class);
    }
}
