{{-- Comment List --}}
<div class="mb-3">
    <div class="section-title mb-0">
        <h4 class="m-0 text-uppercase font-weight-bold">
            {{ $article->comments->count() }} Comments
        </h4>
    </div>

    <div class="bg-white border border-top-0 p-4">

        @forelse($article->comments as $comment)
            <div class="media mb-4">
                <img src="{{ asset('img/user.jpg') }}" class="img-fluid mr-3 mt-1" style="width: 45px;">
                <div class="media-body">
                    <h6>
                        <a class="text-secondary font-weight-bold" href="#">
                            {{ $comment->name }}
                        </a>
                        <small><i>{{ $comment->created_at->format('d M Y') }}</i></small>
                    </h6>

                    <p>{{ $comment->message }}</p>

                    <button class="btn btn-sm btn-outline-secondary">Reply</button>
                </div>
            </div>
        @empty
            <p class="text-muted">Belum ada komentar.</p>
        @endforelse

    </div>
</div>

{{-- Comment Form --}}
<div class="mb-3">
    <div class="section-title mb-0">
        <h4 class="m-0 text-uppercase font-weight-bold">Leave a comment</h4>
    </div>

    <div class="bg-white border border-top-0 p-4">
        <form action="{{ route('comment.store') }}" method="POST">
            @csrf
            <input type="hidden" name="article_id" value="{{ $article->id }}">

            <div class="form-row">
                <div class="col-sm-6">
                    <div class="form-group">
                        <label for="name">Name *</label>
                        <input type="text" class="form-control" id="name" name="name" required>
                    </div>
                </div>

                <div class="col-sm-6">
                    <div class="form-group">
                        <label for="email">Email *</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label for="message">Message *</label>
                <textarea id="message" cols="30" rows="5" class="form-control" name="message" required></textarea>
            </div>

            <div class="form-group mb-0">
                <input type="submit" value="Leave a comment" class="btn btn-primary font-weight-semi-bold py-2 px-3">
            </div>
        </form>

    </div>
</div>
