<?php

namespace App\Livewire;

use App\Models\Article;
use App\Models\Orphelin;
use App\Models\service;
use App\Models\Team;
use Livewire\Component;
use Carbon\Carbon;

class ShowOprhelin extends Component
{
    public $orp;
    public $maintenance;
    public function mount($id){
        $this->orp=Orphelin::findOrfail($id);
     $this->maintenance=carbon::now()->format('d/m/Y H:i:s');

       // dd($this->orphelin);
    }
    public function render()
    {
        $team=Team::orderBy('titre', 'DESC')->get();
        $service=service::orderBy('titre', 'DESC')-> get();
        $serv=service::where('status', 1)->count();
        $articleslistes=Article::where('status', 1)->count();
        $orphels=Orphelin::where('status', 1)->count();
        $orphelins=orphelin::orderBy('nom', 'DESC')->Limit(2)->get();
                return view('livewire.show-oprhelin',[
             'service'=>$service,
            'team'=>$team,
            'orphelins'=>$orphelins,
            'serv'=>$serv,
            'articleslistes'=>$articleslistes,
            'orphels'=>$orphels,

        ]);
    }
}
