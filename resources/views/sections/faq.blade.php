<section class="band {{ $cls }}" id="faq">
 <div class="wrap faq">
  <div>
   <h2>{{ $s->title }}</h2>
   @if ($s->lead)<p class="lead" style="margin-top:16px">{{ $s->lead }}</p>@endif
  </div>
  <div>
   @foreach ($faqs as $f)<details @if ($f->is_open) open @endif><summary>{{ $f->question }}</summary><p>{{ $f->answer }}</p></details>@endforeach
  </div>
 </div>
</section>
