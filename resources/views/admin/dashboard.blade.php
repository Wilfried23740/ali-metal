<x-layouts.admin title="Tableau de bord">
    @if ($missing)
        <div class="mb-4 bg-glass p-4 text-glass-dark">Informations absentes du site : <strong>{{ implode(', ', $missing) }}</strong>. <a href="{{ route('admin.settings.edit') }}" class="font-bold underline">Les compléter</a></div>
    @endif
    @if ($hasDemo)
        <div class="mb-4 bg-glass p-4 text-glass-dark">Le site contient encore des contenus d'exemple. <a href="{{ route('admin.settings.edit') }}#exemples" class="font-bold underline">Les gérer</a></div>
    @endif

    <ul class="grid grid-cols-2 gap-3 lg:grid-cols-5">
        @foreach ($stats as $label => [$value, $url])
            <li><a href="{{ $url }}" @class(['flex h-full flex-col justify-between gap-2 border p-4 hover:border-coal', 'border-copper bg-white' => $loop->first && $value, 'border-line bg-white' => ! ($loop->first && $value)])>
                <span class="font-semibold text-steel-dark">{{ $label }}</span><span class="text-3xl font-extrabold tabular-nums">{{ $value }}</span>
            </a></li>
        @endforeach
    </ul>

    <div class="mt-8 grid grid-cols-1 gap-8 xl:grid-cols-[1.4fr_1fr]">
        <section>
            <h2 class="mb-3 text-lg font-extrabold">Dernières demandes</h2>
            @if ($quotes->isEmpty())
                <p class="border border-line bg-white p-4 text-steel-dark">Aucune demande pour le moment. Elles arriveront ici depuis le formulaire de devis et « Ma liste ».</p>
            @else
                <ul class="divide-y divide-line border border-line bg-white">@foreach ($quotes as $quote)@include('admin.quotes.row')@endforeach</ul>
            @endif
        </section>
        <section>
            <h2 class="mb-3 text-lg font-extrabold">Dernières réalisations</h2>
            @if ($projects->isEmpty())
                <p class="border border-line bg-white p-4 text-steel-dark">Aucune réalisation. <a href="{{ route('admin.projects.create') }}" class="font-bold underline">Ajouter la première</a></p>
            @else
                <ul class="divide-y divide-line border border-line bg-white">
                    @foreach ($projects as $project)
                        <li class="relative flex items-center gap-4 p-3 hover:bg-paper">
                            <x-admin.thumb :picture="$project->cover?->picture()"/>
                            <div class="min-w-0"><p class="font-bold"><a href="{{ route('admin.projects.edit', $project) }}" class="after:absolute after:inset-0 hover:underline">{{ $project->title }}</a></p><p class="text-sm text-steel-dark">{{ $project->service->name }}</p></div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
    </div>
</x-layouts.admin>
