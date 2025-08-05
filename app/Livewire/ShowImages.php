<?php

namespace App\Livewire;

use App\Models\About;
use App\Models\Article;
use App\Models\Orphelin;
use App\Models\service;
use App\Models\Team;
use Carbon\Carbon;
use Livewire\Component;

class ShowImages extends Component
{
    public function render()
    {

         $team=Team::orderBy('titre', 'DESC')->count();
        $date=Carbon::now()->locale('fr')->isoFormat('dddd D MMMM YYYY');
       $abouts=About::orderBy('id', 'DESC')->where('status', 1)->first();
       $about=About::where('status', 1)->count();
        $services=service::orderBy('titre', 'DESC')->get();
        $orphelins=Orphelin::orderBy('nom', 'DESC')->Limit(2)->get();
        $articles=Article::orderBy('id', 'DESC')->where('status',1)->get();
        $articlescount=Article::orderBy('id', 'DESC')->where('status',1)->count();
        return view('livewire.show-images',[
            'service'=>$services,
            'team'=>$team,
            'orphelins'=>$orphelins,
            'abouts'=>$abouts,
            'about'=>$about,
            'date'=>$date,
            'articles'=>$articles,
            'articlescount'=>$articlescount,
        ]);
    }
}
