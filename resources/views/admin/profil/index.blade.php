@extends('layouts.admin')

@section('title', 'Kelola Profil Sekolah')
@section('heading', 'Kelola Profil Sekolah')

@section('content')
  <div class="grid">
    <div class="col-main">
      <section class="panel">
        <div class="panel-head">
          <h2>Data Profil Sekolah</h2>
          <button type="button" class="btn" data-modal-open="form">+ Tambah Data</button>
        </div>
        @forelse ($data as $item)
          <article @class(['profil-card', 'is-editing' => $edit?->id_profil === $item->id_profil])>
            @if ($item->fotoUrl())
              <div class="profil-foto">
                <img class="foto-46" src="{{ $item->fotoUrl() }}" alt="{{ $item->nama_kepala_sekolah }}">
              </div>
            @endif

            <div class="profil-isi">
              <div class="profil-top">
                <div>
                  <div class="profil-label">Nama kepala sekolah</div>
                  <h3>{{ $item->nama_kepala_sekolah ?: '-' }}</h3>
                  <div class="profil-tgl">Diperbarui {{ $item->diperbaruiIndo() }}</div>
                </div>
                <div class="actions">
                  <a href="{{ route('admin.profil.index', ['ubah' => $item->id_profil]) }}" class="btn btn-blue btn-sm">Ubah</a>
                  <form method="POST" action="{{ route('admin.profil.destroy', $item->id_profil) }}"
                        data-confirm data-confirm-message="Apakah Anda yakin ingin menghapus data ini?">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-red btn-sm">Hapus</button>
                  </form>
                </div>
              </div>

              <dl class="profil-list">
                @php $P = \App\Models\ProfilSekolah::class; @endphp

                <dt>Deskripsi profil</dt>
                <dd>
                  @forelse ($P::paragraf($item->deskripsi) as $par)
                    <p>{{ $par }}</p>
                  @empty
                    <span class="kosong">Belum diisi</span>
                  @endforelse
                </dd>

                <dt>Sambutan</dt>
                <dd>
                  @forelse ($P::paragraf($item->sambutan_kepala_sekolah) as $par)
                    <p>{{ $par }}</p>
                  @empty
                    <span class="kosong">Belum diisi</span>
                  @endforelse
                </dd>

                <dt>Sejarah</dt>
                <dd>
                  @forelse ($P::linimasa($item->sejarah) as $tahap)
                    <div class="tahap">
                      @if ($tahap['judul'])<span class="tahun">{{ $tahap['judul'] }}</span>@endif
                      <span>{{ $tahap['isi'] }}</span>
                    </div>
                  @empty
                    <span class="kosong">Belum diisi</span>
                  @endforelse
                </dd>

                <dt>Visi</dt>
                <dd>
                  @forelse ($P::paragraf($item->visi) as $par)
                    <p class="visi">{{ $par }}</p>
                  @empty
                    <span class="kosong">Belum diisi</span>
                  @endforelse
                </dd>

                @foreach (['misi' => 'Misi', 'tujuan' => 'Tujuan'] as $kolom => $judul)
                  <dt>{{ $judul }}</dt>
                  <dd>
                    @php $butir = $P::daftar($item->$kolom); @endphp
                    @if ($butir)
                      <ol>
                        @foreach ($butir as $b)<li>{{ $b }}</li>@endforeach
                      </ol>
                    @else
                      <span class="kosong">Belum diisi</span>
                    @endif
                  </dd>
                @endforeach

                @foreach (['Foto slider beranda' => \App\Models\ProfilSekolah::FOTO_SLIDER, 'Foto bagian profil' => \App\Models\ProfilSekolah::FOTO_PROFIL] as $namaGrup => $daftarFoto)
                  <dt>{{ $namaGrup }}</dt>
                  <dd>
                    @php $adaFoto = collect($daftarFoto)->keys()->filter(fn ($k) => $item->$k); @endphp
                    @if ($adaFoto->isNotEmpty())
                      <div class="foto-beranda-list">
                        @foreach ($daftarFoto as $kolom => $judul)
                          @if ($item->fotoBerandaUrl($kolom))
                            <figure>
                              <img src="{{ $item->fotoBerandaUrl($kolom) }}" alt="{{ $judul }}">
                              <figcaption>{{ $judul }}</figcaption>
                            </figure>
                          @endif
                        @endforeach
                      </div>
                    @else
                      <span class="kosong">Belum diisi</span>
                    @endif
                  </dd>
                @endforeach
              </dl>
            </div>
          </article>
        @empty
          <div class="empty">Belum ada data profil sekolah.</div>
        @endforelse
      </section>

      @include('admin.partials.confirm')
    </div>

    <div id="form" @class(['modal', 'open' => ($edit) || $errors->any()]) @if ($edit) data-edit="1" @endif>
      <section class="panel form-panel">
        <button type="button" class="modal-close" data-modal-close aria-label="Tutup">&times;</button>
        <h2>Form {{ $edit ? 'Ubah' : 'Tambah' }} Profil Sekolah</h2>
        <form method="POST" enctype="multipart/form-data"
              action="{{ $edit ? route('admin.profil.update', $edit->id_profil) : route('admin.profil.store') }}"
              data-confirm data-confirm-message="{{ $edit ? 'Apakah Anda yakin ingin menyimpan perubahan data ini?' : 'Apakah Anda yakin ingin menyimpan data baru ini?' }}">
          @csrf
          @if ($edit) @method('PUT') @endif

          <div class="field">
            <label for="nama_kepala_sekolah">Nama kepala sekolah</label>
            <input type="text" id="nama_kepala_sekolah" name="nama_kepala_sekolah" placeholder="Isi nama kepala sekolah" value="{{ old('nama_kepala_sekolah', $edit->nama_kepala_sekolah ?? '') }}" required>
            @error('nama_kepala_sekolah') <div class="err">{{ $message }}</div> @enderror
          </div>
          <div class="field">
            <label for="deskripsi">Deskripsi profil (halaman Tentang Kami; paragraf pertama juga tampil di beranda)</label>
            <textarea id="deskripsi" name="deskripsi" placeholder="Isi deskripsi profil sekolah">{{ old('deskripsi', $edit->deskripsi ?? '') }}</textarea>
            <div class="hint">Satu baris = satu paragraf.</div>
            @error('deskripsi') <div class="err">{{ $message }}</div> @enderror
          </div>
          <div class="field">
            <label for="sambutan_kepala_sekolah">Sambutan</label>
            <textarea id="sambutan_kepala_sekolah" name="sambutan_kepala_sekolah" placeholder="Isi sambutan">{{ old('sambutan_kepala_sekolah', $edit->sambutan_kepala_sekolah ?? '') }}</textarea>
            @error('sambutan_kepala_sekolah') <div class="err">{{ $message }}</div> @enderror
          </div>
          <div class="field">
            <label for="sejarah">Sejarah</label>
            <textarea id="sejarah" name="sejarah" placeholder="Isi sejarah singkat sekolah">{{ old('sejarah', $edit->sejarah ?? '') }}</textarea>
            <div class="hint">Satu baris = satu tahap. Tulis "Tahun | isi" (contoh: 2009 | Sekolah berdiri) agar tahun tampil sebagai judul.</div>
            @error('sejarah') <div class="err">{{ $message }}</div> @enderror
          </div>
          <div class="field">
            <label for="visi">Visi</label>
            <textarea id="visi" name="visi" placeholder="Isi visi">{{ old('visi', $edit->visi ?? '') }}</textarea>
            @error('visi') <div class="err">{{ $message }}</div> @enderror
          </div>
          <div class="field">
            <label for="misi">Misi</label>
            <textarea id="misi" name="misi" placeholder="Isi misi">{{ old('misi', $edit->misi ?? '') }}</textarea>
            <div class="hint">Satu baris = satu butir misi.</div>
            @error('misi') <div class="err">{{ $message }}</div> @enderror
          </div>
          <div class="field">
            <label for="tujuan">Tujuan</label>
            <textarea id="tujuan" name="tujuan" placeholder="Isi tujuan">{{ old('tujuan', $edit->tujuan ?? '') }}</textarea>
            <div class="hint">Satu baris = satu butir tujuan.</div>
            @error('tujuan') <div class="err">{{ $message }}</div> @enderror
          </div>

          @include('admin.partials.foto', ['name' => 'foto_kepala_sekolah', 'label' => 'Foto kepala sekolah', 'item' => $edit])

          @foreach ([
            ['judul' => 'Foto Slider Beranda', 'ket' => 'Foto besar yang bergeser di bagian paling atas beranda, juga dipakai sebagai latar judul halaman lain. Gunakan foto mendatar (landscape), maks. 4 MB.', 'foto' => \App\Models\ProfilSekolah::FOTO_SLIDER, 'kolom' => 4],
            ['judul' => 'Foto Bagian Profil Sekolah', 'ket' => 'Dua foto di samping teks profil pada beranda dan halaman Tentang Kami. Maks. 4 MB.', 'foto' => \App\Models\ProfilSekolah::FOTO_PROFIL, 'kolom' => 2],
          ] as $grup)
            <div class="field-full foto-beranda">
              <div class="foto-beranda-head">
                <h3>{{ $grup['judul'] }}</h3>
                <p class="hint">{{ $grup['ket'] }} Bila tidak diisi, beranda memakai foto otomatis.</p>
              </div>
              <div class="foto-beranda-grid kolom-{{ $grup['kolom'] }}">
                @foreach ($grup['foto'] as $kolom => $judul)
                  @php $url = $edit?->fotoBerandaUrl($kolom); @endphp
                  <div class="field foto-beranda-item">
                    <label for="{{ $kolom }}">{{ $judul }}</label>
                    <img class="preview-lebar" src="{{ $url }}" alt="{{ $judul }}" @if (! $url) hidden @endif>
                    <div class="file-pick">
                      <label class="pick" for="{{ $kolom }}">Pilih Foto</label>
                      <input type="file" id="{{ $kolom }}" name="{{ $kolom }}" accept="image/*">
                      <span class="file-name">{{ $url ? 'Sudah ada foto' : 'Belum ada berkas' }}</span>
                    </div>
                    @if ($url)
                      <label class="hapus-foto"><input type="checkbox" name="hapus_foto[]" value="{{ $kolom }}"> Hapus foto ini</label>
                    @endif
                    @error($kolom) <div class="err">{{ $message }}</div> @enderror
                  </div>
                @endforeach
              </div>
            </div>
          @endforeach

          <div class="form-actions">
            <button type="submit" class="btn">Simpan</button>
            <a href="{{ route('admin.profil.index') }}" class="btn btn-gray">Batal</a>
          </div>
        </form>
      </section>
    </div>
  </div>
@endsection
