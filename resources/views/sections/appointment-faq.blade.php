<section id="appointment-faq" class="section appoinment">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="appoinment-content">
                    <img src="{{ asset('novena/images/about/img-3.jpg') }}" alt="" class="img-fluid">
                    <div class="emergency">
                        <h2 class="text-lg"><i class="icofont-phone-circle text-lg"></i>+91 91111 11111</h2>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 col-md-10">
                <div class="appoinment-wrap mt-5 mt-lg-0">
                    <h2 class="mb-2 title-color">Book appoinment</h2>
                    <p class="mb-4">Mollitia dicta commodi est recusandae iste, natus eum asperiores corrupti qui velit. Iste dolorum atque similique praesentium soluta.</p>
                    <form id="appointment-form" class="appoinment-form" method="post" action="{{ route('appointment.store') }}">
                        @csrf
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <select name="department" class="form-control" required>
                                        <option value="">Choose Department</option>
                                        <option value="General Consultation">General Consultation</option>
                                        <option value="Cardiology">Cardiology</option>
                                        <option value="Orthopedics">Orthopedics</option>
                                        <option value="Dental">Dental</option>
                                        <option value="Diagnostics">Diagnostics</option>
                                        <option value="Cancer Services">Cancer Services</option>
                                        <option value="Cardiovascular Services">Cardiovascular Services</option>
                                        <option value="Weight Management">Weight Management</option>
                                    </select>
                                    @error('department')
                                        <p class="text-danger small mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <select name="doctor" class="form-control" required>
                                        <option value="">Select Doctors</option>
                                        <option value="Dr. John Smith">Dr. John Smith</option>
                                        <option value="Dr. Sarah Johnson">Dr. Sarah Johnson</option>
                                        <option value="Dr. Michael Brown">Dr. Michael Brown</option>
                                        <option value="Dr. Emily Davis">Dr. Emily Davis</option>
                                    </select>
                                    @error('doctor')
                                        <p class="text-danger small mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-lg-6">
                                <div class="form-group">
                                    <input name="date_pref" id="date" type="date" class="form-control" placeholder="dd/mm/yyyy" value="{{ old('date_pref') }}" required>
                                    @error('date_pref')
                                        <p class="text-danger small mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-lg-6">
                                <div class="form-group">
                                    <input name="phone" id="phone" type="tel" class="form-control" placeholder="Phone Number" value="{{ old('phone') }}" required>
                                    @error('phone')
                                        <p class="text-danger small mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <input name="name" id="name" type="text" class="form-control" placeholder="Full Name" value="{{ old('name') }}" required>
                                    @error('name')
                                        <p class="text-danger small mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-lg-6">
                                <div class="form-group">
                                    <input name="email" id="email" type="email" class="form-control" placeholder="Email Address" value="{{ old('email') }}" required>
                                    @error('email')
                                        <p class="text-danger small mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="form-group-2 mb-4">
                            <textarea name="message" id="message" class="form-control" rows="6" placeholder="Your Message" required>{{ old('message') }}</textarea>
                            @error('message')
                                <p class="text-danger small mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-main btn-round-full">Make Appoinment <i class="icofont-simple-right ml-2"></i></button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

