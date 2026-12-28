{{-- Envoie toujours 0 ou 1, pour qu'une case décochée soit enregistrée. --}}
@props(['name', 'label', 'checked' => false, 'hint' => null])

<div>
    <input type="hidden" name="{{ $name }}" value="0">
    <label class="flex min-h-11 items-center gap-3 font-semibold">
        <input type="checkbox" name="{{ $name }}" value="1" @checked(old($name, $checked ? '1' : '0') === '1') {{ $attributes->class('size-5 shrink-0 accent-coal') }}>
        <span>{{ $label }}@if ($hint)<span class="block text-sm font-normal text-steel-dark">{{ $hint }}</span>@endif</span>
    </label>
</div>
