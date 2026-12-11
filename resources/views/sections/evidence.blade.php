<section class="band {{ $cls }}" id="evidence">
 <div class="wrap ev">
  <div>
   <h2>{{ $s->title }}</h2>
   @if ($s->lead)<p class="lead" style="margin-top:16px">{{ $s->lead }}</p>@endif
   <dl class="proofs">
    @foreach ($s->visibleItems as $i)<div><dt>{{ $i->title }}</dt><dd>{{ $i->body }}</dd></div>@endforeach
   </dl>
  </div>
  @if ($s->image)
  <figure class="chat" style="padding:0;overflow:hidden"><img src="{{ $img($s->image) }}" alt="{{ $s->image_alt }}" style="width:100%;display:block"></figure>
  @elseif ($s->x('chat_question'))
  <figure class="chat">
   <p class="q">{{ $s->x('chat_question') }}</p>
   <div class="a">
    @if ($s->x('chat_answer'))<p>{{ $s->x('chat_answer') }}</p>@endif
    @if ($s->x('chat_steps'))<ol class="chain">@foreach ($s->x('chat_steps') as $step)<li @class(['bad' => $step['failed'] ?? false])>{{ $step['text'] ?? '' }}</li>@endforeach</ol>@endif
    @if ($s->x('chat_sources'))<div class="srcs">@foreach ($s->x('chat_sources') as $src)<span>{{ $src }}</span>@endforeach</div>@endif
    @if ($s->x('chat_next'))<p class="next"><b>{{ $s->x('chat_next_label', 'Next step:') }}</b> {{ $s->x('chat_next') }}</p>@endif
   </div>
   @if ($s->x('chat_caption'))<figcaption>{{ $s->x('chat_caption') }}</figcaption>@endif
  </figure>
  @endif
 </div>
</section>
