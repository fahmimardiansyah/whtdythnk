<div class="hero-article-banner position-relative mb-5">
    
    {{-- Cover artikel (fallback jika kosong) --}}
<img class="hero-article-img"
     src="{{ $article->cover ? asset($article->cover) : asset('img/1.png') }}"
     alt="{{ $article->title }}">

    <div class="hero-article-overlay"></div>

    <div class="hero-article-title">
        <h1>{{ $article->title }}</h1>
    </div>

</div>
