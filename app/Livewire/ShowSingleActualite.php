<?php

namespace App\Livewire;
use Carbon\Carbon;
use App\Models\Actualite;
use App\Models\Category;
use Livewire\Component;
use Livewire\Attributes\Title;
#[Title('Actualité - FTM')]
class ShowSingleActualite extends Component
{
    public $Slug=null;
    public function mount ($slug){
        $this->Slug=$slug;

    }
    public function render()
    {
        Carbon::setLocale('fr');
        $actualitesRecentes=Actualite::orderBy('created_at','DESC')
        ->where('status',1)
        ->take(5)
        ->get();
        $categories=Category::orderBy('created_at','DESC')
        ->where('status',1)

        ->get();

        $actualite=Actualite::where('slug',$this->Slug)
        ->where('status',1)
        ->firstOrFail();
        return view('livewire.show-single-actualite',['actualite'=>$actualite,'actualites'=>$actualitesRecentes,'categories'=>$categories]);
    }
}
