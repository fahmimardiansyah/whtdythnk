<section class="hero-slider">
    <div id="heroCarousel" class="carousel slide" data-ride="carousel" data-interval="4500">
        <div class="carousel-inner">

            {{-- Loop Hero Slider --}}
            @foreach ($heroSlides as $index => $slide)
                <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                    
                    {{-- Background Image --}}
                    <img 
                        src="{{ asset($slide['image']) }}" 
                        class="d-block w-100 hero-img" 
                        alt="Hero {{ $index + 1 }}"
                    >

                    {{-- Big Title (Left Bottom) --}}
                    <h2 class="hero-giant">
                        {{ $slide['big_title'] }}
                    </h2>

                    {{-- Right Bottom Panel --}}
                    <div class="hero-panel">
                        <div class="hero-panel-meta">

                            <div class="meta-top">
                                <a class="badge badge-primary" href="#">
                                    {{ $slide['category'] }}
                                </a>

                                <span class="meta-date">
                                    {{ $slide['date'] }}
                                </span>
                            </div>

                            <h3 class="hero-panel-title">
                                {{ $slide['title'] }}
                            </h3>

                            <p class="hero-panel-desc">
                                {{ $slide['desc'] }}
                            </p>

                            <a href="{{ $slide['link'] }}" class="btn btn-primary btn-selebihnya">
                                Selengkapnya
                            </a>

                        </div>
                    </div>

                </div>
            @endforeach

        </div>

        {{-- Slider Controls --}}
        <a class="carousel-control-prev" href="#heroCarousel" role="button" data-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        </a>

        <a class="carousel-control-next" href="#heroCarousel" role="button" data-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
        </a>

    </div>
</section>
