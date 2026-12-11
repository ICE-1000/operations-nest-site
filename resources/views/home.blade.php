@php
    use App\Models\Setting;
    use Illuminate\Support\Facades\Storage;
    $img = fn (?string $path) => $path ? Storage::disk('public')->url($path) : null;
    $siteName = Setting::get('site_name', 'nest');
    $logo = $img(Setting::get('logo'));
    $mark = '<svg viewBox="0 0 40 40" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><path d="M5 21c4 10 26 10 30 0"/><path d="M8 18c5 12 20 12 25 3" opacity=".7"/><path d="M4 25c8 7 25 6 32-4" opacity=".45"/><circle cx="20" cy="15" r="4.2" fill="#ffb45e" stroke="none"/></svg>';
    $alt = false;
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{ Setting::get('site_title', 'NEST') }}</title>
<meta name="description" content="{{ Setting::get('meta_description') }}">
<meta property="og:title" content="{{ Setting::get('site_title', 'NEST') }}">
<meta property="og:description" content="{{ Setting::get('meta_description') }}">
@if ($og = $img(Setting::get('og_image')))<meta property="og:image" content="{{ url($og) }}">@endif
@if ($fav = $img(Setting::get('favicon')))<link rel="icon" href="{{ $fav }}">@endif
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;700&display=swap">
<link rel="stylesheet" href="{{ asset('css/site.css') }}?v={{ filemtime(public_path('css/site.css')) }}">
</head>
<body>

<header class="top" id="hdr">
 <a class="name" href="#top" aria-label="{{ $siteName }} home">@if ($logo)<img class="logo-img" src="{{ $logo }}" alt="">@else{!! $mark !!}@endif{{ $siteName }}</a>
 <span class="right">
  <nav class="links" aria-label="Sections">@foreach ($nav as $n)<a href="#{{ $n->key }}">{{ $n->nav_label }}</a>@endforeach</nav>
 </span>
</header>

<main id="top">
@foreach ($sections as $s)
    @php
        $plain = in_array($s->key, ['hero', 'briefing', 'sources']);
        if (! $plain) { $alt = ! $alt; }
        $cls = $plain ? '' : ($alt ? '' : 'alt');
    @endphp
    @includeIf('sections.'.$s->key, ['s' => $s, 'cls' => $cls, 'img' => $img])
@endforeach
</main>

<footer>
 <div class="wrap foot">
  <div class="sig">
   <a class="name" href="#top">@if ($logo)<img class="logo-img" src="{{ $logo }}" alt="">@else{!! $mark !!}@endif{{ $siteName }}</a>
   <p>{{ Setting::get('footer_tagline') }}@if (Setting::get('footer_credit'))<br>{{ Setting::get('footer_credit') }}@endif</p>
  </div>
  <nav aria-label="Footer">@foreach ($nav as $n)<a href="#{{ $n->key }}">{{ $n->nav_label }}</a>@endforeach</nav>
  <span>© <span id="yr">{{ date('Y') }}</span> {{ Setting::get('copyright', 'NEST') }}</span>
 </div>
</footer>

@if ($errors->briefing->any())<script>location.hash='briefing'</script>@endif
<script src="{{ asset('js/site.js') }}?v={{ filemtime(public_path('js/site.js')) }}"></script>
@if ($hero)
<script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
<script src="{{ asset('js/nest-scene.js') }}?v={{ filemtime(public_path('js/nest-scene.js')) }}"></script>
@endif
</body>
</html>
