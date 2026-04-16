<section id="faq" class="section faq gray-bg">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7 text-center">
                <div class="section-title">
                    <h2>Frequently Asked Questions</h2>
                    <div class="divider mx-auto my-4"></div>
                    <p>Quick answers to common questions. You can update this content as your services evolve.</p>
                </div>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div x-data="{ open: 0 }">
                    <div class="card mb-3">
                        <button type="button" class="btn btn-link w-100 text-left d-flex justify-content-between align-items-center"
                            @click="open === 1 ? open = 0 : open = 1">
                            <span class="font-weight-bold">Do I need a prior appointment for diagnostics?</span>
                            <i class="icofont" :class="open === 1 ? 'icofont-minus' : 'icofont-plus'"></i>
                        </button>
                        <div x-show="open === 1" x-transition class="card-body pt-0">
                            <p class="mb-0">For most blood tests and basic scans, you can walk in. For specialized tests, our team will guide you on preparation and ideal timings.</p>
                        </div>
                    </div>

                    <div class="card mb-3">
                        <button type="button" class="btn btn-link w-100 text-left d-flex justify-content-between align-items-center"
                            @click="open === 2 ? open = 0 : open = 2">
                            <span class="font-weight-bold">Do you offer cashless insurance?</span>
                            <i class="icofont" :class="open === 2 ? 'icofont-minus' : 'icofont-plus'"></i>
                        </button>
                        <div x-show="open === 2" x-transition class="card-body pt-0">
                            <p class="mb-0">We support cashless / reimbursement for select insurance providers. Our front-desk team can help you with documentation and eligibility.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


