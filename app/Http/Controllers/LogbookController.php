<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\MemilikiKelompok;
use App\Models\Logbook;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class LogbookController extends Controller
{
    use MemilikiKelompok;

    public function index(Request $request)
    {
        $user = Auth::user();
        $kelompok = $user->role === 'mahasiswa' ? $this->kelompokSaya() : null;

        $query = Logbook::with(['kelompok', 'dosen']);

        if ($user->role === 'dosen') {
            $query->where(function ($q) use ($user) {
                $q->where('dosen_id', $user->id)
                    ->orWhereHas('kelompok', fn ($k) => $k->where('dosen_pembimbing_id', $user->id));
            });
        } elseif ($kelompok) {
            $query->where('kelompok_id', $kelompok->id);
        } else {
            // Mahasiswa belum masuk kelompok: kosongkan hasil tanpa error
            $query->whereRaw('1 = 0');
        }

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        $daftarLogbook = $query->orderByDesc('tanggal_bimbingan')
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $sedangEdit = null;
        if ($user->role === 'mahasiswa' && $kelompok && $request->filled('edit')) {
            $sedangEdit = Logbook::where('id', $request->integer('edit'))
                ->where('kelompok_id', $kelompok->id)
                ->first();
        }

        $sedangReview = null;
        if ($user->role === 'dosen' && $request->filled('review')) {
            $sedangReview = Logbook::with('kelompok')
                ->where('id', $request->integer('review'))
                ->where(function ($q) use ($user) {
                    $q->where('dosen_id', $user->id)
                        ->orWhereHas('kelompok', fn ($k) => $k->where('dosen_pembimbing_id', $user->id));
                })
                ->first();
        }

        return view('logbook.index', [
            'daftarLogbook' => $daftarLogbook,
            'kelompok' => $kelompok,
            'sedangEdit' => $sedangEdit,
            'sedangReview' => $sedangReview,
        ]);
    }

    public function create()
    {
        $this->pastikanMahasiswa();

        $kelompok = $this->kelompokSaya();
        if (! $kelompok) {
            return redirect()->route('logbook.index')
                ->with('error', 'Anda harus tergabung dalam kelompok terlebih dahulu sebelum mengisi logbook.');
        }

        $daftarDosen = User::where('role', 'dosen')->orderBy('name')->get();

        return view('logbook.create', [
            'kelompok' => $kelompok,
            'daftarDosen' => $daftarDosen,
        ]);
    }

    public function store(Request $request)
    {
        $this->pastikanMahasiswa();

        $kelompok = $this->kelompokSaya();
        if (! $kelompok) {
            return redirect()->route('logbook.index')
                ->with('error', 'Anda harus tergabung dalam kelompok terlebih dahulu.');
        }

        $data = $request->validate(
            [
                'tanggal_bimbingan' => ['required', 'date'],
                'topik_pembahasan' => ['required', 'string', 'max:200'],
                'catatan_mahasiswa' => ['required', 'string', 'max:2000'],
                'dosen_id' => ['nullable', 'exists:users,id'],
            ],
            [
                'tanggal_bimbingan.required' => 'Tanggal bimbingan wajib diisi.',
                'tanggal_bimbingan.date' => 'Format tanggal tidak valid.',
                'topik_pembahasan.required' => 'Topik pembahasan wajib diisi.',
                'topik_pembahasan.max' => 'Topik pembahasan maksimal 200 karakter.',
                'catatan_mahasiswa.required' => 'Catatan pertemuan wajib diisi.',
                'dosen_id.exists' => 'Dosen pembimbing tidak ditemukan.',
            ]
        );

        Logbook::create([
            'kelompok_id' => $kelompok->id,
            'dosen_id' => $data['dosen_id'] ?? $kelompok->dosen_pembimbing_id,
            'tanggal_bimbingan' => $data['tanggal_bimbingan'],
            'topik_pembahasan' => $data['topik_pembahasan'],
            'catatan_mahasiswa' => $data['catatan_mahasiswa'],
            'status' => 'menunggu_review',
        ]);

        return redirect()->route('logbook.index')
            ->with('sukses', 'Catatan logbook bimbingan berhasil ditambahkan.');
    }

    public function update(Request $request, Logbook $logbook)
    {
        $this->pastikanMahasiswa();

        $kelompok = $this->kelompokSaya();
        abort_unless($kelompok && $logbook->kelompok_id === $kelompok->id, 403);

        $data = $request->validate(
            [
                'tanggal_bimbingan' => ['required', 'date'],
                'topik_pembahasan' => ['required', 'string', 'max:200'],
                'catatan_mahasiswa' => ['required', 'string', 'max:2000'],
            ],
            [
                'tanggal_bimbingan.required' => 'Tanggal bimbingan wajib diisi.',
                'topik_pembahasan.required' => 'Topik pembahasan wajib diisi.',
                'catatan_mahasiswa.required' => 'Catatan pertemuan wajib diisi.',
            ]
        );

        $logbook->update($data);

        return redirect()->route('logbook.index')
            ->with('sukses', 'Catatan logbook berhasil diperbarui.');
    }

    public function review(Request $request, Logbook $logbook)
    {
        abort_unless($this->dosenBerhakReview($logbook), 403, 'Anda bukan dosen pembimbing untuk logbook kelompok ini.');

        $data = $request->validate(
            [
                'catatan_revisi_dosen' => ['required', 'string', 'max:2000'],
                'status' => ['required', Rule::in(['menunggu_review', 'revisi', 'disetujui'])],
                'file_revisi' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:2048'],
            ],
            [
                'catatan_revisi_dosen.required' => 'Catatan revisi dosen wajib diisi.',
                'status.required' => 'Status review wajib dipilih.',
                'status.in' => 'Status review tidak valid.',
                'file_revisi.mimes' => 'Format berkas revisi harus PDF, DOC, atau DOCX.',
                'file_revisi.max' => 'Ukuran berkas revisi maksimal 2 MB.',
            ]
        );

        $path = $logbook->file_revisi;
        if ($request->hasFile('file_revisi')) {
            if ($path && Storage::disk('public')->exists($path)) {
                Storage::disk('public')->delete($path);
            }
            $path = $request->file('file_revisi')->store('logbook_revisi', 'public');
        }

        $logbook->update([
            'dosen_id' => $logbook->dosen_id ?? Auth::id(),
            'catatan_revisi_dosen' => $data['catatan_revisi_dosen'],
            'status' => $data['status'],
            'file_revisi' => $path,
        ]);

        return redirect()->route('logbook.index')
            ->with('sukses', 'Revisi dan status logbook berhasil disimpan.');
    }

    public function download(Logbook $logbook)
    {
        $user = Auth::user();

        if ($user->role === 'dosen') {
            abort_unless($this->dosenBerhakReview($logbook), 403, 'Anda tidak berhak mengunduh berkas revisi ini.');
        } else {
            $kelompok = $this->kelompokSaya();
            abort_unless($kelompok && $logbook->kelompok_id === $kelompok->id, 403, 'Anda tidak berhak mengunduh berkas revisi kelompok lain.');
        }

        if (! $logbook->file_revisi || ! Storage::disk('public')->exists($logbook->file_revisi)) {
            return back()->with('error', 'Berkas revisi tidak ditemukan.');
        }

        $ekstensi = pathinfo($logbook->file_revisi, PATHINFO_EXTENSION);
        $namaUnduh = 'revisi-' . Str::slug($logbook->topik_pembahasan) . ($ekstensi ? '.' . $ekstensi : '');

        return Storage::disk('public')->download($logbook->file_revisi, $namaUnduh);
    }

    public function destroy(Logbook $logbook)
    {
        $this->pastikanMahasiswa();

        $kelompok = $this->kelompokSaya();
        abort_unless($kelompok && $logbook->kelompok_id === $kelompok->id, 403);

        if ($logbook->file_revisi && Storage::disk('public')->exists($logbook->file_revisi)) {
            Storage::disk('public')->delete($logbook->file_revisi);
        }

        $logbook->delete();

        return redirect()->route('logbook.index')
            ->with('sukses', 'Catatan logbook berhasil dihapus.');
    }

    protected function dosenBerhakReview(Logbook $logbook): bool
    {
        $user = Auth::user();
        if (! $user || $user->role !== 'dosen') {
            return false;
        }

        $logbook->loadMissing('kelompok');

        return $logbook->dosen_id === $user->id
            || $logbook->kelompok?->dosen_pembimbing_id === $user->id;
    }
}