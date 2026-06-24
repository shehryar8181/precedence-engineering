@extends('layout.master')

@section('title', 'Services')

@section('content')

    @include('sections.services.herosection')
    @include('sections.services.servicesection')
    <x-newsletter />

@endsection
