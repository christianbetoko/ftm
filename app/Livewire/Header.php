<?php

namespace App\Livewire;
use App\Models\Information;
use Livewire\Component;

class Header extends Component
{
    public function render()
    {
      
$fondation = Information::find(1) ?? new Information();
        return view('livewire.header',['fondation'=>$fondation]);
    }
}
