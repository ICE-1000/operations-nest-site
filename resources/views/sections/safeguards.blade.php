<section class="band {{ $cls }}" id="safeguards">
 <div class="wrap">
  @include('sections._head')
  <ol class="ladder">
   @foreach ($safeguards as $g)
   <li class="l{{ $g->tone }}"><span class="lv">{{ $g->level }}</span><div><h3>{{ $g->title }}</h3>@if ($g->body)<p>{{ $g->body }}</p>@endif</div></li>
   @endforeach
  </ol>
 </div>
</section>
