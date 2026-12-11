<section class="hero" id="hero">
 <canvas id="stage" data-word="{{ $s->title ?: 'NEST' }}" aria-label="{{ $s->lead }}"></canvas>
 <div class="fallword" aria-hidden="true">{{ $s->title ?: 'NEST' }}</div>
 @if ($s->image)<img src="{{ $img($s->image) }}" alt="" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;opacity:.35;pointer-events:none">@endif
 <div class="heroline">
  @if ($s->eyebrow)<p class="eyebrow">{{ $s->eyebrow }}</p>@endif
  <a class="cue" href="#intro" aria-label="Scroll to learn more"><span></span></a>
 </div>
</section>
