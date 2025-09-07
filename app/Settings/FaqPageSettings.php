<?php

namespace App\Settings;

use Spatie\LaravelSettings\Settings;

class FaqPageSettings extends Settings
{
    public string $title;
    public string $description_en;
    public string $description_id;

    public static function group(): string
    {
        return 'faqPage';
    }
}
