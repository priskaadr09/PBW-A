@extends('layouts.main')

@section('container')
    <article class="bg-white p-6 rounded-lg shadow-md mb-6">
        <h1 class="text-3xl font-bold mb-4">{{ $news->judul }}</h1>
        <p class="text-gray-600 mb-2">Oleh {{ $news->wartawan->nama }} | {{ $news->created_at->format('d M Y') }}</p>
        <div class="prose max-w-none">
            {{-- pake {!! !!} agar tag html tidak terender --}}
            {!! $news->isi !!}
        </div>
        <div class="card mt-5 shadow-sm border-0 rounded-4">
            <div class="card-header bg-light">
                <h5 class="fw-bold mb-0">💬 Komentar</h5>
            </div>
            <div class="card-body">
                @if ($news->komentar->isEmpty())
                    <p class="text-muted fst-italic">Belum ada komentar.</p>
                @else
                    @foreach ($news->komentar as $komentar)
                        <div class="border-bottom pb-3 mb-3">
                            <strong>{{ $komentar->nama }}</strong>
                            <p class="mb-1">{{ $komentar->isi }}</p>
                            <small class="text-muted">
                                {{ $komentar->created_at->diffForHumans() }}
                            </small>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>

        <!-- Form Tambah Komentar -->
        <div class="card mt-4 shadow-sm border-0 rounded-4">
            <div class="card-body">
                <h5 class="fw-bold mb-3">🖊️ Tambahkan Komentar</h5>
                <form action="{{ route('komentar.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="news_id" value="{{ $news->id }}">

                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama</label>
                        <input type="text" name="nama" class="form-control rounded-pill" placeholder="Masukkan nama Anda" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Komentar</label>
                        <textarea name="isi" rows="3" class="form-control rounded-3" placeholder="Tuliskan komentar Anda..." required></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary rounded-pill px-4">
                        <i class="bi bi-send me-1"></i> Kirim Komentar
                    </button>
                </form>
            </div>
        </div>
    </article>
    <a href="{{ route('news.index') }}" class="text-blue-600 hover:underline">← Kembali ke Daftar Berita</a>
@endsection
