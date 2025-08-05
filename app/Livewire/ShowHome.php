<?php

namespace App\Livewire;

use App\Filament\Resources\OrphelinResource;
use App\Models\About;
use App\Models\Orphelin;
use App\Models\service;
use App\Models\Team;
use Doctrine\DBAL\Query\Limit;
use Livewire\Component;
use Carbon\Carbon;
class ShowHome extends Component
{
    public $maintenance;
    public function mount(){
    }
    public function render()
    {
       $team=Team::orderBy('titre', 'DESC')->get();
        $date=carbon::now()->locale('fr')->isoFormat('dddd D MMMM YYYY');
       $abouts=About::orderBy('id', 'DESC')->where('status', 1)->first();
       $about=About::where('status', 1)->get();
        $services=service::orderBy('titre', 'DESC')->get();
        $orphelins=orphelin::orderBy('nom', 'DESC')->Limit(2)->get();
        return view('livewire.show-home',[
            'service'=>$services,
            'team'=>$team,
            'orphelins'=>$orphelins,
            'abouts'=>$abouts,
            'about'=>$about,
            'date'=>$date,

        ]);
    }
}
