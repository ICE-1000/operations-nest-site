<section class="band {{ $cls }}" id="status">
 <div class="wrap status">
  <div>
   <h2>{{ $s->title }}</h2>
   @if ($s->lead)<p class="lead" style="margin-top:16px">{{ $s->lead }}</p>@endif
   @if ($s->x('big_number'))<p class="big">{{ $s->x('big_number') }}</p><p class="lead">{{ $s->x('big_label') }}</p>@endif
  </div>
  <div>
   @foreach ($statusItems as $st)
   <div class="srow"><b>{{ $st->name }}</b><span class="tag {{ ['pass' => 'pass', 'sim' => 'sim', 'fail' => 'fail'][$st->tone] ?? 'nt' }}">{{ $st->label }}</span>@if ($st->note)<small>{{ $st->note }}</small>@endif</div>
   @endforeach
  </div>
 </div>
</section>
