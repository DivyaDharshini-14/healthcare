<section id="doctors" class="section doctors">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 text-center">
                <div class="section-title">
                    <h2>Doctors</h2>
                    <div class="divider mx-auto my-4"></div>
                    <p>We provide a wide range of medical services with experienced doctors committed to providing patient-first, ethical care.</p>
                </div>
            </div>
        </div>

        <div class="row">

            @foreach($doctors as $index => $doctor)
                <div class="col-lg-3 col-sm-6 col-md-6 mb-4">
                    <div class="position-relative doctor-inner-box">
                        <div class="doctor-profile">
                            <div class="doctor-img">
                                <img src="{{ asset($doctor['image']) }}" alt="{{ $doctor['name'] }}" class="img-fluid w-100">
                            </div>
                        </div>
                        <div class="content mt-3">
                            <h4 class="mb-0"><a href="#">{{ $doctor['name'] }}</a></h4>
                            <p>{{ $doctor['speciality'] }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
