<div>

   <form wire:submit.prevent="submit">
    <input type="text" wire:model="name" placeholder="Nom">
    <input type="email" wire:model="email" placeholder="Email">
    <textarea wire:model="message" placeholder="Message"></textarea>
    <button type="submit">Envoyer</button>
</form>

@if (session()->has('success'))
    <div>{{ session('success') }}</div>
@endif
 {{-- The Master doesn't talk, he acts. --}}
</div>
