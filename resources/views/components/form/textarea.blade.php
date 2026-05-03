<div class="{{ $formGroup? 'form-group' : '' }}">
    <label for="{{ $id ?? $name }}" class="form-label">{{ $label }}</label>
    <textarea
    id="{{ $id ?? $name }}"
    class="form-control {{ $class }}"
    placeholder="{{ $placeholder }}"
    wire:model="{{ $name }}"
    rows="{{ $rows }}"
    @required($required)
    @disabled($disabled)
    @autofocus($autofocus)
    @readonly($readonly)
    @min($min)
    @max($max)
    {{ $attributes }}"></textarea>

    @if ($error)
        @error($name)
            <p class="form-text-error">{{ $message }}</p>
        @enderror
    @endif
</div>
