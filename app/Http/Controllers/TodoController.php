<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\MemilikiKelompok;
use App\Models\Todo;
use Illuminate\Http\Request;

class TodoController extends Controller
{
    use MemilikiKelompok;

    public function index()
    {
        $kelompok = $this->kelompokSaya();

        if (! $kelompok) {
            return redirect()->route('match.index')
                ->with('error', 'Buat atau gabung kelompok dulu untuk memakai To-Do List.');
        }

        $todos = $kelompok->todos()->orderBy('id')->get();

        $total = $todos->count();
        $selesai = $todos->where('is_selesai', true)->count();
        $persen = $total > 0 ? (int) round($selesai / $total * 100) : 0;
        $perKategori = $todos->groupBy(fn ($t) => $t->kategori ?: 'Tugas tambahan');

        return view('todo.index', compact('kelompok', 'perKategori', 'total', 'selesai', 'persen'));
    }

    public function store(Request $request)
    {
        $kelompok = $this->kelompokSaya();
        abort_unless($kelompok, 403);

        $data = $request->validate([
            'judul_tugas' => 'required|string|max:150',
            'tenggat_waktu' => 'nullable|date',
        ]);

        $kelompok->todos()->create([
            'judul_tugas' => $data['judul_tugas'],
            'kategori' => 'Tugas tambahan',
            'is_selesai' => false,
            'tenggat_waktu' => $data['tenggat_waktu'] ?? null,
        ]);

        return back()->with('sukses', 'Tugas ditambahkan.');
    }

    // Mengubah status centang (nilai tujuan dikirim eksplisit)
    public function status(Request $request, Todo $todo)
    {
        $this->otorisasi($todo);

        $request->validate(['is_selesai' => 'required|boolean']);

        $todo->update(['is_selesai' => $request->boolean('is_selesai')]);

        return back();
    }

    public function update(Request $request, Todo $todo)
    {
        $this->otorisasi($todo);

        $data = $request->validate([
            'judul_tugas' => 'required|string|max:150',
            'tenggat_waktu' => 'nullable|date',
        ]);

        $todo->update($data);

        return back()->with('sukses', 'Tugas diperbarui.');
    }

    public function destroy(Todo $todo)
    {
        $this->otorisasi($todo);

        if ($todo->kategori && $todo->kategori !== 'Tugas tambahan') {
            return back()->with('error', 'Item checklist bawaan tidak bisa dihapus.');
        }

        $todo->delete();

        return back()->with('sukses', 'Tugas dihapus.');
    }

    // Hanya anggota kelompok yang boleh mengubah to-do kelompoknya
    private function otorisasi(Todo $todo): void
    {
        $kelompok = $this->kelompokSaya();
        abort_unless($kelompok && $todo->kelompok_id === $kelompok->id, 403);
    }
}

