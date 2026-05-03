<div class="{{ $formGroup ? 'form-group' : '' }}">
    <label for="{{ $id ?? $name }}" class="form-label">{{ $label }}</label>

    <select id="{{ $id ?? $name }}"
        class="form-select {{ $class }}"
        placeholder="{{ $placeholder }}"
        wire:model.live="{{ $name }}"
        @if ($list) list="{{ $list }}"
        @endif @required($required)
        @disabled($disabled)
        @autofocus($autofocus)
        @readonly($readonly)
        {{ $attributes }}>
        {{ $slot }}
    </select>

    @if ($error)
        @error($name)
            <p class="form-text-error">{{ $message }}</p>
        @enderror
    @endif
</div>
