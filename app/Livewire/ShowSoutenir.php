<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Title;
use Jantinnerezo\LivewireAlert\Facades\LivewireAlert;
#[Title('Soutenir - FTM')]
class ShowSoutenir extends Component
{
    public $newMessage=[];
    protected $rules=[
        'newMessage.name' => 'required',
        'newMessage.prename' => 'required',
            'newMessage.email' => 'required|email',
            'newMessage.phone' => 'required|numeric|max:9',
            'newMessage.reseau' => 'required',
            'newMessage.devise' => 'required',

    ];
    public function render()
    {
        return view('livewire.show-soutenir');
    }
    public function sendMessage()
    {

       
      
        LivewireAlert::title('Merci pour votre soutien! Confirmez sur votre téléphone!')
        ->success()
        ->show();
    }
}
