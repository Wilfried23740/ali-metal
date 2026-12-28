@props(['published'])
<x-ui.badge :tone="$published ? 'success' : 'neutral'">{{ $published ? 'Publié' : 'Brouillon' }}</x-ui.badge>
