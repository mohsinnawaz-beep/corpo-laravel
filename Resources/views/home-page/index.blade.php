@extends('corporate::layouts.master')

@push('styles')
    <style>
        .patent-badge {
            background-color: rgb(255,223,0);
            border-radius: 35px 0 35px 0;
            right: -25px;
            width: 75%;

        }
        .patent-badge p {
            line-height: 18px;
        }
        @media screen and (max-width: 768px) {
            .patent-badge {
                width: 100%;
            }
        }
        .patent-badge::before {
            content: '';
            position: absolute;
            border-style: solid;
            border-color: transparent !important;
            border-width: 25px 0 0 25px;
            border-left-color: #464E5F !important;
            right: 0;
            top: -25px;
        }

        @media (max-width: 767.98px) {
            .bg-hide-sm {
                background-image: none !important;
            }
        }

    </style>
@endpush

@section('content')
{{--    @include('customer::pages.corporate-layout.partials.home-banner-section')--}}
    @include('corporate::partials.common-components.hero-section',
        ['heading1' => 'Communication brings us TOGETHER.','heading2' => 'And we just made it a whole lot SAFER.',
        'homePageSection'=> 'Experiencing contraband problem in inmate mail?',
        'Guide'=> '
        <h4 class="font-weight-bolder text-uppercase mb-0 text-warning">proven by REAL DATA</h4>
        <h4 class="font-weight-bolder text-uppercase mb-0">real world SAFETY THREATS</h4>
        <h4 class="font-weight-bolder text-uppercase mb-0 text-txb-green">NEED A REAL WORD SOLUTION </h4>',
        'ResultHeadStyle' => '
            .result-head-1 .result-container {
                    clip-path: polygon(100% 0, 100% 100%, 70.4% 100%, 119.3% 95%, 89% 102%, 51% 100%, 0 100%, 0% 70%, 0% 35%, 0 0);
                    border-radius: 40px 10px 10px 10px !important;
            }
            @media (min-width: 1440px) and (max-width: 1680px) {
                .result-head-1 .result-container {
                    clip-path: polygon(0 0, 55% 0, 63% 55%, 74.5% 100%, 0 100%, 0 50%);
                }
            }
            @media (min-width: 1681px) and (max-width: 1920px) {
                .result-head-1 .result-container {
                    clip-path: polygon(0 0, 57% 0, 74% 61%, 85% 102%, 0 100%, 0 50%);
                }
            }
            @media (min-width: 1921px) and (max-width: 2560px) {
                .result-head-1 .result-container {
                    clip-path: polygon(0 0, 57% 0, 76% 70%, 85% 102%, 0 100%, 0 50%);
                }
                .review-ribbon {
                    bottom: -12%;
                }
            }
            @media (max-width: 1025px) {
                .review-ribbon {
                    bottom: -11%;
                }
            }
            @media (max-width: 768px) {
                .review-ribbon {
                    bottom: -13%;
                }
            }
        '])




    <div class="container gutter-b">
        <div class="row">
            <div class="col-md-8">
                <div class="card corporate-card gutter-b">
                    <div class="card-body">
                        <h2 class="text-txb-orange mb-4">
                            Experiencing Contraband In Mail?
                        </h2>
                        <p class="font-weight-bolder">
                            TextBehind® is the only system you will ever need to achieve 100% contraband elimination.
                        </p>
                        <p>
                            TextBehind is one of the largest and most respected providers of software and services designed to manage postal mail and other communication services for correctional institutions nationwide.
                        </p>
                        <p class="mb-0">
                            As a compassion-driven organization, we not only connect millions of loved ones through our consistent, convenient, and affordable systems, we also eliminate contraband by 100% to keep everyone safe when handling any aspect of mail at the institution.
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


                <div class="card corporate-card gutter-b bg-txb-light-blue bg-hide-sm" style="background-image: url({{getStorageUrl('images/corporate-images/partnership.png')}});
                    background-position: right bottom -1px;background-size: 40%;background-repeat: no-repeat;">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12">
                                <h2 class="text-txb-orange mb-4">
                                    TextBehind® Collab: Partner & Grow With Us.
                                </h2>
                                <p class="font-weight-bolder">
                                    TextBehind® Collab is all about progressive thinking & partnerships. If you want to discuss a business relationship, new service, hire TextBehind to provide services to your clients  or simply want to talk to our team to discuss innovation in the industry, you’re encouraged to contact us: You must be:
                                </p>
                                <ul class="list-unstyled mb-12">
                                    <li class="d-flex align-items-center mb-2"><i class="fa fa-genderless text-txb-orange icon-lg mr-3"></i><span>Service Provider in the Corrections Industry (Telecom, JMS, Commissory)</span></li>
                                    <li class="d-flex align-items-center mb-2"><i class="fa fa-genderless text-txb-orange icon-lg mr-3"></i><span>Hardware Manufacturer (Tablets, Kiosks, Video Visitation Units)</span></li>
                                    <li class="d-flex align-items-center mb-2"><i class="fa fa-genderless text-txb-orange icon-lg mr-3"></i><span>Innovator (Software Engineer, Entrepreneur)</span></li>
                                    <li class="d-flex align-items-center mb-2"><i class="fa fa-genderless text-txb-orange icon-lg mr-3"></i><span>Non-Profit (Ministry, Church or Charity)</span></li>
                                    <li class="d-flex align-items-center mb-2"><i class="fa fa-genderless text-txb-orange icon-lg mr-3"></i><span>Educational Institution (School, College, University, Publisher)</span></li>
                                    <li class="d-flex align-items-center mb-2"><i class="fa fa-genderless text-txb-orange icon-lg mr-3"></i><span>Social Worker (Rehab, Health, Hospital, Social Justice Activist)</span></li>
                                    <li class="d-flex align-items-center"><i class="fa fa-genderless text-txb-orange icon-lg mr-3"></i><span>Media (News Media, Blogger, Filmmaker, YouTuber, Social Media Influencer)</span></li>
                                </ul>
                                 <a href="{{ route('corporate.help-center.contact-us.index')}}"  class="btn btn-danger bg-txb-orange border-bottom-left-round px-6">
                                    Contact TextBehind Today
                                 </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                @include('corporate::partials.common-components.link-sidebar')
            </div>
        </div>
        @if(isset($news) && $news->isNotEmpty())
            @include('corporate::partials.news-carousel', ['news' => $news])
        @endif
        @if(isset($mediaLogos) && $mediaLogos)
            <div class="gutter-t">
                @include('corporate::partials.partners-slider',['mediaLogos' => $mediaLogos])
            </div>
        @endif
    </div>
@endsection

@push('scripts')


    <script>
        $( document ).ready(function() {
            truncateTitles("news-title", 85);
             @if(isset($mediaLogos) && $mediaLogos->isNotEmpty())
                initPartnerSlider();
            @endif
        });

        function showComingSoonSwal()
        {
            Swal.fire({
                title: "",
                text: "Coming soon!",
                icon: "info",
                showCancelButton: true,
                confirmButtonText: "OK"
            });
        }
    </script>

@endpush
