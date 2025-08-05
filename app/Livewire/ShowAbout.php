<?php

namespace App\Livewire;

use App\Models\About;
use Carbon\Carbon;
use Livewire\Component;

class ShowAbout extends Component
{

    public function render()
    {
            $about=About::orderBy('id', 'DESC')->first();
        return view('livewire.show-about',[
            'about'=>$about,
        ]);
    }
}
