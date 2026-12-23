<?php

namespace App\Models;

use Database\Factories\FacilityFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'slug', 'category', 'icon', 'description', 'image'])]
class Facility extends Model
{
    /** @use HasFactory<FacilityFactory> */
    use HasFactory;
}
