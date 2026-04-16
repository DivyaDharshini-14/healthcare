@extends('layouts.app')

@section('title', 'Book Appointment - DS Healthcare')

@section('content')
<section class="page-title bg-1">
    <div class="overlay"></div>
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="block text-center">
                    <span class="text-white">Book your Seat</span>
                    <h1 class="text-capitalize mb-5 text-lg">Appointment</h1>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section appoinment">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="appoinment-wrap">
                    <h2 class="mb-2 title-color">Book an appointment</h2>
                    <p class="mb-4">Fill in the details below to schedule your appointment with our expert doctors.</p>

                    @if(session('success'))
                        <div class="alert alert-success mb-4">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('appointments.store') }}" class="appoinment-form">
                        @csrf
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="date">Date</label>
                                    <input 
                                        id="date" 
                                        name="date" 
                                        type="date" 
                                        value="{{ old('date') }}"
                                        required 
                                        min="{{ date('Y-m-d') }}"
                                        class="form-control @error('date') is-invalid @enderror"
                                    />
                                    @error('date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="time">Time</label>
                                    <input 
                                        id="time" 
                                        name="time" 
                                        type="time" 
                                        value="{{ old('time') }}"
                                        required 
                                        class="form-control @error('time') is-invalid @enderror"
                                    />
                                    @error('time')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group-2 mb-4">
                            <label for="reason">Reason for Visit</label>
                            <textarea 
                                id="reason" 
                                name="reason" 
                                rows="6" 
                                required 
                                placeholder="Please describe the reason for your appointment..."
                                class="form-control @error('reason') is-invalid @enderror"
                            >{{ old('reason') }}</textarea>
                            @error('reason')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-main btn-round-full">
                            Book Appointment <i class="icofont-simple-right ml-2"></i>
                        </button>
                    </form>

                    <div class="mt-4 pt-4 border-top">
                        <a href="{{ route('dashboard') }}" class="text-color">
                            <i class="icofont-long-arrow-left mr-2"></i>Back to Dashboard
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection


