@extends('corporate::layouts.master')
@section('styles')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/lightgallery/2.2.1/css/lightgallery.min.css" />
    @endsection
@section('content')

    @include('corporate::partials.common-components.hero-section',[
        'heading1' => "Credibility doesn't shout.",
        'heading2' => 'It shows up consistently and speaks for itself. ',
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
                .review-ribbon {
                        bottom: -16%;
                }
            }
            @media (max-width: 1025px) {
                .review-ribbon {
                    bottom: -15%;
                }
            }
            @media (min-width: 1025px) and (max-width: 1440px) {
                .review-ribbon {
                    bottom: -8.7%;
                }
            }
            @media (max-width: 768px) {
                .review-ribbon {
                    bottom: -17%;
                }
            }
        '])

    <div class="container gutter-b">
        <div class="row">
            <div class="col-md-8">
                <div class="card corporate-card gutter-b">
                    <div class="card-body">
                        <h2 class="text-txb-orange mb-0">
                           TextBehind measures its credibility in ways
                        </h2>
                        <h2 class="mb-4 text-txb-orange">
                             others may not measure up
                        </h2>
                        <p class="font-weight-bolder">
                            Core Values:
                        </p>
                        <ul class="text-txb-green">
                            <li>
                                Excellence in client support and customer service
                            </li>
                            <li>
                                Solution oriented mindset and team work
                            </li>
                            <li>
                                Open and honest communication
                            </li>
                            <li>
                                Education over sales objectives
                            </li>
                            <li>
                                Encouraging partnerships and lasting relationships
                            </li>
                        </ul>

                        <p>
                            Whether you’re just curious or intend to work with TextBehind on any level as a client, reseller, team member or an inventor, you can always expect super quick communication, factual data, and respect.
                        </p>

                        <p>
                            We are family people and treat everyone as such. Sure, as a business, making money is a goal but it not THE GOAL. Our focus is our work product, our service and our promise to deliver. If we can do that, money will follow as it always has. We all win.
                        </p>

                        <p>
                            Therefore, we want YOU to enjoy partnering with us, and tell others with pride that you chose TextBehind as Your Partner in safety and growth.
                        </p>
                    </div>
                </div>
                <div class="card corporate-card gutter-b">
                    <div class="card-body">
                        <h2 class="text-txb-orange mb-4">
                           Trust and Growth
                        </h2>
                        <p class="font-weight-bolder">
                           Premise
                        </p>

                        <p>
                            Since our inception at  TextBehind, at the end of practically every presentation, they said “its too good to be true”. Funny enough, some also failed to overcome their own preconceived notions and did not work with us simply based on that assumption despite all data.
                        </p>
                        <p>
                            The consistency and discipline has its rewards and that evident by our exponential growth since 2020. After scoring our first county correctional facility contract on November 18, 2019, TextBehind continued to grow faster with each passing year. As of September 2025, TextBehind is eliminating contraband and connecting relationships in at least 574 institutions nationwide.
                        </p>
                        <p>
                            In other words, TextBehind has been onboarding at least two new correctional institutions into our portfolio every week since our first contract without losing any in nearly 6 years.
                        </p>
                        <p>
                            This statistical wonder in the corrections industry is perhaps the most unique in terms of company’s ability to acquire and maintain excellent service.
                        </p>
                        <p>
                            Click here to see TextBehind national <a href="#" class="font-weight-boldest text-primary">footprint map.</a>
                        </p>
                    </div>
                </div>
                <div class="card corporate-card gutter-b">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-9">
                                <h2 class="text-txb-orange mb-4">
                                    Benefit from Utilizing the BEST & Most Affordable Mail Management System in the Industry!
                                </h2>
                                <p class="font-weight-bolder">
                                    In additional to a long list of trusted and exclusive partnerships nationwide, TextBehind is now also SOC 2 TYPE 2 compliant, giving your IT security and compliance teams greater confidence in TextBehind system integrity.
                                </p>
                                <p class="mb-0">
                                    TextBehind engaged A-LIGN www.a-lign.com to conduct a thorough audit of all departments, staff, procedures, cloud infrastructure, security policies, data integrity, and executive policies to validate for SOC 2 TYPE 2 compliance in 2025.
                                </p>
                            </div>
                            <div class="col-md-3">
                                <img src="{{getStorageUrl("images/corporate-images/SOC-2.png")}}" alt="" class="w-100 h-auto">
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
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lightgallery/2.2.1/lightgallery.min.js"></script>
    <script>
        let lgUploaderImages;
        $( document ).ready(function() {
            initLightGallery();
        });

        function initLightGallery(){
            $("#letter-light-gallery").lightGallery({
                thumbnail:true,
                selector: '.lightgallery-item'
            });
        }
    </script>

@endpush
