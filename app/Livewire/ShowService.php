<?php

namespace App\Livewire;

use AnourValar\EloquentSerialize\Service;
use App\Models\About;
use App\Models\service as ModelsService;
use Carbon\Carbon;
use Livewire\Component;

class ShowService extends Component
{
     public $maintenance;
    public $service;
    public function mount($id){
        $this->service=ModelsService::findOrfail($id);
        //dd($this->service);       
         $this->maintenance=Carbon::now()->format('d/m/Y H:i:s');

    }
   
    public function render()
    {
        $about=About::where('status', 1);
        $abouts=About::orderBy('id', 'DESC')->where('status', 1)->first();;
        return view('livewire.show-service',[
           'about'=>  $about,
           'abouts'=>  $abouts,
        ]);
    }
}
