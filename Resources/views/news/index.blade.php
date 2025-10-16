@extends('corporate::layouts.master')

@section('title')
    News
@endsection

@push('styles')
    <style>
        /* === General Styling === */
        .symbol {
            margin-top: 4px;
        }

        .header {
            z-index: 12;
        }

        /* === DataTable Base Styles === */
        #news_datatable td {
            border-top: 0;
            max-width: 100% !important;
        }

        #news_datatable thead {
            display: none;
        }

        .table-responsive .card {
            box-shadow: none !important;
        }

        .dataTables_info {
            margin-top: 10px;
            margin-bottom: 10px;
            font-weight: 700;
        }

        .dataTables_wrapper .dataTables_paginate .pagination .page-item.active > .page-link {
            background-color: #F4511E !important;
            color: #fff !important;
        }

        .dataTables_wrapper .dataTables_paginate .pagination .page-item.disabled > .page-link {
            cursor: not-allowed !important;
        }

        .dataTables_wrapper .dataTables_paginate .pagination .page-item.next > .page-link,
        .dataTables_wrapper .dataTables_paginate .pagination .page-item.previous > .page-link {
            background: transparent !important;
        }

        .dataTables_wrapper .dataTables_paginate .pagination .page-item.next > .page-link:hover,
        .dataTables_wrapper .dataTables_paginate .pagination .page-item.previous > .page-link:hover {
            background-color: #fff !important;
            color: #F04E23 !important;
            opacity: 0.9;
        }

        .dataTables_wrapper .dataTables_paginate .pagination .page-item:hover:not(.disabled) > .page-link {
            transition: color 0.15s ease, background-color 0.15s ease, border-color 0.15s ease, box-shadow 0.15s ease;
            background-color: #F04E23;
            color: #ffffff;
        }
        .dataTables_wrapper .dataTables_paginate {
            display: flex;
            align-items: center;
            justify-content: end;
            margin-top: 0;
        }
        .dataTables_wrapper .dataTables_paginate .pagination .page-item .page-link{
            padding:0;
        }
    </style>
@endpush

@section('content')
    <!--begin::Subheader-->
    @include('corporate::partials.common-components.hero-section',[
        'heading1' => 'Brand name is only as good',
        'heading2' => "as one's reputation.",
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
        '
    ])
    <!--end::Subheader-->

    <div class="container">
        @include('corporate::partials.cms-banner', ['key' => 'news_banner'])

        <div class="row">
            <div class="col-md-8">
                <div class="card corporate-card gutter-b">
                    <div class="card-body">
                        <div class="row d-flex align-items-center">
                            <div class="col-sm-12 col-md-5">
                                <h2 class="text-txb-orange mb-0">TextBehind In The News</h2>
                            </div>
                            <div class="col-sm-12 col-md-7 custom-pagination-container dataTables_wrapper"></div>
                            <div class="col-md-12">
                                <div class="table-responsive" style="overflow-x: hidden;">
                                    <table class="table dataTables_wrapper" id="news_datatable"></table>
                                </div>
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
    <script src="{{mix('corporate/plugins/custom/datatables/datatables.bundle.js')}}"></script>
    <script>
        let newsDatatable;

        $(document).ready(function() {
            initNewsDatatable();
        });

        /**
         * Initialize News DataTable with custom configuration
         */
        function initNewsDatatable() {
            newsDatatable = $('#news_datatable').DataTable({
                searching: false,
                processing: true,
                serverSide: true,
                autoWidth: false,
                responsive: true,
                order: [],
                pageLength: 6,
                lengthChange: false,
                pagingType: 'simple',
                ajax: {
                    url: '{{ URL::route('corporate.news.list') }}',
                    data: function(d) {
                        d.search_term = $('#search_term').val();
                    },
                    global: true
                },
                columns: [
                    { data: 'news_card', name: 'news_card', orderable: false, searchable: false }
                ],
                language: {
                    emptyTable: '<h5 class="mb-0 text-center font-weight-bolder">No News to Display.</h5>',
                    paginate: {
                        previous: '<img src="{{getStorageUrl('images/corporate-images/svg/arrow-left.svg')}}" alt="" width="50">',
                        next: '<img src="{{getStorageUrl('images/corporate-images/svg/arrow-right.svg')}}" alt="" width="50">'
                    }
                },
                fnDrawCallback: handleDataTableDrawCallback
            });
        }

        /**
         * Handle DataTable draw callback
         * Manages pagination visibility and applies custom styling
         */
        function handleDataTableDrawCallback(settings) {
            const hasRecords = settings._iRecordsTotal > 0;
            const $tbody = $('#news_datatable').find('tbody');
            const $paginationElements = $('.dataTables_paginate, .dataTables_info');

            if (!hasRecords) {
                // No records: hide pagination and reset table styling
                $paginationElements.hide();
                $tbody.removeClass('row');

                if ($('#search_term').val() === '') {
                    $('.keyword-container').hide();
                }
            } else {
                // Has records: show pagination and apply custom styling
                $paginationElements.show();

                // Apply grid layout to table body
                $tbody.addClass('row')
                    .find('tr').addClass('col-md-6')
                    .find('td').addClass('d-block');

                // Apply utility functions
                dateTimeFormatUtcToLocal();
                initTooltips();
                truncateTitles('news-title', 85);

                $('.keyword-container').show();
                headNavigation();
            }
        }

        function headNavigation() {
            var table = $('#news_datatable').DataTable();

            var pagination = $('#news_datatable_wrapper .dataTables_paginate');
            $(".custom-pagination-container").html('');
            pagination.clone(true, true).appendTo('.custom-pagination-container');
        }
    </script>
@endpush
