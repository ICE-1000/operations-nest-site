<div class="head">
 <h2>{{ $s->title }}</h2>
 @if ($s->lead)<p class="lead">{{ $s->lead }}</p>@endif
</div>
@if ($s->image)<figure class="section-figure"><img src="{{ $img($s->image) }}" alt="{{ $s->image_alt }}" loading="lazy"></figure>@endif
