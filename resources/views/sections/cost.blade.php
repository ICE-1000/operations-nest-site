<section class="band {{ $cls }}" id="cost">
 <div class="wrap">
  @include('sections._head')
  <div class="stats">
   @foreach ($s->visibleItems as $i)
   <figure class="stat">
    <p class="num">{{ $i->title }}</p>
    <p>{{ $i->body }}</p>
    @if ($i->image)<img src="{{ $img($i->image) }}" alt="" style="border-radius:14px;max-width:100%">@endif
    @if ($i->meta || $i->source)<figcaption>{{ $i->meta }} @include('sections._ref', ['source' => $i->source])</figcaption>@endif
   </figure>
   @endforeach
  </div>
 </div>
</section>
