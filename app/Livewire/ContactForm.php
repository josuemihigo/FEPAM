<?php

namespace App\Http\Livewire;

use App\Models\Contact;
use Livewire\Component;
use Illuminate\Support\Facades\Mail; // si tu veux envoyer un email

class ContactForm extends Component
{
    public $name;
    public $email;
    public $message;

    protected $rules = [
        'name' => 'required|min:20',
        'email' => 'required|email',
        'message' => 'required|min:5',
    ];
    public function submitform()
    {
        dd(1);
        $this->validate([
            'name' => 'required|min:20',
            'email' => 'required|email',
            'message' => 'required|min:10',
        ]);

        // ✅ Enregistrer dans la base de données
        Contact::create([
            'name' => $this->name,
            'email' => $this->email,
            'message' => $this->message,
        ]);

        // ✉️ (Facultatif) Envoi d’un email
        // Mail::to('ton-email@example.com')->send(new ContactMessageMail($this->name, $this->email, $this->message));

        // ✅ Message de succès
        session()->flash('success', 'Message envoyé avec succès !');
        $this->reset();
    }

    public function render()
    {
        return view('livewire.contact-form');
    }
}
