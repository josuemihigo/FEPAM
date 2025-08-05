<?php

namespace App\Livewire;

use Livewire\Component;

class Formulaire extends Component
{
    public $isOpen = false;

    public function showModal()
    {
        $this->isOpen = true;
        $this->dispatchBrowserEvent('open-modal');

    }

    public function closeModal()
    {
        $this->isOpen = false;
    }

    public function render()
    {
        return view('livewire.formulaire');
    }


}
