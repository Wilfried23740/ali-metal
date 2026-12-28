<li class="relative flex flex-wrap items-center justify-between gap-x-6 gap-y-2 p-4 hover:bg-paper">
    <div class="min-w-0">
        <p class="font-bold"><a href="{{ route('admin.quotes.show', $quote) }}" class="after:absolute after:inset-0 hover:underline">{{ $quote->full_name }}</a></p>
        <p class="text-sm text-steel-dark">{{ $quote->subject() }}, {{ $quote->city }}</p>
    </div>
    <div class="flex items-center gap-4">
        <p class="text-sm text-steel-dark">{{ $quote->created_at->translatedFormat('j M Y, H\hi') }}</p>
        <x-ui.badge :tone="$quote->status->tone()">{{ $quote->status->label() }}</x-ui.badge>
    </div>
</li>
