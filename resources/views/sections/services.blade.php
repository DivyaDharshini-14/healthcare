<section id="services" class="section service gray-bg">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7 text-center">
                <div class="section-title">
                    <h2>Award winning patient care</h2>
                    <div class="divider mx-auto my-4"></div>
                    <p>We provide best leading medical service with modern equipment and experienced doctors. Complete diagnostic and multi-speciality care for your health and wellness.</p>
                </div>
            </div>
        </div>

        <div class="row">
            @foreach($highlightServices as $index => $service)
                <div class="col-lg-4 col-md-6 col-sm-6">
                    <div class="service-item mb-4">
                        <div class="icon d-flex align-items-center">
                            @php
                                $iconMap = [
                                    'Cardiology' => 'icofont-heart-beat-alt',
                                    'Neurology' => 'icofont-brain-alt',
                                    'Gastroenterology' => 'icofont-stomach',
                                    'Orthopedics' => 'icofont-crutch',
                                    'Gynecology' => 'icofont-dna-alt-1',
                                    'Dental Surgery' => 'icofont-tooth',
                                ];
                                $iconClass = $iconMap[$service['title']] ?? 'icofont-laboratory';
                            @endphp
                            <i class="{{ $iconClass }} text-lg"></i>
                            <h4 class="mt-3 mb-3">{{ $service['title'] }}</h4>
                        </div>

                        <div class="content">
                            <p class="mb-4">{{ $service['description'] ?? 'Saepe nulla praesentium eaque omnis perferendis a doloremque.' }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>


