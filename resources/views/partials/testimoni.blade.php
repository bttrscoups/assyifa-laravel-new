<div class="testi-grid">
  @foreach ($testimoni as $t)
    <figure class="testi reveal">
      <blockquote>{{ $t['isi'] }}</blockquote>
      <figcaption><b>{{ $t['nama'] }}</b>{{ $t['keterangan'] ?? '' }}</figcaption>
    </figure>
  @endforeach
</div>
