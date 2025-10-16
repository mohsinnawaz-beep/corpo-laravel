@extends('corporate::layouts.master')
@section('title')
    News
@endsection
@push('styles')
    <style>
        .symbol{
            margin-top: 4px;
        }
        .header{
            z-index: 12;
        }
        .news-detail {
            overflow: hidden; /* Clearfix for floated content */
        }
        .news-thumbnail {
            float: left;
            margin: 0 15px 15px 0; /* Spacing around the image */
            border-radius: 9px;
            max-height: 400px;
            object-fit: contain;
            max-width: 50%; /* Adjust width as needed */
        }

        .description {
            text-align: justify; /* Optional for cleaner text wrapping */
        }
        .description ul li{
            list-style: inside;
        }
        h1, p {
            margin: 0 0 10px 0; /* Consistent spacing between elements */
        }

        .btn {
            clear: both; /* Ensure button is below content */
            display: inline-block;
            margin-top: 15px;
        }
    </style>
@endpush
@section('content')
    @include('corporate::partials.common-components.hero-section',
    ['heading1' => 'TextBehind News',
    'heading2' => $news->title,
    'Guide'=> '<h4 class="font-weight-bolder text-uppercase mb-0">The proof is in the data:</h4>',
        'ResultHeadStyle' => '
            .result-head-1 .result-container {
                clip-path: polygon(100% 0, 100% 100%, 70.4% 100%, 119.3% 95%, 89% 102%, 51% 100%, 0 100%, 0% 70%, 0% 35%, 0 0);
                border-radius: 40px 10px 10px 10px !important;
            }
            @media (min-width: 1440px) and (max-width: 1680px) {
                .result-head-1 .result-container {
                    clip-path: polygon(0 0, 61% 0, 67% 58%, 72.5% 102%, 0 100%, 0 50%);
                }
            }
            @media (min-width: 1681px) and (max-width: 1920px) {
                .result-head-1 .result-container {
                    clip-path: polygon(0 0, 70% 0, 79% 61%, 85% 102%, 0 100%, 0 50%);
                }
            }
            @media (min-width: 1921px) and (max-width: 2560px) {
                .result-head-1 .result-container {
                    clip-path: polygon(0 0, 63% 0, 73% 68%, 78% 102%, 0 100%, 0 50%);
                }
            }
        '])

    <div class="container">
        @include('corporate::partials.cms-banner', ['key' => 'news_banner'])
        <div class="row">
            <div class="col-md-12">
                <div class="card corporate-card">
                    <div class="card-body">
                        <div class="mb-5">
                            <a class="btn btn-outline-primary font-weight-bolder border-bottom-left-round" href="{{ route('corporate.news.index')}}">
                                <i class="fa fa-chevron-left"></i>
                                Back
                            </a>
                        </div>
                        <div class="news-detail">
                            @if ($news->filename)
                                <img src="{{ getStorageUrl($news->filename) }}" alt="Logo" class="news-thumbnail float-left">
                            @else
                                <img src="{{ getStorageUrl('images/news-thumbnail-dark.jpg') }}" alt="Logo" class="news-thumbnail float-left">
                            @endif
                            <h1 class="text-txb-orange font-weight-boldest mb-0">
                                {{ $news->title }}
                            </h1>
                            <p class="mb-5">
                                Posted on: {{$news->created_at->format('F d, Y')}}
                            </p>
                            <div class="description">
                                {!! $news->content !!}
                            </div>
                            @if ($news->hasReferenceLink())
                                <a href="{{$news->reference_link}}" target="_blank" class="btn btn-success border-bottom-left-round bg-txb-green mt-3">
                                    Continue Reading on the Source Platform
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
