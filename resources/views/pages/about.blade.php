@extends('layouts.app')

@section('title', 'About Us - DS Healthcare')

@section('content')
<section class="page-title bg-1">
    <div class="overlay"></div>
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="block text-center">
                    <span class="text-white">About Us</span>
                    <h1 class="text-capitalize mb-5 text-lg">About Us</h1>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section about-page">
    <div class="container">
        <div class="row">
            <div class="col-lg-4">
                <h2 class="title-color">Personal care for your healthy living</h2>
            </div>
            <div class="col-lg-8">
                <p>We provide best leading medical service with modern equipment and experienced doctors. Complete diagnostic and multi-speciality care for your health and wellness. Our commitment is to deliver patient-first, ethical healthcare services.</p>
                <img src="{{ asset('novena/images/about/sign.png') }}" alt="" class="img-fluid">
            </div>
        </div>
    </div>
</section>

<section class="fetaure-page">
    <div class="container">
        <div class="row">
            <div class="col-lg-3 col-md-6">
                <div class="about-block-item mb-5 mb-lg-0">
                    <img src="{{ asset('novena/images/about/about-1.jpg') }}" alt="" class="img-fluid w-100">
                    <h4 class="mt-3">Healthcare for Kids</h4>
                    <p>Voluptate aperiam esse possimus maxime repellendus, nihil quod accusantium.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="about-block-item mb-5 mb-lg-0">
                    <img src="{{ asset('novena/images/about/about-2.jpg') }}" alt="" class="img-fluid w-100">
                    <h4 class="mt-3">Medical Counseling</h4>
                    <p>Voluptate aperiam esse possimus maxime repellendus, nihil quod accusantium.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="about-block-item mb-5 mb-lg-0">
                    <img src="{{ asset('novena/images/about/about-3.jpg') }}" alt="" class="img-fluid w-100">
                    <h4 class="mt-3">Modern Equipments</h4>
                    <p>Voluptate aperiam esse possimus maxime repellendus, nihil quod accusantium.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="about-block-item">
                    <img src="{{ asset('novena/images/about/about-4.jpg') }}" alt="" class="img-fluid w-100">
                    <h4 class="mt-3">Qualified Doctors</h4>
                    <p>Voluptate aperiam esse possimus maxime repellendus, nihil quod accusantium.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section awards">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-4">
                <h2 class="title-color">Our Doctors achievements</h2>
                <div class="divider mt-4 mb-5 mb-lg-0"></div>
            </div>
            <div class="col-lg-8">
                <div class="row">
                    <div class="col-lg-4 col-md-6 col-sm-6">
                        <div class="award-img">
                            <img src="{{ asset('novena/images/about/3.png') }}" alt="" class="img-fluid">
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-6">
                        <div class="award-img">
                            <img src="{{ asset('novena/images/about/4.png') }}" alt="" class="img-fluid">
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-6">
                        <div class="award-img">
                            <img src="{{ asset('novena/images/about/1.png') }}" alt="" class="img-fluid">
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-6">
                        <div class="award-img">
                            <img src="{{ asset('novena/images/about/2.png') }}" alt="" class="img-fluid">
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-6">
                        <div class="award-img">
                            <img src="{{ asset('novena/images/about/5.png') }}" alt="" class="img-fluid">
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-6">
                        <div class="award-img">
                            <img src="{{ asset('novena/images/about/6.png') }}" alt="" class="img-fluid">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@php
    $doctors = [
        [
            'name' => 'Dr. Sarah Johnson',
            'speciality' => 'Internist, Emergency Physician',
            'image' => 'novena/images/team/1.jpg',
        ],
        [
            'name' => 'Dr. Michael Chen',
            'speciality' => 'Surgeon, Сardiologist',
            'image' => 'novena/images/team/2.jpg',
        ],
        [
            'name' => 'Dr. Emily Rodriguez',
            'speciality' => 'Internist, General Practitioner',
            'image' => 'novena/images/team/3.jpg',
        ],
        [
            'name' => 'Dr. James Anderson',
            'speciality' => 'Orthopedic Surgeon',
            'image' => 'novena/images/team/4.jpg',
        ],
    ];
@endphp

<section class="section team">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="section-title text-center">
                    <h2 class="mb-4">Meet Our Specialist</h2>
                    <div class="divider mx-auto my-4"></div>
                    <p>Today's users expect effortless experiences. Don't let essential people and processes stay stuck in the past. Speed it up, skip the hassles</p>
                </div>
            </div>
        </div>

        <div class="row">
            @foreach($doctors as $doctor)
                <div class="col-lg-3 col-md-6 col-sm-6">
                    <div class="team-block mb-5 mb-lg-0">
                        <img src="{{ asset($doctor['image']) }}" alt="" class="img-fluid w-100">
                        <div class="content">
                            <h4 class="mt-4 mb-0"><a href="{{ route('services.show', 'doctor-single') }}">{{ $doctor['name'] }}</a></h4>
                            <p>{{ $doctor['speciality'] }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

@php
    $testimonials = [
        [
            'name' => 'John Partho',
            'text' => 'They provide great service facilty consectetur adipisicing elit. Itaque rem, praesentium, iure, ipsum magnam deleniti a vel eos adipisci suscipit fugit placeat. Quibusdam laboriosam eveniet nostrum nemo commodi numquam quod.',
            'title' => 'Amazing service!',
        ],
        [
            'name' => 'Mullar Sarth',
            'text' => 'They provide great service facilty consectetur adipisicing elit. Itaque rem, praesentium, iure, ipsum magnam deleniti a vel eos adipisci suscipit fugit placeat. Quibusdam laboriosam eveniet nostrum nemo commodi numquam quod.',
            'title' => 'Expert doctors!',
        ],
        [
            'name' => 'Kolis Mullar',
            'text' => 'They provide great service facilty consectetur adipisicing elit. Itaque rem, praesentium, iure, ipsum magnam deleniti a vel eos adipisci suscipit fugit placeat. Quibusdam laboriosam eveniet nostrum nemo commodi numquam quod.',
            'title' => 'Good Support!',
        ],
    ];
@endphp

<section class="section testimonial">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 offset-lg-6">
                <div class="section-title">
                    <h2 class="mb-4">What they say about us</h2>
                    <div class="divider my-4"></div>
                </div>
            </div>
        </div>
        <div class="row align-items-center">
            <div class="col-lg-6 testimonial-wrap offset-lg-6">
                @foreach($testimonials as $testimonial)
                    <div class="testimonial-block">
                        <div class="client-info">
                            <h4>{{ $testimonial['title'] }}</h4>
                            <span>{{ $testimonial['name'] }}</span>
                        </div>
                        <p>{{ $testimonial['text'] }}</p>
                        <i class="icofont-quote-right"></i>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
@endsection

