<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Title;
use App\Models\Information;
use Carbon\Carbon;
#[Title('A propos - FTM')]
class ShowApropos extends Component
{
    public function render()
    {
         Carbon::setLocale('fr');
            $fondation=Information::select('information.*')
        ->findOrFail(1);
        return view('livewire.show-apropos',['fondation'=>$fondation]);
    }
}
