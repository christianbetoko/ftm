<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Title;
#[Title('Missions - FTM')]
class ShowMissions extends Component
{
    public function render()
    {
        return view('livewire.show-missions');
    }
}
