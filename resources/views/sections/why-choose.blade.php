<section id="why-choose" class="section cta-page">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7 text-center">
                <div class="section-title">
                    <h2>We're Providing Best Services To Our Customers</h2>
                    <div class="divider mx-auto my-4"></div>
                    <p>We provide comprehensive medical services with experienced doctors and modern facilities.</p>
                </div>
            </div>
        </div>

        <div class="row">
            @php
                $whyCards = [
                    [
                        'title' => 'Knee Injury',
                        'slug' => 'knee-injury',
                        'description' => 'It is a long established fact that reader will be distracted.',
                        'image' => 'novena/images/service/service-1.jpg',
                        'alt' => 'Knee injury service',
                        'icon' => 'icofont-crutch',
                    ],
                    [
                        'title' => 'Ankle Fracture',
                        'slug' => 'ankle-fracture',
                        'description' => 'It is a long established fact that reader will be distracted.',
                        'image' => 'novena/images/service/service-1.jpg',
                        'alt' => 'Ankle fracture service',
                        'icon' => 'icofont-bone',
                    ],
                    [
                        'title' => 'Ligament Sprain',
                        'slug' => 'ligament-sprain',
                        'description' => 'It is a long established fact that reader will be distracted.',
                        'image' => 'novena/images/service/service-1.jpg',
                        'alt' => 'Ligament sprain service',
                        'icon' => 'icofont-medical-sign',
                    ],
                ];
            @endphp
            @foreach($whyCards as $card)
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="service-item text-center">
                        <div class="icon mb-3">
                            <i class="{{ $card['icon'] }} text-lg"></i>
                        </div>
                        <h4 class="mb-3">{{ $card['title'] }}</h4>
                        <p class="mb-4">{{ $card['description'] }}</p>
                        <img src="{{ asset($card['image']) }}" alt="{{ $card['alt'] }}" class="img-fluid">
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
