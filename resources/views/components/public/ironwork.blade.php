{{-- Motif de la grille du logo : porte d'ouverture et bandeaux des pages. Un seul par page, à cause des identifiants. --}}
@props(['viewBox', 'offsets' => []])

<svg viewBox="{{ $viewBox }}" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" aria-hidden="true" {{ $attributes }}>
    <g id="grille">
        <path d="M100-200V680M40-200V680M160-200V680"/><circle cx="100" cy="240" r="38"/>
        <path id="volute" d="M100 160c0 34-52 34-52 0 0-20 28-22 28-4 0 10-12 10-12 3M100 160c0 34 52 34 52 0 0-20-28-22-28-4 0 10 12 10 12 3"/>
        <use href="#volute" transform="matrix(1 0 0 -1 0 480)"/>
        <path d="M40 70c0-46 48-46 48-14 0 20-28 20-28 3 0-9 12-9 12-2M160 70c0-46-48-46-48-14 0 20 28 20 28 3 0-9-12-9-12-2M40 410c0 46 48 46 48 14 0-20-28-20-28-3 0 9 12 9 12 2M160 410c0 46-48 46-48 14 0-20 28-20 28-3 0 9-12 9-12 2"/>
        <g fill="currentColor" stroke="none"><ellipse cx="100" cy="240" rx="13" ry="9"/><ellipse cx="100" cy="224" rx="8" ry="5"/><ellipse cx="100" cy="256" rx="8" ry="5"/><ellipse cx="100" cy="112" rx="12" ry="8"/><ellipse cx="100" cy="368" rx="12" ry="8"/></g>
    </g>
    @foreach ($offsets as $offset)
        <use href="#grille" x="{{ $offset }}"/>
    @endforeach
</svg>
