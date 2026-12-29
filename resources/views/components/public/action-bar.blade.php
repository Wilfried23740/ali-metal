{{-- Contact toujours accessible au pouce, sur mobile et tablette. WhatsApp apparaît dès qu'un numéro est configuré. --}}
@props(['whatsapp' => null])

<nav aria-label="Contact rapide" class="action-bar fixed inset-x-0 bottom-0 z-30 flex gap-2 border-t border-line bg-white px-4 pt-2 lg:hidden" data-action-bar>
    @if ($whatsapp)
        <x-ui.button :href="$whatsapp" variant="dark" target="_blank" rel="noopener" class="flex-1 !px-3">WhatsApp</x-ui.button>
    @endif
    <x-ui.button :href="route('quote').'#devis'" class="flex-1 !px-3">Demander un devis</x-ui.button>
</nav>
