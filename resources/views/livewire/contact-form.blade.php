<div>
<div class="container mt-4">
    @if (session()->has('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <h2>Nouveau message reçu :</h2>
            <p><strong>Nom :</strong> {{ $name }}</p>
            <p><strong>Email :</strong> {{ $email }}</p>
            <p><strong>Message :</strong><br>{{ $messageContent }}</p>
            <a href="{{ route('\') }}" class="btn-close" data-bs-dismiss="alert" aria-label="Close"> Acceui; </a>
        </div>
    @endif

    <form wire:submit.prevent="submitform"  action="/contacts" class="card p-4 shadow-sm">
        <div class="mb-3">
            <label for="name" class="form-label">Nom</label>
            <input type="text" wire:model.defer="name" id="name" class="form-control @error('name') is-invalid @enderror">
            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" wire:model.defer="email" id="email" class="form-control @error('email') is-invalid @enderror">
            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="message" class="form-label">Message</label>
            <textarea wire:model.defer="message" id="message" rows="5" class="form-control @error('message') is-invalid @enderror"></textarea>
            @error('message') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <button type="submit" class="btn btn-primary">Envoyer</button>
    </form>
</div>
</div>
