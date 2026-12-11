<section class="band sources" id="sources" style="padding-top:0">
 <div class="wrap">
  <h2>{{ $s->title ?: 'Sources' }}</h2>
  <ol>
   @foreach ($sources as $src)
   <li id="s{{ $src->number }}" value="{{ $src->number }}">{!! Illuminate\Support\Str::inlineMarkdown($src->citation, ['html_input' => 'escape', 'allow_unsafe_links' => false]) !!}@if ($src->url) <a href="{{ $src->url }}" rel="noopener" target="_blank">{{ $src->link_label ?: parse_url($src->url, PHP_URL_HOST) }}</a>@endif</li>
   @endforeach
  </ol>
 </div>
</section>
