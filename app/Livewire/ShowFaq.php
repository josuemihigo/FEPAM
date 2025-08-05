<?php

namespace App\Livewire;

use App\Models\Faq;
use Livewire\Component;

class ShowFaq extends Component
{
    public function render()
    {
       // $faq=Faq::where('status', 1)->get();
        //$faq2=Faq::where('status', 1)->first();
        $faq=faq::orderBy('id', 'DESC')->get();
        $faq2=faq::orderBy('id', 'DESC')->first();
        return view('livewire.show-faq',[
            'faq'=>$faq,
            'faq2'=>$faq2,
        ]);
    }
}
