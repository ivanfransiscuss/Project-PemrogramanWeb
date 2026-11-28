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
}

