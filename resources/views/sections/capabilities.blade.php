<section class="band {{ $cls }}" id="capabilities">
 <div class="wrap">
  @include('sections._head')
  @if ($capabilities->isNotEmpty())
  <div class="tabs" role="tablist" aria-label="NEST across the software lifecycle" style="grid-template-columns:repeat({{ $capabilities->count() }},minmax(0,1fr))">
   @foreach ($capabilities as $c)
   <button role="tab" id="t-{{ $c->id }}" aria-controls="p-{{ $c->id }}" aria-selected="{{ $loop->first ? 'true' : 'false' }}" @unless($loop->first) tabindex="-1" @endunless><b>{{ $c->name }}</b><span>{{ $c->tagline }}</span></button>
   @endforeach
  </div>
  @foreach ($capabilities as $c)
  <div class="panel" role="tabpanel" id="p-{{ $c->id }}" aria-labelledby="t-{{ $c->id }}" @unless($loop->first) hidden @endunless>
   <div>
    <h3>{{ $c->headline }}</h3>
    @if ($c->body)<p>{{ $c->body }}</p>@endif
    @if ($c->quote)<blockquote>{{ $c->quote }}</blockquote>@endif
   </div>
   <ul class="ticks">@foreach ($c->bullets ?? [] as $b)<li>{{ $b['text'] ?? '' }}</li>@endforeach</ul>
   @if ($c->image)<figure class="panel-img"><img src="{{ $img($c->image) }}" alt="" loading="lazy"></figure>@endif
  </div>
  @endforeach
  @endif
 </div>
</section>
