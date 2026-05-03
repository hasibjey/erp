<div class="action">
    {{ $top ?? '' }}

    @if ($show)
        <x-btn.form-btn icon="view" wire:click="show({{ $id }})" />
    @endif

    @if ($edit && $role)
        @can($role . ' edit')
            <x-btn.form-btn icon="edit" wire:click="edit({{ $id }})" />
        @endcan
    @endif

    @if ($delete && $role)
        @can($role . ' delete')
            <x-btn.form-btn icon="delete" wire:click="delete({{ $id }})" />
        @endcan
    @endif

    {{ $bottom ?? '' }}
</div>