@extends('layout.master')

@section('title', 'Home')

@section('content')

    @include('sections.home.herosection')
    @include('sections.home.choicesection')
    @include('sections.home.servicesection')
    @include('sections.home.worksection')
    @include('sections.home.processsection')
    @include('sections.home.aboutsection')
    @include('sections.home.testimonial')
    <x-newsletter />

@endsection
