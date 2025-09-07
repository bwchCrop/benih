<?php

namespace App\Models;

use Awcodes\Curator\Models\Media;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Translatable\HasTranslations;

class Doctor extends Model
{
    use HasFactory, HasTranslations;

    public $translatable = ['specialist'];

    protected $guarded = [];

    public function featured_image(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'image', 'id');
    }
}
