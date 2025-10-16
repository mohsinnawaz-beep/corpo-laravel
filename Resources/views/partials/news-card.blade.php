<style>
    .card-image-wrapper {
        height: 210px; /* Fixed height for the image */
        overflow: hidden; /* Ensures the image doesn't exceed the wrapper */
    }

    .card-img-top {
        width: 100%; /* Makes the image take up the full width of the container */
        height: 100%; /* Ensures the image stretches to fill the 200px height */
        object-fit: cover; /* Ensures the image covers the area without shrinking or distorting */
        object-position: center; /* Centers the image within the container */
    }
    .card-title-text {
        height: 67px;
        overflow-y:hidden;
    }
    .news-link {
        color: #181C32;
    }

    .news-card:hover .news-link,
    .news-link:hover {
        color: #F04E23 !important;
    }
</style>

 <a href="{{ route('corporate.news.get.detail', ['id' => $newsInfo->id]) }}">
    <div class="card corporate-card card-stretch news-card {{ isset($noShadow) && $noShadow ? '' : 'shadow-lg' }}">
        <div class="card-image-wrapper  ribbon ribbon-right p-5">
            @if ($newsInfo->is_featured)
                <div class="ribbon-target bg-txb-orange" style="top: 10px; right: -2px;">Featured</div>
            @endif
            @if ($newsInfo->filename)
                <img src="{{ getStorageUrl($newsInfo->filename) }}" class="card-img-top" alt="News Image">
            @else
                <img src="{{ getStorageUrl('images/news-thumbnail-dark.jpg') }}" class="card-img-top" alt="Default Image">
            @endif
        </div>
        <div class="card-body">
            <a href="{{ route('corporate.news.get.detail', ['id' => $newsInfo->id]) }}" class="mb-3 news-link">
                <h4 class="card-title-text mb-3 news-title">{{ $newsInfo->title }}</h4>
            </a>
            <p class="mb-0">
                Posted on: {{ $newsInfo->created_at->format('F d, Y') }}
            </p>
        </div>
    </div>
 </a>
