<section class="band {{ $cls }}" id="comparison">
 <div class="wrap">
  @include('sections._head')
  <div class="scroll">
   <table class="stack">
    <thead><tr><th>{{ $s->x('col_feature', 'Feature') }}</th><th>{{ $s->x('col_cloud') }}</th><th>{{ $s->x('col_local') }}</th><th class="us">{{ $s->x('col_nest', 'NEST') }}</th></tr></thead>
    <tbody>
     @foreach ($rows as $r)<tr><td>{{ $r->feature }}</td><td>{{ $r->cloud }}</td><td>{{ $r->local }}</td><td class="us">{{ $r->nest }}</td></tr>@endforeach
    </tbody>
   </table>
  </div>
 </div>
</section>
