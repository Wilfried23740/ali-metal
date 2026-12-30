@use(App\Support\Money)
@use(App\Enums\ProductUnit)
<x-email :title="$quote->items ? 'Nouvelle liste de matériaux' : 'Nouvelle demande de devis'" :url="route('admin.quotes.show', $quote)" action="Voir la demande">
    <p style="margin:0 0 16px">
        <strong>{{ $quote->full_name }}</strong><br>
        Téléphone : <a href="tel:{{ preg_replace('/[^+\d]/', '', $quote->phone) }}" style="color:#6E4C3A">{{ $quote->phone }}</a><br>
        @if ($quote->email)Email : {{ $quote->email }}<br>@endif
        Ville : {{ $quote->city }}
    </p>
    @if ($quote->items)
        <ul style="margin:0 0 12px;padding-left:20px">
            @foreach ($quote->items as $item)
                <li>{{ $item['name'] }} : {{ Money::quantity($item['quantity']) }} {{ ProductUnit::tryFrom($item['unit'])?->label() }}, {{ $item['price'] === null ? 'prix à confirmer' : Money::format((int) round($item['price'] * $item['quantity'])) }}</li>
            @endforeach
        </ul>
        <p style="margin:0 0 16px">Total indicatif : <strong>{{ Money::format((int) collect($quote->items)->sum(fn ($item) => round(($item['price'] ?? 0) * $item['quantity']))) }}</strong></p>
    @else
        <p style="margin:0 0 16px">Prestation : {{ $quote->subject() }}</p>
    @endif
    @if ($quote->description)<p style="margin:0 0 16px;white-space:pre-line">{{ $quote->description }}</p>@endif
    @if ($quote->attachment_path)<p style="margin:0 0 16px">Le client a joint un fichier. Il se télécharge dans l'administration.</p>@endif
    <p style="margin:0;color:#5b534e">Référence {{ $quote->reference }}</p>
</x-email>
