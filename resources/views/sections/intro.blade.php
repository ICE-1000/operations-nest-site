<section class="band intro {{ $cls }}" id="intro">
 <div class="wrap">
  @if ($s->eyebrow)<p class="eyebrow">{{ $s->eyebrow }}</p>@endif
  <h1>{{ $s->title }}</h1>
  @if ($s->lead)<p class="lead">{{ $s->lead }}</p>@endif
  <div class="ctas">
   @if ($s->x('primary_label'))<a class="btn pri" href="{{ $s->x('primary_link', '#briefing') }}">{{ $s->x('primary_label') }} <span aria-hidden="true">→</span></a>@endif
   @if ($s->x('secondary_label'))<a class="btn ghost" href="{{ $s->x('secondary_link', '#capabilities') }}">{{ $s->x('secondary_label') }}</a>@endif
  </div>
  @if ($s->image)<figure class="section-figure" style="margin:48px 0 0"><img src="{{ $img($s->image) }}" alt="{{ $s->image_alt }}"></figure>@endif
  @php $strip = $capabilities->where('show_in_strip', true); @endphp
  @if ($strip->isNotEmpty())
  <ul class="stages" aria-label="What NEST does">@foreach ($strip as $c)<li>{{ $c->name }}</li>@endforeach</ul>
  @endif
  @if ($s->visibleItems->isNotEmpty())
  <div class="facts">
   @foreach ($s->visibleItems as $f)<div><b>{{ $f->title }}</b><span>{{ $f->body }}</span></div>@endforeach
  </div>
  @endif
 </div>
</section>
