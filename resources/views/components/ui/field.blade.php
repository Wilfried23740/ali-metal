@props(['name', 'label', 'type' => 'text', 'hint' => null, 'optional' => false, 'value' => null, 'options' => null, 'placeholder' => null])

@php
    // « photos.0 » signale une erreur sur un élément du champ « photos[] ».
    $key = rtrim($name, '[]');
    $id = 'field-'.$key;
    $error = $errors->first($key) ?: $errors->first("$key.*");
    $describedBy = trim(($hint ? "$id-hint " : '').($error ? "$id-error" : ''));
    $current = $type === 'password' || $type === 'file' ? null : old($key, $value);
    // Une requête trafiquée peut renvoyer un tableau.
    $current = is_scalar($current) ? $current : null;
    $control = $attributes->class('control')->merge(array_filter([
        'id' => $id,
        'name' => $name,
        'aria-describedby' => $describedBy ?: null,
        'aria-invalid' => $error ? 'true' : null,
        'required' => ! $optional,
    ]));
@endphp

<div>
    <label for="{{ $id }}" class="mb-1.5 block text-sm font-bold">
        {{ $label }}
        @if ($optional)
            <span class="font-medium text-steel-dark">(facultatif)</span>
        @endif
    </label>

    @if ($options !== null)
        <select {{ $control }}>
            <option value="">{{ $placeholder ?? 'Choisir' }}</option>
            @foreach ($options as $key => $text)
                <option value="{{ $key }}" @selected((string) $current === (string) $key)>{{ $text }}</option>
            @endforeach
        </select>
    @elseif ($type === 'textarea')
        <textarea {{ $control->merge(['rows' => 5]) }}>{{ $current }}</textarea>
    @else
        <input type="{{ $type }}" @if ($current !== null) value="{{ $current }}" @endif @if ($placeholder) placeholder="{{ $placeholder }}" @endif {{ $control }}>
    @endif

    @if ($hint)
        <p id="{{ $id }}-hint" class="mt-1.5 text-sm text-steel-dark">{{ $hint }}</p>
    @endif
    @if ($error)
        <p id="{{ $id }}-error" class="mt-1.5 text-sm font-semibold text-danger">{{ $error }}</p>
    @endif
</div>
