
@extends('corporate::layouts.master')

@section('content')

    @include('corporate::partials.common-components.hero-section',['heading1' => 'Communication brings us TOGETHER,',
        'heading2' => 'and we made it a whole lot SAFER. ',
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
                            Search
                        </h2>
                        <div class="card p-4 bg-txb-yellow mb-4">
                            <p class="font-weight-bolder">
                                IMPORTANT NOTE:
                            </p>
                            <p class="mb-0">
                                If you are a family/friend of an incarcerated individual or a correctional officer, please go to the applicable <a href="#" class="font-weight-bolder text-primary">service website</a>.
                            </p>
                        </div>
                        <div class="d-flex flex-row align-items-center gutter-b">
                            <input type="search" name="search" value="" id="search" class="form-control form-control-solid mr-3 w-75" placeholder="Enter Keywords Here To Search...">
                            <button class="btn btn-primary px-4 border-bottom-right-round w-25 font-weight-bolder">
                                Get Results
                            </button>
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
