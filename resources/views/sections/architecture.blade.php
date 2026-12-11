<section class="band {{ $cls }}" id="architecture">
 <div class="wrap">
  @include('sections._head')
  <div class="arch" role="img" aria-label="Architecture: the layers inside your laptop, the boundary gateway, and the optional cloud layer beyond it.">
   <div class="laptop">
    <b>{{ $s->x('device_label', 'Your laptop') }}</b>
    @foreach ($layers->where('zone', 'device') as $l)
    <div @class(['layer', 'core' => $l->is_core])><h3>{{ $l->title }}<small>{{ $l->subtitle }}</small></h3><div class="chips">@foreach ($l->chips ?? [] as $chip)<span>{{ $chip }}</span>@endforeach</div></div>
    @endforeach
   </div>
   @if ($s->x('gateway_title'))<div class="gate"><b>{{ $s->x('gateway_title') }}</b><span>{{ $s->x('gateway_text') }}</span></div>@endif
   @foreach ($layers->where('zone', 'cloud') as $l)
   <div @class(['layer cloud', 'core' => $l->is_core])><h3>{{ $l->title }}<small>{{ $l->subtitle }}</small></h3><div class="chips">@foreach ($l->chips ?? [] as $chip)<span>{{ $chip }}</span>@endforeach</div></div>
   @endforeach
  </div>
 </div>
</section>
