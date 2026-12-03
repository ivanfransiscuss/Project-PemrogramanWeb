@extends('layouts.app')

@section('title', 'FAQ - PKM Center FIK UPNVJ')

@section('content')
<div class="page-header">
    <div>
        <h1>Pertanyaan yang Sering Diajukan (FAQ)</h1>
        <p class="page-subtitle">Panduan singkat mengenai alur penggunaan portal PKM Center FIK UPNVJ.</p>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2 class="card-title">Daftar Pertanyaan Umum</h2>
        <span class="badge badge-hijau">{{ count($daftarFaq) }} Topik</span>
    </div>

    <div class="card-body">
        <div class="faq-list">
            @foreach ($daftarFaq as $index => $item)
                <div class="faq-item {{ $index === 0 ? 'terbuka' : '' }}">
                    <button
                        type="button"
                        class="faq-question"
                        aria-expanded="{{ $index === 0 ? 'true' : 'false' }}"
                    >
                        <span>{{ $index + 1 }}. {{ $item['pertanyaan'] }}</span>
                        <span class="faq-indicator" aria-hidden="true">{{ $index === 0 ? '-' : '+' }}</span>
                    </button>
                    <div class="faq-answer">
                        <p>{{ $item['jawaban'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
