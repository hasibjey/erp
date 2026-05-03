<div class="switch justify-center {{ $class }}">
    <input type="checkbox"
        id="switch-{{ $id ?? $name }}"
        class="peer"
        @if($value) value="{{ $value }}" @endif
        @if($name) wire:model="{{ $name }}" @endif
        @if($checked) checked @endif
        @required($required)
        @disabled($disabled)
        @autofocus($autofocus)
        @readonly($readonly)
        {{ $attributes }}>
        
    @if ($label || $id || $name)
        <label for="switch-{{ $id ?? $name }}">{{ $label }}</label>
    @endif
</div>