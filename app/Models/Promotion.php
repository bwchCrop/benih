<?php

namespace App\Models;

use Awcodes\Curator\Models\Media;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Translatable\HasTranslations;

class Promotion extends Model
{
    use HasFactory, HasTranslations;

    public $translatable = ['title', 'description'];

    protected $guarded = [];

    public function featured_image(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'image', 'id');
    }
}
