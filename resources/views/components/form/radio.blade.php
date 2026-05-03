<div class="form-radio {{ $class }}">
    <input type="radio"
    id="radio-{{ $id ?? $name }}"
        @if($value) value="{{ $value }}" @endif
        @if($name) wire:model="{{ $name }}" @endif
        @required($required)
        @disabled($disabled)
        @autofocus($autofocus)
        @readonly($readonly)
        {{ $attributes }}>
    @if ($label)
        <label for="radio-{{ $id ?? $name }}">{{ $label }}</label>
    @endif
</div>
