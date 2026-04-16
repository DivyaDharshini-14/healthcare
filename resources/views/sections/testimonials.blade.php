<section id="testimonials" class="section testimonial-2 gray-bg">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7">
                <div class="section-title text-center">
                    <h2>We served over 5000+ Patients</h2>
                    <div class="divider mx-auto my-4"></div>
                    <p>Read what our patients say about our medical services. We are committed to providing exceptional healthcare with experienced doctors and modern facilities.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-12 testimonial-wrap-2">
                @foreach($testimonials as $index => $testimonial)
                    <div class="testimonial-block style-2 gray-bg">
                        @if($index % 2 == 0)
                            <i class="icofont-quote-right"></i>
                        @endif

                        <div class="testimonial-thumb">
                            <img src="{{ asset($testimonial['image']) }}" alt="{{ $testimonial['name'] }}" class="img-fluid">
                        </div>

                        <div class="client-info">
                            <h4>{{ $testimonial['name'] }}</h4>
                            <span>{{ $testimonial['title'] ?? 'Patient' }}</span>
                            <p>{{ $testimonial['text'] }}</p>
                        </div>
                        
                        @if($index % 2 != 0)
                            <i class="icofont-quote-right"></i>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>


