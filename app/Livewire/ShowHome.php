<?php

namespace App\Livewire;

use App\Models\ContactInformation;
use App\Models\Information;
use App\Models\Slide;
use Carbon\Carbon;
use App\Models\Temoignage;
use App\Models\Actualite;
use Livewire\Component;
use Livewire\Attributes\Title;
#[Title('Accueil - FTM')]
class ShowHome extends Component
{
    public function render()
    {
        Carbon::setLocale('fr');
        $actualitesRecentes=Actualite::orderBy('created_at','DESC')
        ->where('status',1)
        ->take(3)
        ->get();

        $temoignages=Temoignage::orderBy('created_at','ASC')
        ->where('status',1)
        ->get();
        $slides=Slide::orderBy('created_at','ASC')
        ->where('status',1)
        ->get();
      
       $contact = ContactInformation::find(1) ?? new ContactInformation();
$fondation = Information::find(1) ?? new Information();
       return view('livewire.show-home',['slides'=>$slides,'contact'=>$contact,'fondation'=>$fondation,'temoignages'=>$temoignages,'actualites'=>$actualitesRecentes]); 
   
   
        }
}
