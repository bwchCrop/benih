<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        $this->migrator->add('faqPage.title', 'FAQ');
        $this->migrator->add('faqPage.description', 'All you need to know about IVF Treatment');
    }
};
