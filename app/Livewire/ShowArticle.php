<?php

namespace App\Livewire;
use App\Models\About;
use App\Models\Article;
use App\Models\Orphelin;
use App\Models\service;
use App\Models\Team;
use Carbon\Carbon;
use Livewire\Component;

class ShowArticle extends Component
{
    public $art;
    public $maintenance;
    public function mount($id){
        $this->art=Article::findOrfail($id);
     $this->maintenance=carbon::now()->format('d/m/Y H:i:s');

       // dd($this->orphelin);
    }
    public function render()
    {

         $team=Team::orderBy('titre', 'DESC')->count();
        $date=Carbon::now()->locale('fr')->isoFormat('dddd D MMMM YYYY');
       $abouts=About::orderBy('id', 'DESC')->where('status', 1)->first();
       $about=About::where('status', 1)->count();
        $serv=service::where('status', 1)->count();
        $services=service::orderBy('titre', 'DESC')->get();
        $orphelins=Orphelin::orderBy('nom', 'DESC')->count();
        $articles=Article::orderBy('create_at', 'DESC')->where('status',1)->Limit(4)->get();
        $articlescount=Article::orderBy('id', 'DESC')->where('status',1)->count();
        return view('livewire.show-article',[
            'service'=>$services,
            'orphelins'=>$orphelins,
            'team'=>$team,
            'serv'=>$serv,
            'abouts'=>$abouts,
            'about'=>$about,
            'date'=>$date,
            'articles'=>$articles,
            'articlescount'=>$articlescount,
        ]);
    }
}
