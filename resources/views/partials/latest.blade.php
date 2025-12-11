<!-- News With Sidebar Start -->
<div class="container-fluid">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">

                <div class="row">
                    <div class="col-12">
                        <div class="section-title">
                            <h4 class="m-0 text-uppercase font-weight-bold">Latest News</h4>
                            <a class="text-secondary font-weight-medium text-decoration-none">View All</a>
                        </div>
                    </div>

                    {{-- 2 Artikel Pertama (besar) --}}
                    @foreach ($latestArticles->take(2) as $article)
                        <div class="col-lg-6">
                            <div class="position-relative mb-3">
                                <img class="img-fluid w-100"
                                    src="{{ asset($article->cover) }}"
                                    style="object-fit: cover;">
                                
                                <div class="bg-white border border-top-0 p-4">
                                    <div class="mb-2">
                                        <a class="badge badge-primary text-uppercase font-weight-semi-bold p-2 mr-2">
                                            {{-- href="{{ route('category.show', $article->category->slug) }}">{{ $article->category->name }} --}}
                                        </a>
                                        <a class="text-body" href="{{ route('article.show', $article->slug) }}">
                                            <small>01 January 2025
                                                {{-- {{ $article->created_at->format('M d, Y') }} --}}
                                            </small></a>
                                    </div>

                                    <a class="h4 d-block mb-3 text-secondary text-uppercase font-weight-bold"
                                        href="{{ route('article.show', $article->slug) }}">
                                        {{ Str::limit($article->title, 60) }}
                                    </a>

                                    <p class="m-0">
                                        {{ Str::limit($article->excerpt, 120) }}
                                    </p>
                                </div>

                                <div class="d-flex justify-content-between bg-white border border-top-0 p-4">
                                    <div class="d-flex align-items-center">
                                        <img class="rounded-circle mr-2" src="img/user.jpg" width="25" height="25">
                                        <small>{{ $article->author_name }}</small>
                                    </div>

                                    <div class="d-flex align-items-center">
                                        <small class="ml-3"><i class="far fa-eye mr-2"></i>{{ $article->views }}</small>
                                        <small class="ml-3"><i class="far fa-heart mr-2"></i>{{ $article->likes }}</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach

                    {{-- ADS --}}
                    <div class="col-lg-12 mb-3">
                        <a href="shopee.co.id"><img class="img-fluid w-100" src="img/ads-728x90.png" alt=""></a>
                    </div>

                    {{-- Artikel kecil berikutnya --}}
                    @foreach ($latestArticles->skip(2) as $article)
                        <div class="col-lg-6">
                            <div class="d-flex align-items-center bg-white mb-3" style="height: 110px;">
                                <img class="img-fluid" 
                                     src="{{ asset($article->cover) }}" 
                                     style="width:110px; height:110px; object-fit:cover">

                                <div class="w-100 h-100 px-3 d-flex flex-column justify-content-center border border-left-0">
                                    <div class="mb-2">
                                        <a class="badge badge-primary text-uppercase font-weight-semi-bold p-1 mr-2">
                                            {{-- href="{{ route('category.show', $article->category->slug) }}">{{ $article->category->name }} --}}
                                        </a>
                                        <a class="text-body" href="{{ route('article.show', $article->slug) }}">
                                            <small>
                                                {{-- {{ $article->created_at->format('M d, Y') }} --}}
                                            </small></a>
                                    </div>

                                    <a class="h6 m-0 text-secondary text-uppercase font-weight-bold"
                                        href=" {{ route('article.show', $article->slug) }}">
                                        {{ Str::limit($article->title, 60) }}
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach

                </div>
            </div>

            {{-- SIDEBAR WIDGET --}}
            <div class="col-lg-4">
                @include('partials.widget.follow')
                @include('partials.widget.advertisement')
                @include('partials.widget.tranding')
                @include('partials.widget.newsletter')
                @include('partials.widget.tags')
            </div>

        </div>
    </div>
</div>
<!-- News With Sidebar End -->
