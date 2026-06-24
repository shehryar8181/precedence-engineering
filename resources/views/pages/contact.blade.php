@extends('layout.master')

@section('title', 'Contact Us')

@section('content')

    @include('sections.contact.herosection')
    @include('sections.contact.contactform')
    @include('sections.about.teamAndWork')
    @include('sections.home.testimonial')
    <x-newsletter />

@endsection
