@props(['whatsapp' => null, 'title' => "Vous avez un projet de fabrication ou d'installation ? Parlons-en."])

<section class="bg-glass">
    <div class="shell flex flex-col gap-6 py-12 md:py-16 lg:flex-row lg:items-center lg:justify-between">
        <h2 class="max-w-2xl text-2xl font-extrabold leading-snug tracking-tight md:text-3xl">{{ $title }}</h2>
        <div class="flex shrink-0 flex-col gap-3 sm:flex-row">
            @if ($whatsapp)
                <x-ui.button :href="$whatsapp" variant="dark" target="_blank" rel="noopener">Écrire sur WhatsApp</x-ui.button>
            @endif
            <x-ui.button :href="route('contact').'#devis'" :variant="$whatsapp ? 'outline' : 'dark'">Demander un devis</x-ui.button>
        </div>
    </div>
</section>