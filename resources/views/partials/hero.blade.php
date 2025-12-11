<section class="hero-slider">
    <div id="heroCarousel" class="carousel slide" data-ride="carousel" data-interval="4500">
        <div class="carousel-inner">

            {{-- Loop dari database --}}
            @foreach ($heroArticles as $index => $article)
                <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">

                    {{-- Background Image --}}
                    <img 
                        {{-- src="{{ asset('storage/' . $article->cover) }}"  --}}
                        src="{{ asset($article->cover) }}" 
                        class="d-block w-100 hero-img" 
                        alt="{{ $article->title }}"
                    >

                    {{-- Big Title (Left bottom) --}}
                    <h2 class="hero-giant">
                        {{ $article->title }}
                    </h2>

                    {{-- Right bottom panel --}}
                    <div class="hero-panel">
                        <div class="hero-panel-meta">

                            <div class="meta-top">
                                <a 
                                    class="badge badge-primary" 
                                    {{-- href="{{ route('category.show', $article->category->slug) }}" --}}
                                >
                                    {{-- {{ $article->category->name }} --}}
                                </a>

                                <span class="meta-date">01 January 2025
                                    {{-- {{ $article->created_at->format('M d, Y') }} --}}
                                </span>
                            </div>

                            <h3 class="hero-panel-title">
                                {{ $article->title }}
                            </h3>

                            <p class="hero-panel-desc">
                                {{ Str::limit(strip_tags($article->content), 120) }}
                            </p>

                            <a 
                                href="{{ route('article.show', $article->slug) }}" 
                                class="btn btn-primary btn-selebihnya"
                            >
                                Selengkapnya
                            </a>

                        </div>
                    </div>

                </div>
            @endforeach

        </div>

        {{-- Slider Controls --}}
        <a class="carousel-control-prev" href="#heroCarousel" role="button" data-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </a>

        <a class="carousel-control-next" href="#heroCarousel" role="button" data-slide="next">
            <span class="carousel-control-next-icon"></span>
        </a>

    </div>
</section>
