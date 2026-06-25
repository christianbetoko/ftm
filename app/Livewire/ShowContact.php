<?php

namespace App\Livewire;
use App\Models\ContactInformation;
use App\Models\Message;
use Livewire\Component;
use Livewire\Attributes\Title;
use Jantinnerezo\LivewireAlert\Facades\LivewireAlert;
#[Title('Contact - FTM')]

class ShowContact extends Component
{

    public $newMessage=[];
    protected $rules=[
        'newMessage.name' => 'required',
            'newMessage.email' => 'required|email',
            'newMessage.subject' => 'required',
            'newMessage.message' => 'required',

    ];
    public function render()
    {
       $contact = ContactInformation::find(1) ?? new ContactInformation();

        return view('livewire.show-contact',['contact'=>$contact]);
    }

    public function sendMessage()
    {

        $validationAttributes=$this->validate();
        Message::create($validationAttributes["newMessage"]);
        $this->newMessage=[];
        // Logic to send the message
        // For example, you can use a mail service to send the message

        // Reset the form after sending the message
        LivewireAlert::title('Message envoyé avec succès!')
        ->success()
        ->show();
    }
}
