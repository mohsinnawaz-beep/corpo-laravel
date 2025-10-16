@extends('corporate::layouts.master')
@section('title')
    Legal Terms of Use
@endsection
@section('content')
    <div class="container" style="margin-top: 10%">
        @include('corporate::partials.cms-banner', ['key' => 'legal_terms_conditions'])
    </div>
@endsection
