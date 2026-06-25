<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\ContactInformation;
use App\Models\Information;
class Footer extends Component
{
    public function render()
    {
      $contact = ContactInformation::find(1) ?? new ContactInformation();
$fondation = Information::find(1) ?? new Information();
        return view('livewire.footer',['contact'=>$contact,'fondation'=>$fondation]);
    }
}
