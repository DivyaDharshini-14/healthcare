@extends('layouts.app')

@section('title', 'DS Healthcare — Advanced Care You Can Trust')

@section('content')
    @include('sections.hero')
    @include('sections.about')
    @include('sections.cta-counters')
    @include('sections.services')
    @include('sections.appointment-faq')
    @include('sections.testimonials')
    @include('sections.clients')
@endsection


