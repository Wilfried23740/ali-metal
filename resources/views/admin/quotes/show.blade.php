@use(App\Support\Money)
@use(App\Enums\ProductUnit)

<x-layouts.admin :title="$quote->full_name" :back="[route('admin.quotes.index'), 'Demandes']">
    <x-slot:actions><x-admin.delete :action="route('admin.quotes.destroy', $quote)" title="Supprimer cette demande ?">Les coordonnées et la pièce jointe seront effacées. Pour garder une trace, choisissez plutôt le statut « Archivée ».</x-admin.delete></x-slot:actions>
    <div class="grid grid-cols-1 items-start gap-6 xl:grid-cols-[1.6fr_1fr]">
        <div class="space-y-6">
            <x-admin.panel :title="$quote->subject()" :hint="'Référence '.$quote->reference.', reçue le '.$quote->created_at->translatedFormat('j F Y à H\hi')">
                @if ($quote->items)
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead class="text-sm text-steel-dark"><tr class="border-b border-line"><th scope="col" class="py-2 pr-4">Article</th><th scope="col" class="py-2 pr-4 text-right">Quantité</th><th scope="col" class="py-2 pr-4 text-right">Prix affiché</th><th scope="col" class="py-2 text-right">Total</th></tr></thead>
                            <tbody class="divide-y divide-line">
                                @foreach ($quote->items as $item)
                                    <tr><td class="py-3 pr-4 font-bold">{{ $item['name'] }}@if ($item['reference'])<span class="block text-sm font-normal text-steel-dark">{{ $item['reference'] }}</span>@endif</td>
                                        <td class="whitespace-nowrap py-3 pr-4 text-right tabular-nums">{{ Money::quantity($item['quantity']) }} {{ ProductUnit::tryFrom($item['unit'])?->label() }}</td>
                                        <td class="whitespace-nowrap py-3 pr-4 text-right tabular-nums">{{ $item['price'] === null ? 'Sur demande' : ($item['price_type'] === 'from' ? 'dès ' : '').Money::format($item['price']) }}</td>
                                        <td class="whitespace-nowrap py-3 text-right font-bold tabular-nums">{{ $item['price'] === null ? 'À confirmer' : Money::format((int) round($item['price'] * $item['quantity'])) }}</td></tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <p class="text-right text-lg">Total indicatif : <strong>{{ Money::format((int) collect($quote->items)->sum(fn ($item) => round(($item['price'] ?? 0) * $item['quantity']))) }}</strong></p>
                @endif
                @if ($quote->description)<div class="whitespace-pre-line break-words leading-relaxed">{{ $quote->description }}</div>@endif
                @if ($quote->attachment_path)
                    <div class="flex flex-wrap items-center justify-between gap-3 border border-line p-4">
                        <p class="min-w-0"><span class="block break-all font-bold">{{ $quote->attachment_name }}</span><span class="text-sm text-steel-dark">{{ number_format(max(1, $quote->attachment_size / 1024), 0, ',', ' ') }} Ko</span></p>
                        <x-ui.button size="sm" variant="outline" :href="route('admin.quotes.attachment', $quote)">Télécharger</x-ui.button>
                    </div>
                @endif
            </x-admin.panel>
        </div>
        <div class="space-y-6">
            <x-admin.panel title="Suivi">
                <form method="post" action="{{ route('admin.quotes.update', $quote) }}" class="space-y-4">
                    @csrf @method('put')
                    <x-ui.field name="status" label="Statut" :options="collect(\App\Enums\QuoteStatus::cases())->mapWithKeys(fn ($case) => [$case->value => $case->label()])" :value="$quote->status->value"/>
                    <x-ui.button type="submit" size="sm">Enregistrer le statut</x-ui.button>
                </form>
            </x-admin.panel>
            <x-admin.panel title="Coordonnées">
                <dl class="space-y-3 [&_dt]:text-sm [&_dt]:text-steel-dark [&_dd]:font-bold">
                    <div><dt>Téléphone</dt><dd><a href="tel:{{ preg_replace('/[^+\d]/', '', $quote->phone) }}" class="inline-flex min-h-11 items-center underline">{{ $quote->phone }}</a></dd></div>
                    @if ($quote->email)<div><dt>Email</dt><dd><a href="mailto:{{ $quote->email }}" class="inline-flex min-h-11 items-center break-all underline">{{ $quote->email }}</a></dd></div>@endif
                    <div><dt>Ville</dt><dd>{{ $quote->city }}</dd></div>
                </dl>
                @if ($whatsapp)<x-ui.button size="sm" variant="dark" :href="$whatsapp" target="_blank" rel="noopener">Répondre sur WhatsApp</x-ui.button>@endif
            </x-admin.panel>
        </div>
    </div>
</x-layouts.admin>
