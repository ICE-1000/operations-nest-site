@php $src = $sources->firstWhere('number', (int) $s->x('source_number')); @endphp
<section class="band {{ $cls }}" id="value">
 <div class="wrap calc" id="calc" data-hours="{{ $s->x('hours_per_week', 17.3) }}" data-weeks="{{ $s->x('working_weeks', 46) }}" data-week="{{ $s->x('week_length', 41) }}" data-currency="{{ $s->x('currency', '$') }}">
  <div>
   <h2>{{ $s->title }}</h2>
   @if ($s->lead)<p class="lead" style="margin-top:16px">{{ $s->lead }} @include('sections._ref', ['source' => $src])</p>@endif
   <div class="ctrls">
    <label><span>{{ $s->x('label_devs') }} <output id="o-dev"></output></span><input type="range" id="c-dev" min="1" max="{{ $s->x('max_devs', 100) }}" value="{{ $s->x('default_devs', 5) }}"></label>
    <label><span>{{ $s->x('label_cost') }} <output id="o-cost"></output></span><input type="range" id="c-cost" min="10" max="{{ $s->x('max_cost', 250) }}" step="5" value="{{ $s->x('default_cost', 60) }}"></label>
    <label><span>{{ $s->x('label_share') }} <output id="o-share"></output></span><input type="range" id="c-share" min="5" max="{{ $s->x('max_share', 60) }}" step="5" value="{{ $s->x('default_share', 25) }}"></label>
   </div>
   @if ($s->x('note'))<p class="note">{{ $s->x('note') }}</p>@endif
  </div>
  <div class="results" aria-live="polite">
   <div><span>{{ $s->x('label_hours') }}</span><b id="r-hours">&nbsp;</b></div>
   <div><span>{{ $s->x('label_value') }}</span><b id="r-value">&nbsp;</b></div>
   <div><span>{{ $s->x('label_fte') }}</span><b id="r-fte">&nbsp;</b></div>
  </div>
 </div>
</section>
