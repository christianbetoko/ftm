<?php

namespace App\Livewire;

use App\Models\Member;
use Livewire\Component;
use Livewire\Attributes\Title;
#[Title('Membres - FTM')]
class ShowMembres extends Component
{
    public function render()
    {
        $membres=Member::orderBy('created_at','ASC')
        ->where('status',1)
        ->get();
        return view('livewire.show-membres',['membres'=>$membres]);
    }
}
