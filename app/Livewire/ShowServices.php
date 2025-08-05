<?php

namespace App\Livewire;

use App\Models\service;
use Carbon\Carbon;
use Livewire\Component;

class ShowServices extends Component
{
     public $maintenance;
    public function mount(){
        $this->maintenance=Carbon::now()->format('d/m/Y H:i:s');
    }
    public function render()
    {
                $service=service::orderBy('titre', 'DESC')->get();

        return view('livewire.show-services',[
            'service'=>$service,
        ]);
    }
}
