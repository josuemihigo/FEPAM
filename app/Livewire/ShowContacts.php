<?php

namespace App\Livewire;

use App\Models\Contacts;
use Livewire\Component;

class ShowContacts extends Component
{
    public function render()
    {
        $contacts=Contacts::where('status', 1)->get();
        return view('livewire.show-contacts',
    [
        'contacts'=>$contacts,
      ]);
    }
}
