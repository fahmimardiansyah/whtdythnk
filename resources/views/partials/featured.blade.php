<!-- Featured News Slider Start -->
<div class="container-fluid pt-5 mb-3">
    <div class="container">
        <div class="section-title">
            <h4 class="m-0 text-uppercase font-weight-bold">Featured News</h4>
        </div>

        <div class="owl-carousel news-carousel carousel-item-4 position-relative">

            @foreach($featuredArticles as $article)
                <div class="position-relative overflow-hidden" style="height: 300px;">
                    <img 
                        class="img-fluid h-100" 
                        {{-- src="{{ asset('storage/' . $article->cover) }}"  --}}
                        src="{{ asset($article->cover) }}" 
                        style="object-fit: cover;"
                    >
                    <div class="overlay">
                        <div class="mb-2">
                            <a class="text-white" href="{{ route('article.show', $article->slug) }}">
                                <small>01 Januari 2025
                                    {{-- {{ $article->created_at->format('M d, Y') }} --}}
                                </small>
                            </a>
                        </div>

                        <a 
                            class="h6 m-0 text-white text-uppercase font-weight-semi-bold" 
                            href="{{ route('article.show', $article->slug) }}"
                        >
                            {{ Str::limit($article->title, 50) }}
                        </a>
                    </div>
                </div>
            @endforeach

        </div>
    </div>
</div>
<!-- Featured News Slider End -->
