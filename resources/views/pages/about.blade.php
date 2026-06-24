@extends('layout.master')

@section('title', 'About Us')

@section('content')

    @include('sections.about.herosection')
    @include('sections.about.aboutPrecedence')
    @include('sections.about.counters')
    @include('sections.about.ourClients')
    @include('sections.about.whatWeDo')
    @include('sections.about.teamAndWork')
    @include('sections.home.testimonial')

@endsection
