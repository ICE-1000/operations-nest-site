<section class="band {{ $cls }}" id="privacy">
 <div class="wrap">
  @include('sections._head')
  <div class="pains four">
   @foreach ($s->visibleItems as $i)<div><h3>{{ $i->title }}</h3><p>{{ $i->body }}</p></div>@endforeach
  </div>
 </div>
</section>
