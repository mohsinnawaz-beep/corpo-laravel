<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

@include('corporate::layouts.header')

<!--begin::Body-->
<body id="kt_body" class="header-fixed header-mobile-fixed header-bottom-enabled page-loading">

<div class="d-flex flex-column flex-root">

    <div class="d-flex flex-row flex-column-fluid page">

        <div class="d-flex flex-column flex-row-fluid" id="kt_wrapper">

            @include('corporate::navbar.top-nav')

            <div class="content-wrapper d-flex flex-column flex-column-fluid gutter-b" id="kt_content">

                @yield('content')

            </div>

            @include('corporate::layouts.footer')

        </div>
    </div>
</div>


@include('corporate::partials.scroll-top')

{{--@include('partials.layouts.firebase_analytics')--}}
@include('corporate::layouts.scripts')
{{--@include('layout.sessionSweetAlerts')--}}

</body>
</html>
