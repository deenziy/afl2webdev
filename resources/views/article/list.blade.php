<x-template>
    <div class="container">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if ($articles->count() < 10)
            <a class="btn btn-success" href="{{ route('article.create') }}">Tambah artikel</a>
        @endif

        {{-- TUGAS 2: Form pencarian artikel berdasarkan judul atau isi konten --}}
        <form method="GET" action="{{ route('article.list') }}" class="mb-3 mt-3">
            <div class="input-group">
                <input type="text" name="search" class="form-control"
                    placeholder="Cari artikel..." value="{{ $search ?? '' }}">
                {{-- Pertahankan nilai sort saat melakukan pencarian --}}
                <input type="hidden" name="sort" value="{{ $sort ?? 'asc' }}">
                <button type="submit" class="btn btn-primary">Cari</button>
            </div>
        </form>

        {{-- TUGAS 5: Tombol urutkan A-Z dan Z-A --}}
        <div class="mb-3 d-flex gap-2">
            <a href="{{ route('article.list', ['search' => $search ?? '', 'sort' => 'asc']) }}"
                class="btn btn-sm {{ ($sort ?? 'asc') === 'asc' ? 'btn-secondary' : 'btn-outline-secondary' }}">
                A-Z
            </a>
            <a href="{{ route('article.list', ['search' => $search ?? '', 'sort' => 'desc']) }}"
                class="btn btn-sm {{ ($sort ?? 'asc') === 'desc' ? 'btn-secondary' : 'btn-outline-secondary' }}">
                Z-A
            </a>
        </div>

        @foreach ($articles as $article)
            <div class="card mt-3">
                <div class="card-body">
                    <a href="{{ route('article.single', ['slug' => $article->slug]) }}">
                        <h5 class="card-title">{{ $article->title }}</h5>
                    </a>
                    <h6 class="card-subtitle mb-2 text-body-secondary">{{ $article->updated_at }}</h6>
                    <p class="card-text">
                        {{ $article->content }}
                    </p>
                    <div class="badge text-bg-light mb-3">
                        {{ $article->category->name }}
                    </div>
                    <div class="mt-3">
                        @if ($article->comment_count > 0)
                            <div class="mb-2 text-muted">Komentar terakhir</div>
                            <x-article-comment :comment="$article->comments()->latest()->first()" />
                        @endif
                        <a href="{{ route('article.single', ['slug' => $article->slug]) }}#comment">
                            Lihat {{ $article->comment_count }} komentar
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</x-template>
