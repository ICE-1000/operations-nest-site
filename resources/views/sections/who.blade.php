<section class="band {{ $cls }}" id="who">
 <div class="wrap">
  @include('sections._head')
  <div class="grid">
   @foreach ($s->visibleItems as $i)
   <article class="card">
    @if ($i->image)<div class="card-img"><img src="{{ $img($i->image) }}" alt="" loading="lazy"></div>@endif
    <h3>{{ $i->title }}</h3><p>{{ $i->body }} @include('sections._ref', ['source' => $i->source])</p>
   </article>
   @endforeach
  </div>
 </div>
</section>
