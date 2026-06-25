<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Title;
#[Title('Projets - FTM')]
class ShowProjets extends Component
{
    public function render()
    {
        return view('livewire.show-projets');
    }
}
