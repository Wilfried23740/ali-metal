{{-- Suppression avec confirmation dans une fenêtre. Sans JavaScript, le bouton ne fait rien. --}}
@props(['action', 'title', 'label' => 'Supprimer', 'confirm' => 'Supprimer définitivement', 'small' => false])

<div x-data>
    @if ($small)
        <button type="button" @click="$refs.dialog.showModal()" {{ $attributes->class('min-h-11 px-2 text-sm font-semibold text-danger underline') }}>{{ $label }}</button>
    @else
        <x-ui.button variant="outline" size="sm" @click="$refs.dialog.showModal()" {{ $attributes->class('text-danger') }}>{{ $label }}</x-ui.button>
    @endif
    <dialog x-ref="dialog" @click.self="$el.close()" class="m-auto w-full max-w-md bg-white p-0 text-coal backdrop:bg-ink/60">
        <form method="post" action="{{ $action }}" class="p-6">
            @csrf @method('delete')
            <h2 class="text-xl font-extrabold">{{ $title }}</h2>
            <p class="mt-2 leading-relaxed text-steel-dark">{{ $slot->isEmpty() ? 'Cette action est définitive.' : $slot }}</p>
            <div class="mt-6 flex flex-wrap gap-3">
                <x-ui.button size="sm" variant="outline" @click="$refs.dialog.close()">Annuler</x-ui.button>
                <x-ui.button size="sm" variant="danger" type="submit">{{ $confirm }}</x-ui.button>
            </div>
        </form>
    </dialog>
</div>
