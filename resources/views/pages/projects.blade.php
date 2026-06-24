@extends('layout.master')

@section('title', 'Projects')

@section('content')

    @include('sections.projects.herosection')
    @include('sections.projects.projectssection')
    @include('sections.home.testimonial')
    <x-newsletter />

@endsection
