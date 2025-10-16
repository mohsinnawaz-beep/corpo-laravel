<style>
/* === Carousel Navigation Styling === */

/* Hover Effects */
.carousel-navigation a.btn:hover {
    opacity: 0.9;
}
</style>

<div class="card corporate-card">
    <div class="card-body">
        <div class="row">
            <!-- Section Heading -->
            <div class="col-md-12 d-flex justify-content-between align-items-center">
                <h2 class="font-weight-boldest text-txb-orange">In the News</h2>
            </div>

            <!-- Carousel Section -->
            <div class="col-md-12 position-relative mt-5">
                <div id="newsCarouselCaptions" class="carousel slide" data-ride="carousel">

                    <!-- Carousel Inner -->
                    <div class="carousel-inner">
                        @foreach($news->chunk(3) as $index => $chunk)
                            <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                                <div class="row">
                                    @foreach($chunk as $newsInfo)
                                        <div class="col-md-4">
                                            @include('corporate::partials.news-card', ['newsInfo' => $newsInfo, 'noShadow' => true])
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>

                    @if(count($news) > 3)
                        <!-- Navigation Controls -->
                        <div class="carousel-navigation text-center mt-5">
                            <a class="btn btn-icon nav-left mr-3" href="#newsCarouselCaptions" role="button" data-slide="prev">
                                <img src="{{getStorageUrl('images/corporate-images/svg/arrow-left.svg')}}" alt="" width="50">
                            </a>
                            <a class="btn btn-icon nav-right ml-3" href="#newsCarouselCaptions" role="button" data-slide="next">
                                <img src="{{getStorageUrl('images/corporate-images/svg/arrow-right.svg')}}" alt="" width="50">
                            </a>
                            <!-- Desktop Button -->
                            <a href="{{ route('corporate.news.index') }}"
                               class="btn btn-danger bg-txb-orange border-bottom-left-round px-6 position-absolute right-0 d-none d-md-inline-block">
                                Click Here to See All News Articles
                            </a>
                            <!-- Mobile Button -->
                            <a href="{{ route('corporate.news.index') }}"
                               class="btn btn-danger bg-txb-orange border-bottom-left-round px-6 d-sm-block d-md-none ml-6">
                                Click Here to See All News Articles
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
