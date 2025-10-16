@extends('corporate::emails.layout.base')
@section('content')
    @foreach($informationItems as $key => $value)
        <span class="orange-text" style="color: orangered; font-weight:bold;">{!! $key . ': ' !!}</span> {!! $value !!}<br>
    @endforeach
@endsection
