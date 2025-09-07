<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        /* *********************** Header *********************** */
        // $this->migrator->add('home.header_text', 'Hope is real, make your dream with your loved one come true');
        // $this->migrator->add('home.header_url', '#services');


        /* ********************** Services ********************** */
        $this->migrator->add('home.service_title_en', 'Our Services');
        $this->migrator->add('home.service_subtitle_en', 'We provide various services to help you realize your dream of having a baby.');
        $this->migrator->add('home.service_title_id', 'Layanan Kami');
        $this->migrator->add('home.service_subtitle_id', 'Kami menyediakan berbagai layanan untuk membantu Anda mewujudkan impian memiliki buah hati.');
        $this->migrator->add('home.service_header_image', '');

        /* ************************* Why ************************ */
        $this->migrator->add('home.why_title_en', 'Why Brawijaya IVF Center');
        $this->migrator->add('home.why_description_en', 'Brawijaya IVF Center brings new hope for a baby. This service is supported by obstetrics and gynecology (obstetrics and gynecology) specialists, fertility consultants and reproductive endocrinologists who are experienced in their fields. The clinic handles in vitro fertilization (IVF), artificial insemination, sperm disorders, and all causes of fertility problems.');
        $this->migrator->add('home.why_title_id', 'Mengapa Brawijaya IVF Center');
        $this->migrator->add('home.why_description_id', 'Brawijaya IVF Center membawa harapan baru bagi buah hati. Pelayanan ini didukung oleh dokter spesialis kebidanan dan kandungan (obstetri dan ginekologi), konsultan kesuburan, dan dokter spesialis endokrinologi reproduksi yang berpengalaman di bidangnya. Klinik ini menangani fertilisasi in vitro (IVF), inseminasi buatan, kelainan sperma, dan segala penyebab masalah kesuburan.');
        $this->migrator->add('home.why_image', '');

        /* *********************** Doctor *********************** */
        $this->migrator->add('home.doctor_title_en', 'Meet Our Specialist');
        $this->migrator->add('home.doctor_title_id', 'Temui Spesialis Kami');
        $this->migrator->add('home.doctor_url', '#');

        /* ********************** Promotion ********************* */
        $this->migrator->add('home.promotion_title_en', 'Promotions');
        $this->migrator->add('home.promotion_title_id', 'Promosi');
        $this->migrator->add('home.promotion_url', '#');

        // /* ************************* Faq ************************ */
        // $this->migrator->add('home.faq_url', '#footer');

    }
};
