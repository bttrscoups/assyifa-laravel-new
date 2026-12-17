<?php

namespace App\Http\Controllers;

use App\Models\Ekstrakurikuler;
use App\Models\Fasilitas;
use App\Models\Kegiatan;
use App\Models\KontakLokasi;
use App\Models\ProfilSekolah;
use App\Models\ProgramSekolah;
use App\Models\TenagaPengajar;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Collection;
use Illuminate\View\View;

// Halaman publik (company profile). Semua kontennya dibaca dari data yang dikelola admin.
class SiteController extends Controller
{
    // Beranda: ringkasan tiap bagian, isi lengkapnya ada di halaman masing-masing
    public function home(): View
    {
        $profil = ProfilSekolah::aktif();

        return view('home', [
            'fotoBeranda' => $this->fotoBeranda(),
            'profil' => $profil,
            'tahunBerdiri' => $this->tahunBerdiri($profil),
            'kelas' => $this->daftarKelas(),
            'metode' => $this->daftarMetode(),
            'fasilitas' => Fasilitas::orderBy('id_fasilitas')->get()->filter(fn (Fasilitas $f) => $f->fotoUrl())->take(3)->values(),
            'berita' => Kegiatan::query()->orderByDesc('tanggal')->orderByDesc('id')->limit(3)->get(),
            'kontak' => KontakLokasi::query()->first(),
        ]);
    }

    public function profil(): View
    {
        return view('profil.tentang', ['profil' => ProfilSekolah::aktif(), 'foto' => $this->fotoBeranda()]);
    }

    public function sambutan(): View|RedirectResponse
    {
        $profil = ProfilSekolah::aktif();

        // Belum diisi admin: jangan tampilkan halaman kosong
        if (! $profil?->adaSambutan()) {
            return redirect()->route('profil');
        }

        return view('profil.sambutan', ['profil' => $profil, 'foto' => $this->fotoBeranda()]);
    }

    // Isi Kenapa As-Syifa dan Testimoni ditulis di config/sekolah.php
    public function kenapa(): View
    {
        return view('profil.kenapa', ['alasan' => config('sekolah.kenapa', []), 'foto' => $this->fotoBeranda()]);
    }

    public function testimoni(): View|RedirectResponse
    {
        if (! config('sekolah.testimoni')) {
            return redirect()->route('profil');
        }

        return view('profil.testimoni', ['testimoni' => config('sekolah.testimoni'), 'foto' => $this->fotoBeranda()]);
    }

    public function eskul(): View
    {
        return view('program.eskul', ['eskul' => Ekstrakurikuler::orderBy('id_eskul')->get(), 'foto' => $this->fotoBeranda()]);
    }

    public function sejarah(): View
    {
        return view('profil.sejarah', ['profil' => ProfilSekolah::aktif(), 'foto' => $this->fotoBeranda()]);
    }

    public function visiMisi(): View
    {
        return view('profil.visi-misi', ['profil' => ProfilSekolah::aktif(), 'foto' => $this->fotoBeranda()]);
    }

    public function kelas(): View
    {
        return view('program.kelas', ['kelas' => $this->daftarKelas(), 'foto' => $this->fotoBeranda()]);
    }

    public function metode(): View
    {
        return view('program.metode', ['metode' => $this->daftarMetode(), 'foto' => $this->fotoBeranda()]);
    }

    public function guru(): View
    {
        return view('profil.guru', [
            'pengajar' => TenagaPengajar::orderBy('kelompok', 'desc')->orderBy('id_pengajar')->get(),
            'foto' => $this->fotoBeranda(),
        ]);
    }

    public function kontak(): View
    {
        return view('kontak', ['kontak' => KontakLokasi::query()->first(), 'foto' => $this->fotoBeranda()]);
    }

