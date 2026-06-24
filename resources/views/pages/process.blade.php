@extends('layout.master')

@section('title', 'Our Process')

@section('content')

    @include('sections.process.herosection')
    @include('sections.process.processsection')
    @include('sections.home.testimonial')
    <x-newsletter />

@endsection
