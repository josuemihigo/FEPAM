<div>
    <!-- Button to open modal -->
    <button class="btn btn-primary" wire:click="showModal">Open Modal</button>

    <!-- Modal -->
    <div class="modal fade @if($isOpen) show d-block @endif" tabindex="-1" role="dialog" style="@if($isOpen) display: block; @endif" aria-modal="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Livewire Modal</h5>
                    <button type="button" class="btn-close" wire:click="closeModal"></button>
                </div>
                <div class="modal-body">
                    Hello from inside the modal!
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" wire:click="closeModal">Close</button>
                    <button class="btn btn-primary">Save</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal backdrop (manual if using show class) -->
    @if($isOpen)
        <div class="modal-backdrop fade show"></div>
    @endif
</div>
@push('scripts')
<script>
    window.addEventListener('open-modal', () => {
        let myModal = new bootstrap.Modal(document.getElementById('myModal'));
        myModal.show();
    });
</script>
@endpush
