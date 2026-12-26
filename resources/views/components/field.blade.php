@props(['name', 'label', 'type' => 'text', 'value' => '', 'bag' => 'default'])
<label for="{{ $name }}">{{ $label }}</label>
<input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}"
       value="{{ $type === 'password' ? '' : old($name, $value) }}" {{ $attributes->merge(['required' => true]) }}>
@error($name, $bag)
    <p class="error">{{ $message }}</p>
@enderror
