<?php

namespace App\Livewire;

use App\Models\Orphelin;
use App\Models\service;
use App\Models\Team;
use Carbon\Carbon;
use Livewire\Component;

class ShowOprhelinsliste extends Component
{
     public $maintenance;
    public function mount(){
        $this->maintenance=Carbon::now()->format('d/m/Y H:i:s');
    }
    public function render()
    {
         $team=Team::orderBy('titre', 'DESC')->get();
        $service=service::orderBy('titre', 'DESC')->get();
        $orphel=Orphelin::orderBy('nom', 'DESC')->where('status',1)->get();
        return view('livewire.show-oprhelinsliste',[
            'service'=>$service,
            'team'=>$team,
            'orphel'=>$orphel,
        ]);
    }
}
