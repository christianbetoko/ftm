<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Actualite;
use Carbon\Carbon;
use Livewire\WithPagination;
use Livewire\Attributes\Title;
#[Title('Actualités - FTM')]
class ShowActualites extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap';
    public function render()
    {
        $paginate=3;
        Carbon::setLocale('fr');
        $actualites=Actualite::orderBy('created_at','DESC')
        ->where('status',1)
        ->paginate($paginate);
        return view('livewire.show-actualites',['actualites'=>$actualites]);
    }
}
