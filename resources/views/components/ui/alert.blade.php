@props(['tone' => 'success'])

<div role="{{ $tone === 'danger' ? 'alert' : 'status' }}" {{ $attributes->class([
    'rounded-sm border bg-white p-4 font-semibold',
    $tone === 'danger' ? 'border-danger text-danger' : 'border-success text-success',
]) }}>{{ $slot }}</div>
