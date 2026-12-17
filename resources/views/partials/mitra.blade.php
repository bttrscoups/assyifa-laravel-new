{{-- Baris logo kerja sama yang berjalan otomatis. Isinya dari config/sekolah.php bagian "mitra". --}}
@php
  $mitra = array_values($mitra);
  // Logo diulang supaya barisnya selalu penuh walau mitranya sedikit
  $ulang = (int) ceil(12 / count($mitra));
  $durasi = count($mitra) * $ulang * 3.5; // detik untuk satu putaran; perbesar angka 3.5 supaya lebih lambat
@endphp
<style>
  .mitra{background:#fff;border-top:1px solid #f4e6d8;padding:clamp(30px,4vw,52px) 0;overflow:hidden}
  .mitra h2{text-align:center;font-size:clamp(1.3rem,1.05rem + 1.2vw,2rem);margin:0 14px clamp(18px,2.4vw,30px)}
  .mitra-jalur{overflow:hidden;-webkit-mask-image:linear-gradient(90deg,transparent,#000 8%,#000 92%,transparent);mask-image:linear-gradient(90deg,transparent,#000 8%,#000 92%,transparent)}
  .mitra-baris{display:flex;width:max-content;animation:mitraJalan var(--durasi) linear infinite}
  .mitra-jalur:hover .mitra-baris{animation-play-state:paused}
  .mitra-grup{display:flex;flex:none;list-style:none;margin:0;padding:0}
  .mitra-grup li{flex:none;width:clamp(128px,14vw,190px);height:clamp(70px,7.5vw,100px);margin-right:clamp(12px,1.6vw,24px);padding:12px 16px;display:grid;place-items:center;background:#fff;border:1px solid #f4e6d8;border-radius:18px 18px 18px 6px}
  .mitra-grup img{width:100%;height:100%;min-height:0;object-fit:contain}
  .mitra-grup span{font-family:'Fredoka',sans-serif;font-weight:600;font-size:clamp(.9rem,1.2vw,1.1rem);line-height:1.25;text-align:center;color:var(--maroon-d);overflow-wrap:anywhere}
  @keyframes mitraJalan{to{transform:translateX(-50%)}}
  /* Pengguna yang mematikan animasi di perangkatnya: logo diam dan rata tengah */
  @media(prefers-reduced-motion:reduce){
    .mitra-baris{width:auto;justify-content:center}
    .mitra-grup{flex:0 1 auto;flex-wrap:wrap;justify-content:center;row-gap:12px}
    .mitra-grup[aria-hidden],.mitra-grup li[aria-hidden]{display:none}
  }
</style>
<section class="mitra" aria-label="Kerja sama">
  <h2>Bekerja sama dengan</h2>
  <div class="mitra-jalur">
    <div class="mitra-baris" style="--durasi:{{ $durasi }}s">
      @foreach ([1, 2] as $grup)
        <ul class="mitra-grup" @if ($grup === 2) aria-hidden="true" @endif>
          @for ($i = 0; $i < $ulang; $i++)
            @foreach ($mitra as $m)
              <li @if ($i > 0) aria-hidden="true" @endif>
                @if (filled($m['logo'] ?? null) && is_file(public_path('assets/mitra/'.$m['logo'])))
                  <img src="{{ asset('assets/mitra/'.rawurlencode($m['logo'])) }}" alt="{{ $m['nama'] }}">
                @else
                  <span>{{ $m['nama'] }}</span>
                @endif
              </li>
            @endforeach
          @endfor
        </ul>
      @endforeach
    </div>
  </div>
</section>
