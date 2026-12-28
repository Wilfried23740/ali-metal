@props(['name' => 'image', 'remove' => 'remove_image', 'label' => 'Photo', 'picture' => null, 'demo' => false, 'hint' => \App\Http\Requests\Admin\Concerns\ImageRules::HINT])

<div x-data="{ preview: null }">
    <div class="flex flex-wrap items-start gap-4">
        <div class="relative w-48 bg-alu" @if (! $picture) x-show="preview" x-cloak @endif>
            <img @if ($picture) src="{{ $picture->url() }}" @endif x-bind:src="preview ?? '{{ $picture?->url() }}'" alt="Image actuelle" class="aspect-[4/3] w-full object-contain">
            @if ($demo)<x-ui.badge tone="demo" class="absolute left-2 top-2" x-show="! preview">Image de démonstration</x-ui.badge>@endif
        </div>
        <div class="min-w-0 flex-1 basis-64">
            <x-ui.field :$name :$label type="file" optional :$hint :accept="\App\Http\Requests\Admin\Concerns\ImageRules::ACCEPT" @change="preview = $event.target.files[0] ? URL.createObjectURL($event.target.files[0]) : null"/>
            @if ($picture)<div class="mt-2"><x-ui.checkbox :name="$remove" label="Retirer l'image actuelle"/></div>@endif
        </div>
    </div>
</div>
