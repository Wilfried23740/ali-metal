@props(['action', 'method' => 'post', 'files' => false])

<form method="post" action="{{ $action }}" @if ($files) enctype="multipart/form-data" @endif x-data="{ sending: false }" @submit="sending = true" @pageshow.window="sending = false" {{ $attributes->class('space-y-6') }}>
    @csrf
    @if ($method !== 'post')@method($method)@endif
    @if ($errors->any())
        <x-ui.alert tone="danger" tabindex="-1" x-init="$nextTick(() => $el.focus())">Rien n'a été enregistré : corrigez les champs signalés.@if ($files) Sélectionnez à nouveau vos images.@endif</x-ui.alert>
    @endif
    {{ $slot }}
    <div class="sticky bottom-0 z-10 -mx-5 flex flex-wrap items-center gap-3 border-t border-line bg-paper px-5 py-4 md:mx-0 md:px-0">
        <x-ui.button type="submit" ::disabled="sending"><span x-text="sending ? 'Enregistrement…' : 'Enregistrer'">Enregistrer</span></x-ui.button>
        {{ $actions ?? '' }}
    </div>
</form>
