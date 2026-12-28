@props(['demo' => false])

<p {{ $attributes->class('rounded-sm bg-glass p-4 leading-relaxed text-glass-dark') }}>
    @if ($demo)<strong>Catalogue d'exemple.</strong> Ces articles et ces prix servent à présenter le site : ce ne sont pas encore les tarifs de la boutique.@else Prix indicatifs, à confirmer en boutique. Aucun paiement n'est demandé sur le site.@endif
</p>
