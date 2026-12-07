<?php

namespace App\Http\Controllers;

use App\Models\Fasilitas;
use App\Models\Kegiatan;
use App\Models\KontakLokasi;
use App\Models\ProfilSekolah;
use App\Models\ProgramSekolah;
use App\Models\TenagaPengajar;
use Illuminate\View\View;

// Halaman publik (company profile). Semua kontennya dibaca dari data yang dikelola admin.
class SiteController extends Controller
{
    public function home(): View
    {
        // Foto beranda (4 slider + 2 foto bagian profil): utamakan foto yang dipilih admin di menu Profil Sekolah.
        // Bila kosong, pakai foto Fasilitas / Galeri Kegiatan, lalu foto bawaan website.
        $profil = ProfilSekolah::aktif();
        $dariProfil = fn (string $kolom) => $profil?->fotoBerandaUrl($kolom);
        $fotoFasilitas = Fasilitas::orderBy('id_fasilitas')->get()->map->fotoUrl()->filter()->values();
        $fotoKegiatan = Kegiatan::query()->orderByDesc('tanggal')->orderByDesc('id')->get()->map->fotoUrl()->filter()->values();
        $bawaan = fn (string $file) => asset('assets/'.$file);

        $fotoBeranda = [
            'slide1' => $dariProfil('foto_slide_1') ?? $fotoFasilitas->get(0) ?? $bawaan('foto-3.jpg'),
            'slide2' => $dariProfil('foto_slide_2') ?? $fotoKegiatan->get(0) ?? $bawaan('foto-6.jpg'),
            'slide3' => $dariProfil('foto_slide_3') ?? $fotoKegiatan->get(1) ?? $fotoFasilitas->get(1) ?? $bawaan('foto-4.jpg'),
            'slide4' => $dariProfil('foto_slide_4') ?? $fotoKegiatan->get(2) ?? $bawaan('foto-1.jpg'),
            'profil1' => $dariProfil('foto_profil_1') ?? $fotoFasilitas->get(1) ?? $bawaan('foto-4.jpg'),
            'profil2' => $dariProfil('foto_profil_2') ?? $fotoKegiatan->get(0) ?? $bawaan('foto-6.jpg'),
        ];

        return view('home', [
            'fotoBeranda' => $fotoBeranda,
            'profil' => $profil,
            'kelas' => ProgramSekolah::orderBy('id_program')->get()->filter(fn ($p) => filled($p->usia) || filled($p->deskripsi))->values(),
            'metode' => ProgramSekolah::orderBy('id_program')->get()->filter(fn ($p) => filled($p->metode_pembelajaran))->values(),
            'pengajar' => TenagaPengajar::orderBy('kelompok', 'desc')->orderBy('id_pengajar')->get(),
            'kontak' => KontakLokasi::query()->first(),
        ]);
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

        return view('fasilitas', compact('fasilitas'));
    }

    public function galeri(): View
    {
        $terbaru = Kegiatan::query()->orderByDesc('tanggal')->orderByDesc('id')->limit(6)->get();

        $semua = Kegiatan::query()->orderByDesc('tanggal')->orderByDesc('id')->paginate(9)->withQueryString();

        return view('galeri', compact('terbaru', 'semua'));
    }

    public function kegiatan(Kegiatan $kegiatan): View
    {
        $lainnya = Kegiatan::query()
            ->whereKeyNot($kegiatan->getKey())
            ->orderByDesc('tanggal')->orderByDesc('id')
            ->limit(3)->get();

        return view('galeri-detail', compact('kegiatan', 'lainnya'));
    }
}
