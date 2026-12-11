<section class="band {{ $cls }}" id="principles">
 <div class="wrap">
  @include('sections._head')
  <div class="prins">
   @foreach ($principles as $p)
   <article class="prin">
    <div><b>{{ $p->name }}</b><small>{{ $p->citation }} @include('sections._ref', ['source' => $p->source])</small></div>
    <div><h3>{{ $p->headline }}</h3><p>{{ $p->body }}</p></div>
    <div class="apply"><span>{{ $s->x('apply_label', 'How NEST applies it') }}</span><p>{{ $p->application }}</p></div>
   </article>
   @endforeach
  </div>
 </div>
</section>
