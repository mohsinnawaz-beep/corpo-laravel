@extends('corporate::layouts.master')

@section('content')

    @include('corporate::partials.banner-section',['heading1' => 'TextBehind®, our off-site mail scanning service','heading2' => 'is designed to eliminate contraband by 100%'])

    <div class="container gutter-b">
        <div class="row">
            <div class="col-md-4">
                @include('corporate::services.partials.service-model')
                <!--begin::Mixed Widget 4-->
                @include('corporate::partials.performance')
                <!--end::Mixed Widget 4-->
                @include('corporate::partials.request')
            </div>
            <div class="col-md-8">
                <div class="bg-white shadow-sm p-6" style="border-radius: 10px 10px 10px 30px;">
                    <h1 class="text-dark gutter-b display-4 font-weight-light">Off-site Inmate Mail Scanning, Archival, and
                        Administrative Services</h1>
                    <div class="gutter-b">
                        <p class="mb-5">
                            TextBehind® is currently providing off-site mail scanning, long-term data archival, search, and backend administrative
                            services to the county and state correctional institutions nationwide.
                        </p>
                        <p class="gutter-b">Our process is quite familiar yet, unique based on Solution Packaging methodology and its easy Implementation without
                            significant infrastructure change or hefty costs. Instead, we help you save a significant amount of time, cost, and effort
                            when receiving and distributing inmate mail daily.</p>
                        <div class="gutter-b">
                            <h4 class="mb-5 font-weight-boldest">Here are some key highlights of our service:</h4>
                            <ul>
                                <li class="mb-4">TextBehind provides a new mailing address for all incoming and outgoing inmate mail to be received and processed. </li>
                                <li class="mb-4">All mail volume is processed within 24 hours regardless of volume. </li>
                                <li class="mb-4">Our mail scanning error rate is less than 1:10,000 scans.</li>
                                <li class="mb-4"> All mail contents, such as both sides of the envelope, and all contents inside are scanned using the highest quality  standards in the industry.</li>
                                <li class="mb-4">The quality standards, educational materials, and the service rollout offered by TextBehindhelp re duce inmate  mail-related grievances by 95%. Please refer to the TextBehind Performance data to the left-hand side.</li>
                                <li class="mb-4">All inmate scanned mail, including the envelopes, letters, documents, photos, and greeting cards are presented for  review and approval by the correctional institution via a highly secure cloud-based software equipped with dynamic  tools for mail content redaction and rejection interfaces. </li>
                                <li class="mb-4"> TextBehind takes care of all backend administrative work to ensure smooth and hassle-free mail management  operation for the correctional institution. Our standard SOP documents for mail operations are available upon request.</li>
                            </ul>
                        </div>
                        <div class="gutter-b">
                            <h4 class="mb-5 font-weight-boldest">Service implementation and pricing:</h4>
                            <p class="mb-5">
                                Generally, TextBehind provides the inmate mail scanning, long-term data archival, investigative software, and  administrative services at no cost to the correctional institutions as long as our easy terms of service are met.
                                However, we recommend scheduling a presentation with our team to learn about the entire scope of our services, and  to make a well-informed decision.
                            </p>
                            <p class="mb-5">Depending on the service model selected, the implementation can be completed within 30 days after service agreement.</p>
                            <p class="mb-5">We are here to provide you with an objective analysis of what we have learned in the industry after working with a growing
                                list of state and county correctional institutions over the years.</p>
                        </div>
                        <div>
                            <button type="button" class="btn bg-txb-green px-6 text-white mr-3" style="border-radius: 10px 10px 10px 30px;">Schedule a Presentation (Virtual or In-Person)</button>
                            <button type="button" class="btn bg-txb-orange px-6 text-white" style="border-radius: 10px 10px 10px 30px;">Return to All Services Section</button>
                        </div>
                    </div>
                    <div>
                         <h4 class="gutter-b font-weight-boldest">Associated topic:</h4>
                        @include('corporate::services.partials.mail-management-investigation-software')
                    </div>

                </div>
            </div>
        </div>
    </div>

    @include('corporate::partials.banner-bottom')

@endsection

@push('scripts')


    <script>
        $(document).ready(function () {
            document.getElementById('servicesTab').classList.add('active');
        });
    </script>

@endpush
