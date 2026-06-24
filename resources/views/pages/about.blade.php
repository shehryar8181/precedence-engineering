@extends('layout.master')

@section('title', 'About Us')

@section('content')

    @include('sections.about.herosection')
    @include('sections.about.aboutPrecedence')
    @include('sections.about.counters')

@endsection
