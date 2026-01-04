<div>
    @if ($message)
        <div class="alert alert-{{ $type === 'error' ? 'danger' : 'success' }} alert-dismissible fade show mb-3" role="alert">
            {{ $message }}
            <button 
                type="button" 
                class="btn-close" 
                wire:click="clear"
                data-bs-dismiss="alert"
            ></button>
        </div>
    @endif
</div>

