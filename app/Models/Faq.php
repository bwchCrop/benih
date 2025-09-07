<?php

namespace App\Models;

use Spatie\EloquentSortable\Sortable;
use Illuminate\Database\Eloquent\Model;
use Spatie\EloquentSortable\SortableTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Translatable\HasTranslations;

class Faq extends Model implements Sortable
{
    use SortableTrait, HasFactory, HasTranslations;

    public $translatable = ['title', 'content'];

    protected $guarded = [];
}
