@extends('corporate::layouts.master')

@section('content')

    @include('corporate::partials.common-components.hero-section',['heading1' => 'The worst business decision you can make is no decision.',
        'heading2' => 'The needs & risks are not going to go away. ',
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
                        <h2 class="text-txb-orange mb-4">
                           TextBehind® is a mission-driven team that takes pride in continuous innovation and improvements to offer only the <span class="font-weight-boldest">most reliable and affordable</span> services nationwide.
                        </h2>
                        <h2 class="text-txb-green mb-4 font-weight-bolder">
                            Choosing TextBehind as your partner for contraband-free mail processor presents multiple key advantages, such as operational efficiencies, cost savings & security.
                        </h2>
                        <p>
                            TextBehind upholds transparency, credibility and solution-oriented approach in all our business relationships for sustainability and growth for years to come.  Our success based is on this approach and it can be observed by the following data:
                        </p>

                        <div class="card-right-bottom-border p-4 mb-4" style="background: #E0FFF6;">
                            <p>
                                <span class="font-weight-boldest">
                                    KEY METRIC:
                                </span>
                                <span class="text-txb-orange font-weight-bolder">
                                    Growing Portfolio and 100% Contract Retention History
                                </span>
                            </p>

                            <p>
                                Since our first county correctional facility contract in November 2019, TextBehind grew rapidly by implementing its services across about 600 correctional facilities within 6 years. Considering various other rollouts in progress, the projection indicates that our portfolio should grow beyond 800 correctional facilities in Q1 of 2026. These values make TextBehind one of the largest and the fastest growing companies ever built in the U. S. corrections space.
                            </p>

                            <p class="font-weight-bolder">
                                 Evidentiary Data Points:
                            </p>

                            <ol class="text-txb-green font-weight-bolder">
                                <li>
                                    To date, <span class="text-txb-orange">TextBehind has not lost a single contract</span>. Any contracts that did not renew, they were later onboarded again under a new contract.
                                </li>
                                <li>
                                    Each week, on average, at least two new correctional facilities begin to utilize TextBehind services.
                                </li>
                            </ol>
                        </div>

                        <h2 class="card-left-bottom-border p-4 pl-10 mb-4 text-txb-orange" style="background: #FFEFEB;">
                            TextBehind® Performance Data
                        </h2>

                        <div class="row">
                            <div class="col-md-3 mt-10">
                                <p>
                                    TextBehind is an <span class="font-weight-boldest">industry-specific</span> company where innovation and operational procedures are <span class="font-weight-boldest">focused on benefiting all its users.</span>
                                </p>
                                <p>
                                    That’s exactly why, TextBehind offers the most <span class="font-weight-boldest">practical</span> and effective process to <span class="font-weight-boldest">eliminate contraband</span> from inmate mail and to <span class="font-weight-boldest">reduce</span> mailroom operational <span class="font-weight-boldest">costs</span> through intelligent automation and process <span class="font-weight-boldest">efficiencies.</span>
                                </p>
                            </div>
                            <div class="col-md-9">
                                <img src="{{getStorageUrl('images/corporate-images/svg/chart.svg')}}" alt="" class="w-100 h-auto">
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
