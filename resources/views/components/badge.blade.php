{{-- Coloured label for a Priority or Status enum value. --}}
@props(['value'])
<span class="badge badge-{{ $value->value }}">{{ $value->label() }}</span>
