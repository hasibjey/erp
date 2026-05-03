<div class="modal" id="{{ $modalId }}" wire:ignore.self>
    <div class="modal-content">
        <div class="modal-header">
            <p>{{ $modalTitle ?? '' }}</p>
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor"
                class="size-4 modal-close">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
            </svg>
        </div>
        <div class="modal-body">
            {{ $body ?? '' }}
        </div>
        <div class="modal-footer">
            {{ $footer ?? '' }}
        </div>
    </div>
</div>
