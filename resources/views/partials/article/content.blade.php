<div class="position-relative mb-3">

    <div class="bg-white border-top-0 p-4">
        
        {{-- Category & Date --}}
        <div class="mb-3">
            <a class="badge badge-primary text-uppercase font-weight-semi-bold p-2 mr-2">
               {{-- href="{{ route('category.show', $article->category->slug) }}">
                {{ $article->category->name }} --}}
            </a>

            <a class="text-body" href="#">
                {{-- {{ $article->created_at->format('M d, Y') }} --}}
            </a>
        </div>

        {{-- Title --}}
        <h1 class="mb-3 text-secondary text-uppercase font-weight-bold">
            {{ $article->title }}
        </h1>

        {{-- Excerpt --}}
        <p>{{ $article->excerpt }}</p>

        {{-- Full Content (rich text allowed) --}}
        <div class="article-content">
            {!! $article->content !!}
        </div>

    </div>

    {{-- Author / Views / Comments --}}
    <div class="d-flex justify-content-between bg-white border border-top-0 p-4">
        <div class="d-flex align-items-center">
            <img class="rounded-circle mr-2" 
                 src="{{ asset('img/user.jpg') }}" 
                 width="25" height="25" alt="">
            <span>{{ $article->author_name }}</span>
        </div>

        <div class="d-flex align-items-center">
            <span class="ml-3"><i class="far fa-eye mr-2"></i>{{ $article->views }}</span>
            <span class="ml-3"><i class="far fa-comment mr-2"></i>{{ $article->comments->count() }}</span>
        </div>
    </div>

</div>
