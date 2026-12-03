<?php

namespace App\Http\Controllers;

use App\Models\RepositoriPkm;
use App\Support\PkmData;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class RepositoriController extends Controller
{
    public function index(Request $request)
    {
        $query = RepositoriPkm::with('uploader');

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->string('kategori'));
        }

        if ($request->filled('skema_pkm')) {
            $query->where('skema_pkm', $request->string('skema_pkm'));
        }

        if ($request->filled('cari')) {
            $kataKunci = $request->string('cari')->trim();
            $query->where(function ($q) use ($kataKunci) {
                $q->where('judul', 'like', '%' . $kataKunci . '%')
                    ->orWhere('deskripsi', 'like', '%' . $kataKunci . '%');
            });
        }

        $daftarRepositori = $query->latest()->paginate(10)->withQueryString();

        $sedangEdit = null;
        if ($request->filled('edit')) {
            $calonEdit = RepositoriPkm::find($request->integer('edit'));
            if ($calonEdit) {
                abort_unless($this->bolehKelola($calonEdit), 403, 'Anda tidak berhak mengubah dokumen ini.');
                $sedangEdit = $calonEdit;
            }
        }

        return view('repositori.index', [
            'daftarRepositori' => $daftarRepositori,
            'daftarSkema' => PkmData::SKEMA,
            'sedangEdit' => $sedangEdit,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate(
            [
                'judul' => ['required', 'string', 'max:200'],
                'kategori' => ['required', Rule::in(['template', 'contoh_proposal'])],
                'skema_pkm' => ['required', Rule::in(PkmData::kodeSkema())],
                'tahun' => ['nullable', 'integer', 'min:2015', 'max:2030'],
                'deskripsi' => ['nullable', 'string', 'max:1000'],
                'berkas' => ['required', 'file', 'mimes:pdf,doc,docx', 'max:2048'],
            ],
            [
                'judul.required' => 'Judul dokumen wajib diisi.',
                'judul.max' => 'Judul maksimal 200 karakter.',
                'kategori.required' => 'Kategori wajib dipilih.',
                'kategori.in' => 'Kategori tidak valid.',
                'skema_pkm.required' => 'Skema PKM wajib dipilih.',
                'skema_pkm.in' => 'Skema PKM tidak valid.',
                'tahun.integer' => 'Tahun harus berupa angka.',
                'berkas.required' => 'Berkas template atau proposal wajib diunggah.',
                'berkas.mimes' => 'Format berkas harus PDF, DOC, atau DOCX.',
                'berkas.max' => 'Ukuran berkas maksimal 2 MB.',
            ]
        );

        abort_if(
            $data['kategori'] === 'template' && Auth::user()->role !== 'dosen',
            403,
            'Hanya dosen yang dapat mengunggah template resmi.'
        );

        $path = $request->file('berkas')->store('repositori', 'public');

        RepositoriPkm::create([
            'judul' => $data['judul'],
            'kategori' => $data['kategori'],
            'skema_pkm' => $data['skema_pkm'],
            'tahun' => $data['tahun'] ?? null,
            'deskripsi' => $data['deskripsi'] ?? null,
            'file_path' => $path,
            'uploaded_by' => Auth::id(),
        ]);

        return redirect()->route('repositori.index')
            ->with('sukses', 'Dokumen repositori berhasil ditambahkan.');
    }

    public function update(Request $request, RepositoriPkm $repositori)
    {
        abort_unless($this->bolehKelola($repositori), 403, 'Anda tidak berhak mengubah dokumen ini.');

        $data = $request->validate(
            [
                'judul' => ['required', 'string', 'max:200'],
                'kategori' => ['required', Rule::in(['template', 'contoh_proposal'])],
                'skema_pkm' => ['required', Rule::in(PkmData::kodeSkema())],
                'tahun' => ['nullable', 'integer', 'min:2015', 'max:2030'],
                'deskripsi' => ['nullable', 'string', 'max:1000'],
                'berkas' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:2048'],
            ],
            [
                'judul.required' => 'Judul dokumen wajib diisi.',
                'berkas.mimes' => 'Format berkas harus PDF, DOC, atau DOCX.',
                'berkas.max' => 'Ukuran berkas maksimal 2 MB.',
            ]
        );

        abort_if(
            $data['kategori'] === 'template' && Auth::user()->role !== 'dosen',
            403,
            'Hanya dosen yang dapat mengelola kategori template resmi.'
        );

        $path = $repositori->file_path;
        if ($request->hasFile('berkas')) {
            if ($path && Storage::disk('public')->exists($path)) {
                Storage::disk('public')->delete($path);
            }
            $path = $request->file('berkas')->store('repositori', 'public');
        }

        $repositori->update([
            'judul' => $data['judul'],
            'kategori' => $data['kategori'],
            'skema_pkm' => $data['skema_pkm'],
            'tahun' => $data['tahun'] ?? null,
            'deskripsi' => $data['deskripsi'] ?? null,
            'file_path' => $path,
        ]);

        return redirect()->route('repositori.index')
            ->with('sukses', 'Dokumen repositori berhasil diperbarui.');
    }

    public function download(RepositoriPkm $repositori)
    {
        if (! $repositori->file_path || ! Storage::disk('public')->exists($repositori->file_path)) {
            return back()->with('error', 'Berkas tidak ditemukan di penyimpanan.');
        }

        $ekstensi = pathinfo($repositori->file_path, PATHINFO_EXTENSION);
        $namaUnduh = Str::slug($repositori->judul) . ($ekstensi ? '.' . $ekstensi : '');

        return Storage::disk('public')->download($repositori->file_path, $namaUnduh);
    }

    public function destroy(RepositoriPkm $repositori)
    {
        abort_unless($this->bolehKelola($repositori), 403, 'Anda tidak berhak menghapus dokumen ini.');

        if ($repositori->file_path && Storage::disk('public')->exists($repositori->file_path)) {
            Storage::disk('public')->delete($repositori->file_path);
        }

        $repositori->delete();

        return redirect()->route('repositori.index')
            ->with('sukses', 'Dokumen repositori berhasil dihapus.');
    }

    protected function bolehKelola(RepositoriPkm $repositori): bool
    {
        $user = Auth::user();

        return $user && ($repositori->uploaded_by === $user->id || $user->role === 'dosen');
    }
}