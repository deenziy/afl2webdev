<x-template>
    <div class="container">
        <div class="mb-3 text-end">
            <a href="{{ route('article.edit', ['id' => $article->id]) }}" class="btn btn-info">Ubah</a>
            <button type="button" class="btn btn-danger" data-bs-toggle="modal"
                data-bs-target="#deleteModal">Hapus</button>
            <a href="{{ route('article.list') }}" class="btn btn-secondary">Kembali</a>
        </div>

        <h1>{{ $article->title }}</h1>
        <h5 class="mb-2 text-body-secondary">{{ $article->updated_at }}</h5>
        <p>
            {{ $article->content }}
        </p>

        <div class="accordion mt-5" id="accordionComment">
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse"
                        data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                        {{ $article->comment_count }} Komentar
                    </button>
                </h2>
                <div id="collapseOne" class="accordion-collapse collapse show"
                    data-bs-parent="#accordionComment">
                    <div class="accordion-body" id="comment">
                        @foreach ($article->comments as $comment)
                            <div class="mb-3">
                                <x-article-comment :comment="$comment" />

                                <div class="mt-1 ms-5 d-flex gap-2 align-items-center">
                                    {{-- TUGAS 4: Tampilkan tanggal perubahan jika komentar sudah diubah --}}
                                    @if ($comment->updated_at != $comment->created_at)
                                        <small class="text-muted fst-italic">
                                            diubah {{ Date::parse($comment->updated_at)->locale('id')->diffForHumans() }}
                                        </small>
                                    @endif

                                    {{-- TUGAS 3: Tombol hapus komentar --}}
                                    <form method="POST"
                                        action="{{ route('article.comment.delete', ['id' => $comment->id]) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="btn btn-sm btn-danger">Hapus</button>
                                    </form>

                                    {{-- TUGAS 4: Form ubah komentar --}}
                                    <form method="POST"
                                        action="{{ route('article.comment.edit', ['id' => $comment->id]) }}"
                                        class="d-flex gap-2 flex-grow-1">
                                        @csrf
                                        <input type="text" name="comment"
                                            class="form-control form-control-sm"
                                            value="{{ $comment->content }}">
                                        <button type="submit"
                                            class="btn btn-sm btn-warning">Ubah</button>
                                    </form>
                                </div>
                            </div>
                        @endforeach

                        {{-- Form tambah komentar baru --}}
                        <form method="post"
                            action="{{ route('article.comment', ['id' => $article->id]) }}">
                            @csrf
                            <x-form.group for="comment" label="Tinggalkan komentar Anda">
                                <textarea class="form-control" name="comment" id="comment"></textarea>
                            </x-form.group>
                            <button type="submit" class="btn btn-primary">Kirim</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModal"
            aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header text-bg-danger">
                        <h1 class="modal-title fs-5">Hapus artikel</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        Apakah Anda yakin akan menghapus artikel?
                    </div>
                    <div class="modal-footer">
                        <form method="post"
                            action="{{ route('article.delete', ['id' => $article->id]) }}">
                            @csrf
                            <button type="button" class="btn btn-secondary"
                                data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary">Hapus</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-template>
