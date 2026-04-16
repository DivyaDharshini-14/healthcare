@extends('layouts.app')

@section('title', 'Doctor Details - DS Health care')

@section('content')
@php
    $doctor = [
        'name' => 'Dr. Sarah Johnson',
        'speciality' => 'Cardiologist',
        'image' => 'novena/images/team/1.jpg',
        'description' => 'Dr. Sarah Johnson has over 12 years of experience in cardiology and is board certified in cardiovascular medicine. She has a special interest in preventive cardiology and heart disease management.',
        'qualifications' => [
            ['year' => '2005-2007', 'title' => 'MBBS, M.D at University of Wyoming', 'description' => 'Completed medical degree with specialization in cardiology.'],
            ['year' => '2007-2009', 'title' => 'M.D. of Netherland Medical College', 'description' => 'Advanced training in cardiovascular medicine and interventional cardiology.'],
            ['year' => '2009-2010', 'title' => 'MBBS, M.D at University of Japan', 'description' => 'Fellowship in advanced cardiac procedures and research.'],
            ['year' => '2010-2011', 'title' => 'M.D. of Canada Medical College', 'description' => 'Specialized training in preventive cardiology and patient care.'],
        ],
    ];
@endphp

<section class="page-title bg-1">
    <div class="overlay"></div>
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="block text-center">
                    <span class="text-white">Doctor Details</span>
                    <h1 class="text-capitalize mb-5 text-lg">{{ $doctor['name'] }}</h1>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section doctor-single">
    <div class="container">
        <div class="row">
            <div class="col-lg-4 col-md-6">
                <div class="doctor-img-block">
                    <img src="{{ asset($doctor['image']) }}" alt="{{ $doctor['name'] }}" class="img-fluid w-100">
                    <div class="info-block mt-4">
                        <h4 class="mb-0">{{ $doctor['name'] }}</h4>
                        <p>{{ $doctor['speciality'] }}</p>
                        <ul class="list-inline mt-4 doctor-social-links">
                            <li class="list-inline-item"><a href="#"><i class="icofont-facebook"></i></a></li>
                            <li class="list-inline-item"><a href="#"><i class="icofont-twitter"></i></a></li>
                            <li class="list-inline-item"><a href="#"><i class="icofont-skype"></i></a></li>
                            <li class="list-inline-item"><a href="#"><i class="icofont-linkedin"></i></a></li>
                            <li class="list-inline-item"><a href="#"><i class="icofont-pinterest"></i></a></li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="col-lg-8 col-md-6">
                <div class="doctor-details mt-4 mt-lg-0">
                    <h2 class="text-md">Introducing to myself</h2>
                    <div class="divider my-4"></div>
                    <p>{{ $doctor['description'] }}</p>
                    <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Nemo recusandae veritatis minus optio quod obcaecati laborum temporibus, deleniti vero perferendis molestias, ducimus facilis, sunt minima. Tempora, amet quasi asperiores voluptas?</p>
                    <a href="{{ route('appointments.book') }}" class="btn btn-main-2 btn-round-full mt-3">Make an Appointment<i class="icofont-simple-right ml-2"></i></a>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section doctor-qualification gray-bg">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <div class="section-title">
                    <h3>My Educational Qualifications</h3>
                    <div class="divider my-4"></div>
                </div>
            </div>
        </div>

        <div class="row">
            @foreach($doctor['qualifications'] as $qual)
                <div class="col-lg-6">
                    <div class="edu-block mb-5">
                        <span class="h6 text-muted">Year({{ $qual['year'] }})</span>
                        <h4 class="mb-3 title-color">{{ $qual['title'] }}</h4>
                        <p>{{ $qual['description'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection

