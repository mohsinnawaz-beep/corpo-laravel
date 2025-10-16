@extends('corporate::layouts.master')

@section('content')

    @include('corporate::partials.common-components.hero-section',[
        'heading1' => 'Threats Evolve.',
        'heading2' => 'TextBehind Adapts.',
        'bgFuture' => 'background: no-repeat center / cover url(' . getStorageUrl('images/corporate-images/future-bg.png') . ') !important;',
    ])
    <div class="container gutter-b">
        <div class="row">
            <div class="col-md-12">
                <div class="card corporate-card">
                    <div class="card-body">
                        <h2 class="text-txb-orange">
                            The Future of Connecting Relationships
                        </h2>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
