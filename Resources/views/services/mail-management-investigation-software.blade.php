@extends('corporate::layouts.master')


@section('content')

    @include('corporate::partials.banner-section',
    ['heading1' => 'TextBehind®, our off-site mail scanning service','heading2' => 'is designed to eliminate contraband by 100%'])

    <div class="container gutter-b">
        <div class="row">
            <div class="col-xl-4">
            @include('corporate::services.partials.service-model')
            <!--begin::Mixed Widget 4-->
            @include('corporate::partials.performance')
            <!--end::Mixed Widget 4-->
                @include('corporate::partials.request')
            </div>
            <div class="col-xl-8">
                <div class="bg-white shadow-sm p-6" style="border-radius: 10px 10px 10px 30px;">
                    <div class="gutter-b">
                        <h1 class="text-dark gutter-b display-4 font-weight-light">Mail Management and Investigative Software</h1>
                        <img class="max-w-100" src="{{getStorageUrl('images/corporate-images/svg/cammp-logo.svg')}}" alt="cammp logo">
                    </div>
                    <div class="gutter-b">
                        <p class="mb-5">
                            TextBehind® CAMMP is a purpose-built cloud-based technology that works on all types of computers, browsers,
                            and network environments. This secure system enables the correctional facility mailroom staff to review, redact, reject,
                            approve, and perform many mail management tasks with just a few effortless clicks.
                        </p>
                        <p class="mb-5">
                            CAMMP continues to evolve to become more powerful, and more practical based on the feedback provided
                            by many correctional institution officers who use this system every day. Their contribution to our system advancement is
                            highly valuable to us.
                        </p>
                        <h4 class="font-weight-boldest mb-5"><span class="text-txb-orange mb-3">Cut corners by reducing functions in the system for profits?</span>  <br> <span class="text-primary">No, at TextBehind®, we do not conduct business that way!</span></h4>
                        <p class="mb-5">
                            Regardless of our service delivery model selected, institution population size, or profitability,
                            you get to take full advantage of everything that TextBehind® CAMMP has to offer.  We are proud to provide services
                            based on the most ethical business practices in the industry.
                        </p>
                        <div>
                            <h4 class="font-weight-boldest mb-5">Key Features of the TextBehind® CAMMP System:</h4>
                            <ol class="pl-6">
                                <li>
                                    Highly Advanced Mail Content Review and Approval System, featuring:
                                    <ol class="pl-6" style="list-style-type: lower-alpha;">
                                        <li>Component break-down view to review every component of communication</li>
                                        <li>Dynamic text and image redaction system</li>
                                        <li>Individual component rejection</li>
                                        <li>Active keyword highlighting</li>
                                        <li>Dynamic mail queue</li>
                                        <li>Mass communication production system (Automatically produces a large volume of personalized documents)</li>
                                        <li>SRG Status Support with Mail Production</li>
                                        <li>Convenient Mail Rejection Reason List</li>
                                    </ol>
                                 </li>
                                <li>Smart Return To Sender Notifications </li>
                                <li>Self-managed team account configurations and individualized investigative preferences </li>
                                <li>TextBehind® IRIS (Dynamic Inmate Roster Ingestion System with Daily Housing Information Updates) </li>
                                <li>Inmate Mail Block Settings </li>
                                <li>Outside Connections Management </li>
                                <li>Inmate Communications Monitoring </li>
                                <li> Inmate Watch-List for Monitoring</li>
                                <li>Standard System-Wide Search and Table Specific Quick Search </li>
                                <li>Auto Content Discovery - (Intelligent Proactive Keywords Setup) </li>
                                <li>Team Collaboration Feature </li>
                                <li>Data Export From Historical Mail Archives </li>
                                <li>Inmate Record Linkage, Merging Gang Identification </li>
                                <li>Confidential Message Board </li>
                                <li>Audit Trail </li>
                                <li>Super Mail Sorting System </li>
                                <li>Mail Printing Panel </li>
                                <li>Correctional Institution Specific Internal Policy Announcement System</li>
                            </ol>
                        </div>
                    </div>
                    <div class="card gutter-b" style="background: #FFD900;border-radius: 20px;">
                        <div class="card-body">
                            <h6 class="font-weight-boldest mb-5">UPCOMING FEATURES AND SYSTEMS: </h6>
                            <ol class="pl-6">
                                <li>Mail Stacking for Parallel Processing</li>
                                <li>Advanced Boolean-Operator Search</li>
                                <li>3D Profile Visualizer</li>
                                <li>Smart Context Search - Based on Artificial Intelligence</li>
                                <li>Sensitivity-Adjustable Proactive Photo Filteration System - based on Machine Learning</li>
                            </ol>
                        </div>
                    </div>
                    <div class="gutter-b">
                        <h6 class="font-weight-boldest gutter-b">No-Cost Mail Management Software & Service:</h6>
                        <p class="mb-5">
                            As see on Corrections Forum, Forbes, and other platforms, TextBehind® CAMMP is available to ALL correctional facilities
                            at no cost or limitations *. There’s also no infrastructure change or special hardware required.
                        </p>
                        <p class="mb-5">This system can be implemented on-demand as quickly as the correctional facility may desire.</p>
                        <p>* Certain basic conditions may apply for the no-cost offering to be valid.</p>
                    </div>
                    <div class="position-relative screenshots-wrapper">
                        <div class="row flex-column flex-column-reverse flex-lg-row">
                            <div class="col-lg-7">
                                <img class="max-w-100" src="{{getStorageUrl('images/corporate-images/cammp-table.png')}}" alt="screen shots" style="height: 317px;width: 380px;">
                            </div>
                            <div class="col-lg-5">
                                <div class="d-flex align-items-center" style="gap: 5px;">
                                    <div>
                                        <img class="max-w-100" src="{{getStorageUrl('images/corporate-images/svg/cammp-logo.svg')}}" alt="screen shots">
                                    </div>
                                    <div class="pt-10">
                                        <b class="font-weight-boldest"><span class="mr-3">|</span>  <span>System Screenshots</span></b>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="second-img d-inline-block">
                            <img class="max-w-100" src="{{getStorageUrl('images/corporate-images/cammp-mr.png')}}" alt="screen shots" style="height: 317px;width: 380px;">
                        </div>
                        <div class="third-img">
                            <img class="max-w-100" src="{{getStorageUrl('images/corporate-images/cammp-db.png')}}" alt="screen shots" style="height: 317px;width: 380px;">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('corporate::partials.banner-bottom')

@endsection
