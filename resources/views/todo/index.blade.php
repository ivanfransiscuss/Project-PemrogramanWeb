@extends('layouts.app')

@section('content')
@include('partials.pkm-style')
<div class="pkm-tw">
<div class="mx-auto max-w-3xl space-y-6">
    <div>
        <h1 class="text-2xl font-bold">To-Do List PKM</h1>
        <p class="text-sm text-gray-500">
            Kelompok: {{ $kelompok->nama_kelompok }}
            &middot; Semua anggota kelompok melihat dan mengubah checklist yang sama.
        </p>
    </div>

    <div class="rounded-xl border bg-white p-5">
        <div class="mb-2 flex justify-between text-sm">
            <span>Progres kelengkapan proposal</span>
            <span><strong>{{ $selesai }}/{{ $total }}</strong> selesai ({{ $persen }}%)</span>
        </div>
        <div class="h-3 w-full rounded-full bg-gray-200">
            <div class="h-3 rounded-full bg-green-600" style="width: {{ $persen }}%"></div>
        </div>
    </div>

    <form method="POST" action="{{ route('todo.store') }}" class="flex flex-wrap gap-3 rounded-xl border bg-white p-5">
        @csrf
        <div class="min-w-56 flex-1">
            <input type="text" name="judul_tugas" value="{{ old('judul_tugas') }}"
                   placeholder="Tambah tugas baru..." class="w-full rounded-lg border px-3 py-2">
            @error('judul_tugas') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <input type="date" name="tenggat_waktu" value="{{ old('tenggat_waktu') }}" class="rounded-lg border px-3 py-2">
        <button type="submit" class="rounded-lg bg-orange-600 px-4 py-2 text-white">Tambah</button>
    </form>

    @foreach ($perKategori as $kategori => $items)
        <section class="space-y-2">
            <div class="flex items-center justify-between">
                <h2 class="font-semibold">{{ $kategori }}</h2>
                <span class="text-xs text-gray-500">{{ $items->where('is_selesai', true)->count() }}/{{ $items->count() }}</span>
            </div>

            <ul class="space-y-2">
                @foreach ($items as $todo)
                    @php
                        $terlambat = ! $todo->is_selesai && $todo->tenggat_waktu && $todo->tenggat_waktu->lt(today());
                        $bisaDihapus = $todo->kategori === null || $todo->kategori === 'Tugas tambahan';
                    @endphp
                    <li class="rounded-xl border bg-white p-3">
                        <div class="flex items-start justify-between gap-3">
                            <form method="POST" action="{{ route('todo.status', $todo) }}" class="flex items-start gap-3">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="is_selesai" value="{{ $todo->is_selesai ? 0 : 1 }}">
                                <button type="submit"
                                        class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded border {{ $todo->is_selesai ? 'bg-green-600 text-white' : 'bg-white' }}">
                                    @if ($todo->is_selesai) &#10003; @endif
                                </button>
                                <div>
                                    <p class="text-sm {{ $todo->is_selesai ? 'text-gray-400 line-through' : '' }}">{{ $todo->judul_tugas }}</p>
                                    @if ($todo->tenggat_waktu)
                                        <p class="text-xs {{ $terlambat ? 'font-semibold text-red-600' : 'text-gray-500' }}">
                                            Tenggat: {{ $todo->tenggat_waktu->format('d/m/Y') }}
                                            @if ($terlambat) (terlambat) @endif
                                        </p>
                                    @endif
                                </div>
                            </form>

                            @if ($bisaDihapus)
                                <form method="POST" action="{{ route('todo.destroy', $todo) }}"
                                      onsubmit="return confirm('Hapus tugas ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="rounded-lg border border-red-300 bg-white px-3 py-1 text-xs font-medium text-red-600 hover:bg-red-50">Hapus</button>
                                </form>
                            @else
                                <span class="rounded bg-gray-100 px-2 py-0.5 text-xs text-gray-500">Bawaan</span>
                            @endif
                        </div>

                        <details class="mt-2">
                            <summary class="cursor-pointer text-xs text-gray-500">Edit</summary>
                            <form method="POST" action="{{ route('todo.update', $todo) }}" class="mt-2 flex flex-wrap gap-2">
                                @csrf
                                @method('PUT')
                                <input type="text" name="judul_tugas" value="{{ $todo->judul_tugas }}"
                                       class="min-w-48 flex-1 rounded-lg border px-3 py-1 text-sm">
                                <input type="date" name="tenggat_waktu" value="{{ $todo->tenggat_waktu?->format('Y-m-d') }}"
                                       class="rounded-lg border px-3 py-1 text-sm">
                                <button type="submit" class="rounded-lg bg-gray-800 px-3 py-1 text-sm text-white">Simpan</button>
                            </form>
                        </details>
                    </li>
                @endforeach
            </ul>
        </section>
    @endforeach
</div>
</div>
@endsection
