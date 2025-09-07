<?php

namespace App\Settings;

use Spatie\LaravelSettings\Settings;

class HomeSettings extends Settings
{
    public string $service_title_en;
    public string $service_subtitle_en;
    public string $service_title_id;
    public string $service_subtitle_id;
    public string $service_header_image;

    public string $why_title_en;
    public string $why_description_en;
    public string $why_title_id;
    public string $why_description_id;
    public string $why_image;

    public string $doctor_title_en;
    public string $doctor_title_id;
    public string $doctor_url;

    public string $promotion_title_en;
    public string $promotion_title_id;
    public string $promotion_url;

    public static function group(): string
    {
        return 'home';
    }
}