    public function fasilitas(): View
    {
        $fasilitas = Fasilitas::orderBy('id_fasilitas')->get()->map(fn (Fasilitas $f) => [
            'foto' => $f->fotoUrl(),
            'judul' => $f->nama_fasilitas,
            'deskripsi' => $f->deskripsi,
        ]);

        // Bentuk kotak foto digilir supaya grid tetap variatif berapa pun jumlah datanya.
        $bentuk = ['wide', 'tall', '', ''];
        $fasilitas = $fasilitas->values()->map(fn (array $f, int $i) => $f + ['bentuk' => $bentuk[$i % count($bentuk)]]);

        return view('fasilitas', compact('fasilitas') + ['foto' => $this->fotoBeranda()]);
    }

    public function galeri(): View
    {
        $terbaru = Kegiatan::query()->orderByDesc('tanggal')->orderByDesc('id')->limit(6)->get();

        $semua = Kegiatan::query()->orderByDesc('tanggal')->orderByDesc('id')->paginate(9)->withQueryString();

        return view('galeri', compact('terbaru', 'semua') + ['foto' => $this->fotoBeranda()]);
    }

    public function kegiatan(Kegiatan $kegiatan): View
    {
        $lainnya = Kegiatan::query()
            ->whereKeyNot($kegiatan->getKey())
            ->orderByDesc('tanggal')->orderByDesc('id')
            ->limit(3)->get();

        return view('galeri-detail', compact('kegiatan', 'lainnya'));
    }

    /**
     * Foto beranda (4 slider + 2 foto bagian profil), juga dipakai sebagai foto judul di halaman dalam.
     * Utamakan foto yang dipilih admin di menu Profil Sekolah; bila kosong, pakai foto Fasilitas / Galeri, lalu foto bawaan.
     *
     * @return array<string, string>
     */
    private function fotoBeranda(): array
    {
        $profil = ProfilSekolah::aktif();
        $dariProfil = fn (string $kolom) => $profil?->fotoBerandaUrl($kolom);
        $fotoFasilitas = Fasilitas::orderBy('id_fasilitas')->get()->map->fotoUrl()->filter()->values();
        $fotoKegiatan = Kegiatan::query()->orderByDesc('tanggal')->orderByDesc('id')->get()->map->fotoUrl()->filter()->values();
        $bawaan = fn (string $file) => asset('assets/'.$file);

        return [
            'slide1' => $dariProfil('foto_slide_1') ?? $fotoFasilitas->get(0) ?? $bawaan('foto-3.jpg'),
            'slide2' => $dariProfil('foto_slide_2') ?? $fotoKegiatan->get(0) ?? $bawaan('foto-6.jpeg'),
            'slide3' => $dariProfil('foto_slide_3') ?? $fotoKegiatan->get(1) ?? $fotoFasilitas->get(1) ?? $bawaan('foto-4.jpg'),
            'slide4' => $dariProfil('foto_slide_4') ?? $fotoKegiatan->get(2) ?? $bawaan('foto-1.jpg'),
            'profil1' => $dariProfil('foto_profil_1') ?? $fotoFasilitas->get(1) ?? $bawaan('foto-4.jpg'),
            'profil2' => $dariProfil('foto_profil_2') ?? $fotoKegiatan->get(0) ?? $bawaan('foto-6.jpeg'),
        ];
    }

    /** Kelas = data program yang punya usia / deskripsi. */
    private function daftarKelas(): Collection
    {
        return ProgramSekolah::orderBy('id_program')->get()->filter(fn ($p) => filled($p->usia) || filled($p->deskripsi))->values();
    }

    /** Metode pembelajaran = data program yang punya isian metode. */
    private function daftarMetode(): Collection
    {
        return ProgramSekolah::orderBy('id_program')->get()->filter(fn ($p) => filled($p->metode_pembelajaran))->values();
    }

    /** Tahun berdiri diambil dari baris pertama sejarah yang judulnya berupa tahun ("2009 | ..."). */
    private function tahunBerdiri(?ProfilSekolah $profil): ?string
    {
        return collect(ProfilSekolah::linimasa($profil?->sejarah))
            ->pluck('judul')
            ->first(fn ($judul) => preg_match('/^\d{4}$/', (string) $judul));
    }
}
