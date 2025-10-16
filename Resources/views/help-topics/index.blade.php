
@extends('corporate::layouts.master')

@section('content')

    @include('corporate::partials.common-components.hero-section',['heading1' => 'The core of TextBehind is based on',
        'heading2' => 'customer service & compassion. Let us help.',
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
    <div class="container gutter-b">
        <div class="row">
            <div class="col-md-8">
                <div class="card corporate-card gutter-b">
                    <div class="card-body">
                        <h2 class="mb-4 text-txb-orange">
                            Help Center
                        </h2>
                        <div class="card p-4 bg-txb-yellow mb-4">
                            <p class="font-weight-bolder">
                                IMPORTANT NOTE:
                            </p>
                            <p class="mb-0">
                                If you are a family/friend of an incarcerated individual or a correctional officer, please go to the applicable <a href="#" class="font-weight-bolder text-primary">service website</a>.
                            </p>
                        </div>
                        <p class="font-weight-bolder">
                            These help topics are specific to TextBehind Corporate website intended for correctional facility clients, and business inquiries.
                        </p>
                        <div id="help-topics-wrapper">
                            <div id="help-topic-category-section" style="display: none">
                                <div class="d-flex flex-row align-items-center gutter-b">
                                    <input type="search" name="search" value="" id="search" class="form-control form-control-solid mr-3" placeholder="Type in your keywords to search help topics..">
                                    <svg width="43" height="43" viewBox="0 0 43 43" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M0 7.14273C0 5.24836 0.752549 3.43158 2.09209 2.09206C3.43164 0.752535 5.24845 0 7.14285 0H32.8571C34.7515 0 36.5683 0.752535 37.9079 2.09206C39.2474 3.43158 40 5.24836 40 7.14273V27.1424C40.0048 24.1999 38.9958 21.3455 37.1428 19.0597V7.14273C37.1428 6.00611 36.6913 4.91604 35.8876 4.11232C35.0839 3.30861 33.9938 2.85709 32.8571 2.85709H7.14285C6.00621 2.85709 4.91612 3.30861 4.1124 4.11232C3.30867 4.91604 2.85714 6.00611 2.85714 7.14273V32.8566C2.85714 33.9932 3.30867 35.0832 4.1124 35.887C4.91612 36.6907 6.00621 37.1422 7.14285 37.1422H19.06C21.2686 38.9279 24.08 39.9993 27.1428 39.9993H7.14285C5.24845 39.9993 3.43164 39.2467 2.09209 37.9072C0.752549 36.5677 0 34.7509 0 32.8566V7.14273Z" fill="#0BB783"/>
                                        <path d="M8.59961 10.033C8.59961 9.6529 8.75062 9.28834 9.01942 9.01954C9.28823 8.75074 9.6528 8.59973 10.0329 8.59973C10.4131 8.59973 10.7777 8.75074 11.0465 9.01954C11.3153 9.28834 11.4663 9.6529 11.4663 10.033V30.0994C11.4663 30.4795 11.3153 30.8441 11.0465 31.1129C10.7777 31.3817 10.4131 31.5327 10.0329 31.5327C9.6528 31.5327 9.28823 31.3817 9.01942 31.1129C8.75062 30.8441 8.59961 30.4795 8.59961 30.0994V10.033Z" fill="#0BB783"/>
                                        <path d="M37.2679 27.2328C37.2679 29.4859 36.5226 31.5671 35.2698 33.2412L42.5798 40.5511C42.849 40.8199 43.0003 41.1845 43.0006 41.5649C43.0009 41.9452 42.85 42.3101 42.5813 42.5792C42.3125 42.8484 41.9478 42.9997 41.5675 43C41.1871 43.0003 40.8222 42.8494 40.5531 42.5807L33.2431 35.2708C31.4336 36.6239 29.2203 37.3266 26.9617 37.2651C24.703 37.2037 22.5313 36.3817 20.798 34.9322C19.0647 33.4828 17.8715 31.4907 17.4114 29.2786C16.9513 27.0665 17.2514 24.7639 18.263 22.7436C19.2746 20.7233 20.9386 19.1035 22.9854 18.1467C25.0323 17.1898 27.3422 16.9518 29.5411 17.4712C31.7401 17.9906 33.6993 19.2371 35.1017 21.0087C36.504 22.7803 37.2672 24.9734 37.2679 27.2328ZM34.4012 27.2328C34.4012 25.3321 33.6462 23.5093 32.3022 22.1653C30.9581 20.8213 29.1353 20.0662 27.2345 20.0662C25.3338 20.0662 23.5109 20.8213 22.1669 22.1653C20.8229 23.5093 20.0679 25.3321 20.0679 27.2328C20.0679 29.1335 20.8229 30.9563 22.1669 32.3003C23.5109 33.6443 25.3338 34.3993 27.2345 34.3993C29.1353 34.3993 30.9581 33.6443 32.3022 32.3003C33.6462 30.9563 34.4012 29.1335 34.4012 27.2328Z" fill="#F04E23"/>
                                    </svg>
                                </div>
                                <div class="row" id="help-topic-categories-container"></div>
                            </div>
                            <div id="help-topic-detail-section" style="display: none">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                @include('corporate::partials.common-components.link-sidebar')
            </div>
        </div>
    </div>

@endsection

@push('scripts')


    <script>

        // Help topics js from corporate
        let helpTopicsWrapper = $('#help-topics-wrapper');

        let helpTopicCategorySection = $('#help-topic-category-section');
        let helpTopicCategoryContainer = $('#help-topic-categories-container');

        let helpTopicDetailSection = $('#help-topic-detail-section');

        $(document).ready(function(){
            loadHelpTopics();
            initSearch();

        });

        function loadHelpTopics()
        {
            $.ajax({
                url: '{{ route('corporate.help-center.help-topics.search') }}',
                method: 'GET',
                data: {
                    'search': $('#search').val().trim()
                },
                success: function (data)
                {
                    helpTopicCategoryContainer.empty();
                    if(data.help_topic_categories.length == 0)
                        helpTopicCategoryContainer.append(
                            "<div class='col-12'><h4 class='label label-inline label-danger'>No help topics found.</h4></div>"
                        );
                    else
                        $.each(data.help_topic_categories, function(key, value){
                            helpTopicCategoryContainer.append(value);
                        });

                    helpTopicCategorySection.fadeIn('fast');
                }
            });
        }

        function showHelpTopicDetail(helpTopic)
        {
            let detailURL = $(helpTopic).data('detail-url');
            $.ajax({
                url: detailURL,
                method: 'GET',
                success: function (data)
                {
                    helpTopicDetailSection.empty();
                    helpTopicDetailSection.html(data.help_topic);
                    helpTopicCategorySection.fadeOut('fast');
                    helpTopicDetailSection.fadeIn(300);
                }
            });
        }

        function showHelpTopicCategorySection()
        {
            helpTopicDetailSection.fadeOut('fast');
            helpTopicCategorySection.fadeIn(300);
        }

        function initSearch()
        {
            $('#search').on('input', delay(function(event){
                loadHelpTopics();
            }, 500));
        }
    </script>

@endpush
