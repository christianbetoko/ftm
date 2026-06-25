<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Title;
use App\Models\Action;
use Livewire\WithPagination;
#[Title('Actions - FTM')]
class ShowActions extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap';

    public function render()
    {
        $paginate=4;

        $actions=Action::orderBy('created_at','DESC')
        ->where('status',1)
        ->paginate($paginate);

        return view('livewire.show-actions',['actions'=>$actions]);
    }
}
