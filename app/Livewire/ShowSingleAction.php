<?php

namespace App\Livewire;

use App\Models\Action;
use Livewire\Component;
use Livewire\Attributes\Title;
#[Title('Action - FTM')]
class ShowSingleAction extends Component
{
    public $Slug=null;
    public function mount ($slug){
        $this->Slug=$slug;

    }
    public function render()
    {
        $action=Action::select('actions.*')
        ->where('slug',$this->Slug)
        ->where('status',1)
        ->firstOrFail();


        return view('livewire.show-single-action',['action'=>$action]);
    }
}
