<div class="{{ $formGroup ? 'form-group' : '' }}">
    <label for="{{ $id ?? $name }}" class="form-label">{{ $label }}</label>

    <input type="{{ $type }}"
        id="{{ $id ?? $name }}"
        class="form-control {{ $class }}"
        placeholder="{{ $placeholder }}"
        @if($value) value="{{ $value }}" @endif
        @if($name) wire:model="{{ $name }}" @endif
        @if ($list) list="{{ $list }}"@endif
        @required($required)
        @disabled($disabled)
        @autofocus($autofocus)
        @readonly($readonly)
        @min($min)
        @max($max)
        {{ $attributes }}>

    @if ($list)
        <datalist id="{{ $list }}">
            {{ $slot }}
        </datalist>
    @endif

    @if ($error)
        @error($name)
            <p class="form-text-error">{{ $message }}</p>
        @enderror
    @endif
</div>
