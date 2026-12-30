{{-- Email simple, styles en ligne : les messageries ignorent les feuilles de style. --}}
@props(['title', 'url' => null, 'action' => null])
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>{{ $title }}</title></head>
<body style="margin:0;padding:24px 12px;background:#F8F6F3;color:#1C1411;font:16px/1.5 Arial,Helvetica,sans-serif">
<div style="max-width:560px;margin:0 auto;background:#ffffff;border:1px solid #ECE7E2;padding:24px">
    <p style="margin:0 0 8px;color:#6E4C3A;font-weight:bold">{{ config('app.name') }}</p>
    <h1 style="margin:0 0 20px;font-size:22px;line-height:1.3">{{ $title }}</h1>
    {{ $slot }}
    @if ($url)<p style="margin:24px 0 0"><a href="{{ $url }}" style="display:inline-block;background:#7E5742;color:#ffffff;padding:12px 20px;font-weight:bold;text-decoration:none">{{ $action }}</a></p>@endif
</div>
</body>
</html>
