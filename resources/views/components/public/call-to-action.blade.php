@props(['whatsapp' => null, 'title' => "Vous avez un projet de fabrication ou d'installation ? Parlons-en."])

<section class="on-dark bg-brand text-white">
    <div class="shell flex flex-col gap-6 py-12 md:py-16 lg:flex-row lg:items-center lg:justify-between">
        <h2 class="max-w-2xl text-[1.625rem] font-extrabold leading-tight tracking-tight md:text-4xl">{{ $title }}</h2>
        <div class="flex shrink-0 flex-col gap-3 sm:flex-row">
            @if ($whatsapp)
                <x-ui.button :href="$whatsapp" variant="light" target="_blank" rel="noopener">Écrire sur WhatsApp</x-ui.button>
            @endif
            <x-ui.button :href="route('quote').'#devis'" :variant="$whatsapp ? 'outline' : 'light'">Demander un devis</x-ui.button>
        </div>
    </div>
</section>