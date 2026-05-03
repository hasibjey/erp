<div class="form-checkbox {{ $class }}">
    <input type="checkbox"
        id="permission_{{ $id }}"
        @if($value) value="{{ $value }}" @endif
        @if($name) wire:model="{{ $name }}" @endif
        @required($required)
        @disabled($disabled)
        @autofocus($autofocus)
        @readonly($readonly)
        {{ $attributes }}
        class="permission">

    <label for="permission_{{ $id }}">
        {{ $label }}
    </label>
</div>
