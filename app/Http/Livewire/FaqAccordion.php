<?php

namespace App\Http\Livewire;

use App\Models\Faq;
use Livewire\Component;

class FaqAccordion extends Component
{

    public $faq_show = 3;
    public $faqs;

    public function load_more($amount = 3)
    {
        $this->faq_show += $amount;
    }

    function mount()
    {
        $this->faqs = Faq::all();
    }

    public function render()
    {
        return view(
            'livewire.faq-accordion',
        );
    }
}
