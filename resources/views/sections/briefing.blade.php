@php $e = $errors->briefing; @endphp
<section class="band" id="briefing" style="padding-top:0">
 <div class="wrap cta">
  <div>
   @if ($s->eyebrow)<p class="eyebrow" style="margin-bottom:18px">{{ $s->eyebrow }}</p>@endif
   <h2>{{ $s->title }}</h2>
   @if ($s->lead)<p>{{ $s->lead }}</p>@endif
   @if ($s->image)<img src="{{ $img($s->image) }}" alt="{{ $s->image_alt }}" style="margin-top:24px;width:100%;border-radius:18px">@endif
  </div>
  <form class="brief" method="post" action="{{ route('briefing.store') }}">
   @csrf
   <div class="hp" aria-hidden="true"><input name="nest_hp_check" type="text" value="" tabindex="-1" autocomplete="off" data-lpignore="true" data-1p-ignore data-bwignore></div>
   <label><span>Name</span><input name="name" value="{{ old('name') }}" autocomplete="name" required maxlength="120">@if ($e->has('name'))<em class="err-text">{{ $e->first('name') }}</em>@endif</label>
   <label><span>Work email</span><input name="email" type="email" value="{{ old('email') }}" autocomplete="email" required maxlength="190">@if ($e->has('email'))<em class="err-text">{{ $e->first('email') }}</em>@endif</label>
   <label><span>Company</span><input name="company" value="{{ old('company') }}" autocomplete="organization" maxlength="160"></label>
   <label><span>Team size</span><select name="team_size">@foreach ($s->x('team_sizes', ['Just me']) as $size)<option @selected(old('team_size') === $size)>{{ $size }}</option>@endforeach</select></label>
   <label class="full"><span>{{ $s->x('label_first', 'What would you hand to NEST first?') }}</span><textarea name="first_task" rows="3" maxlength="2000" placeholder="{{ $s->x('placeholder_first') }}">{{ old('first_task') }}</textarea></label>
   <div class="full"><button class="btn pri" type="submit">{{ $s->x('button', 'Request my briefing') }}</button></div>
   <p class="msg" role="status" aria-live="polite">@if (session('briefing_sent')){{ $s->x('success', 'Thank you. We will be in touch.') }}@endif</p>
  </form>
 </div>
</section>
