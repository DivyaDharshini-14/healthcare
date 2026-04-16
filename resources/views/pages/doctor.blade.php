@extends('layouts.app')

@section('title', 'All Doctors - DS Healthcare')

@section('content')
<section class="page-title bg-1">
    <div class="overlay"></div>
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="block text-center">
                    <span class="text-white">All Doctors</span>
                    <h1 class="text-capitalize mb-5 text-lg">Specalized doctors</h1>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section doctors">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 text-center">
                <div class="section-title">
                    <h2>Doctors</h2>
                    <div class="divider mx-auto my-4"></div>
                    <p>We provide a wide range of creative services adipisicing elit. Autem maxime rem modi eaque, voluptate. Beatae officiis neque</p>
                </div>
            </div>
        </div>

        <div class="col-12 text-center mb-5">
            <div class="btn-group btn-group-toggle" data-toggle="buttons">
                <label class="btn active">
                    <input type="radio" name="shuffle-filter" value="all" checked="checked" />All Department
                </label>
                <label class="btn">
                    <input type="radio" name="shuffle-filter" value="cat1" />Cardiology
                </label>
                <label class="btn">
                    <input type="radio" name="shuffle-filter" value="cat2" />Dental
                </label>
                <label class="btn">
                    <input type="radio" name="shuffle-filter" value="cat3" />Neurology
                </label>
                <label class="btn">
                    <input type="radio" name="shuffle-filter" value="cat4" />Medicine
                </label>
                <label class="btn">
                    <input type="radio" name="shuffle-filter" value="cat5" />Pediatric
                </label>
                <label class="btn">
                    <input type="radio" name="shuffle-filter" value="cat6" />Traumatology
                </label>
            </div>
        </div>

        @php
            $doctors = [
                ['name' => 'Dr. Sarah Johnson', 'speciality' => 'Cardiology', 'image' => 'novena/images/team/1.jpg', 'groups' => '["cat1","cat2"]'],
                ['name' => 'Dr. Michael Chen', 'speciality' => 'Radiology', 'image' => 'novena/images/team/2.jpg', 'groups' => '["cat2"]'],
                ['name' => 'Dr. Emily Rodriguez', 'speciality' => 'Dental', 'image' => 'novena/images/team/3.jpg', 'groups' => '["cat3"]'],
                ['name' => 'Dr. James Anderson', 'speciality' => 'Pediatry', 'image' => 'novena/images/team/4.jpg', 'groups' => '["cat3","cat4"]'],
                ['name' => 'Dr. Robert Wilson', 'speciality' => 'Medicine', 'image' => 'novena/images/team/1.jpg', 'groups' => '["cat5"]'],
                ['name' => 'Dr. Lisa Brown', 'speciality' => 'Traumatology', 'image' => 'novena/images/team/2.jpg', 'groups' => '["cat6"]'],
                ['name' => 'Dr. David Lee', 'speciality' => 'Neurology', 'image' => 'novena/images/team/3.jpg', 'groups' => '["cat3"]'],
                ['name' => 'Dr. Maria Garcia', 'speciality' => 'Cardiology', 'image' => 'novena/images/team/4.jpg', 'groups' => '["cat1"]'],
            ];
        @endphp

        <div class="row shuffle-wrapper portfolio-gallery">
            @foreach($doctors as $doctor)
                <div class="col-lg-3 col-sm-6 col-md-6 mb-4 shuffle-item" data-groups='{{ $doctor['groups'] }}'>
                    <div class="position-relative doctor-inner-box">
                        <div class="doctor-profile">
                            <div class="doctor-img">
                                <img src="{{ asset($doctor['image']) }}" alt="doctor-image" class="img-fluid w-100">
                            </div>
                        </div>
                        <div class="content mt-3">
                            <h4 class="mb-0"><a href="{{ route('services.show', 'doctor-single') }}">{{ $doctor['name'] }}</a></h4>
                            <p>{{ $doctor['speciality'] }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection

