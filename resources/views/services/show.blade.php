@extends('layouts.app')

@section('title', $service['title'] . ' - Service Details | DS Healthcare')

@section('content')
<section class="bg-white">
    {{-- Hero with background image --}}
    <div class="relative w-full h-64 md:h-72 lg:h-80 overflow-hidden">
        <div class="absolute inset-0">
            <img src="{{ asset($service['main_image'] ?? $service['image']) }}" alt="{{ $service['title'] }}" class="w-full h-full object-cover">
        </div>
        <div class="absolute inset-0 bg-gradient-to-r from-white/95 via-white/85 to-white/70"></div>
        <div class="container relative z-10 mx-auto px-4 h-full">
            <div class="flex h-full items-center">
                <div class="space-y-3 md:space-y-4 max-w-3xl">
                    <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-[#6BA0B8]">Service Details</h1>
                    <nav class="breadcrumb flex items-center gap-2 text-base md:text-lg text-[#334155] font-medium">
                        <a href="{{ url('/') }}" class="hover:text-[#0F172A] transition-colors no-underline">Home</a>
                        <span class="text-[#334155]">~</span>
                        <span class="text-[#6BA0B8]">Service Details</span>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <div class="container mx-auto px-4 py-12 md:py-16">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
            {{-- Sidebar --}}
            <aside class="order-last lg:order-first space-y-6">
                {{-- Search --}}
                <div class="p-3 rounded-xl border border-[#E2E8F0] shadow-sm bg-[#F8FAFC]">
                    <h3 class="text-md font-semibold text-[#0F172A] mb-3">Search Here</h3>
                    <div class="relative">
                        <input type="text" placeholder="Search" class="w-full rounded-lg border border-[#E2E8F0] px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#6BA0B8]/30 focus:border-[#6BA0B8]">
                        <i class="icofont-search-2 absolute right-3 top-1/2 -translate-y-1/2 text-[#2563EB]"></i>
                    </div>
                </div>

                {{-- Service Category - Show only relevant category --}}
                @if($relevantServices && count($relevantServices) > 0)
                <div class="p-4 rounded-xl border border-[#E2E8F0] shadow-sm bg-[#F8FAFC]">
                    <h3 class="text-lg font-semibold text-[#0F172A] mb-4">{{ $categoryTitle }}</h3>
                    <div class="space-y-3">
                        @foreach($relevantServices as $serviceItem)
                            <a href="{{ route('services.show', $serviceItem['slug']) }}" class="block w-full text-left px-4 py-2 rounded-lg bg-white border {{ $service['slug'] === $serviceItem['slug'] ? 'border-[#0D9488] bg-[#ECFEFF]' : 'border-[#D1E7EF] hover:border-[#6BA0B8] hover:bg-[#ECFEFF]' }} text-[#0F172A] font-semibold transition-colors flex items-center justify-between no-underline">
                                <span>{{ $serviceItem['title'] }}</span>
                                <i class="icofont-simple-right text-[#0D9488]"></i>
                            </a>
                        @endforeach
                    </div>
                </div>
                @endif

                {{-- Other Services --}}
                @if($otherServices && count($otherServices) > 0)
                <div class="p-4 rounded-xl border border-[#E2E8F0] shadow-sm bg-[#F8FAFC]">
                    <h3 class="text-lg font-semibold text-[#0F172A] mb-4">Other Services</h3>
                    <div class="space-y-4">
                        @foreach($otherServices as $other)
                            <a href="{{ route('services.show', $other['slug']) }}" class="flex gap-3 items-center group no-underline">
                                <div class="w-16 h-16 rounded-lg overflow-hidden bg-[#E2E8F0] flex-shrink-0">
                                    <img src="{{ asset($other['image']) }}" alt="{{ $other['title'] }}" class="w-full h-full object-cover">
                                </div>
                                <div class="flex flex-col">
                                    <div class="text-sm font-semibold text-[#6BA0B8] leading-snug group-hover:text-[#4F8AA5] transition-colors line-clamp-2">
                                        {{ $other['title'] }}
                                    </div>
                                    <div class="text-xs text-[#334155] mt-1 line-clamp-1">
                                        {{ $other['description'] }}
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
                @endif

                {{-- Business Hours --}}
                <div class="p-4 rounded-xl border border-[#E2E8F0] shadow-sm bg-[#F8FAFC]">
                    <h3 class="text-lg font-semibold text-[#0F172A] mb-4">Business Hours</h3>
                    <div class="space-y-2 text-sm text-[#334155]">
                        <div class="flex justify-between">
                            <span>Mon-Thurs</span>
                            <span class="font-medium">8:00 AM - 5:00 PM</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Fri-Sat</span>
                            <span class="font-medium">8:00 AM - 3:00 PM</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Sun</span>
                            <span class="font-medium">Closed</span>
                        </div>
                    </div>
                </div>

                {{-- Popular Tags --}}
                <div class="p-5 rounded-xl border border-[#E2E8F0] shadow-sm bg-[#F8FAFC]">
                    <h3 class="text-lg font-semibold text-[#0F172A] mb-4">Popular Tags</h3>
                    <div class="flex flex-wrap gap-3">
                        @foreach(['Healthcare','Medical','Treatment','Surgery','Doctors','Medicine','Clinic','Hospital','Wellness','Diagnosis'] as $tag)
                            <span class="px-3 py-1.5 rounded-full bg-white border border-[#E2E8F0] text-sm text-[#334155] hover:border-[#6BA0B8] hover:text-[#6BA0B8] transition-colors cursor-pointer">{{ $tag }}</span>
                        @endforeach
                    </div>
                </div>
            </aside>

            {{-- Main Content --}}
            <article class="lg:col-span-2">
                {{-- Service Header --}}
                <header class="mb-8">
                    <h1 class="text-3xl md:text-4xl lg:text-5xl font-bold text-[#0F172A] mb-4">{{ $service['title'] }}</h1>
                    
                    <div class="text-lg text-[#334155] mb-6 leading-relaxed">
                        {{ $service['full_description'] ?? $service['description'] }}
                    </div>

                    @if(isset($service['main_image']))
                        <div class="rounded-xl overflow-hidden mb-6 max-h-[420px]">
                            <img
                                src="{{ asset($service['main_image']) }}"
                                alt="{{ $service['title'] }}"
                                class="w-full h-full object-cover"
                            >
                        </div>
                    @endif
                </header>

                {{-- Service Content --}}
                <div class="prose prose-lg max-w-none text-[#334155] leading-relaxed mb-8">
                    <h2 class="text-2xl font-bold text-[#0F172A] mb-4">Essential Healthcare Is Directed To Provide A Quick Fix</h2>
                    <p class="mb-4">
                        It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout. The point of using Lorem Ipsum is that it has a more-or-less normal distribution of letters, as opposed to using 'Content here, content here', making it look like readable English.
                    </p>
                    <p class="mb-6">
                        Many desktop publishing packages and web page editors now use Lorem Ipsum as their default model text, and a search for 'lorem ipsum' will uncover many web sites still in their infancy. Various versions have evolved over the years, sometimes by accident, sometimes on purpose.
                    </p>

                    @if(isset($service['benefits']) && count($service['benefits']) > 0)
                    <div class="space-y-3 mb-6">
                        @foreach($service['benefits'] as $benefit)
                            <div class="flex items-start gap-3">
                                <div class="flex-shrink-0 w-6 h-6 rounded-full bg-[#DC2626] flex items-center justify-center mt-0.5">
                                    <i class="icofont-check-circled text-white text-xs"></i>
                                </div>
                                <p class="text-[#334155]">{{ $benefit }}</p>
                            </div>
                        @endforeach
                    </div>
                    @endif

                    <h2 class="text-2xl font-bold text-[#0F172A] mb-4 mt-8">We Are Happy To Offer You Healthy Lifestyle</h2>
                    <p>
                        It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout. The point of using Lorem Ipsum is that it has a more-or-less normal distribution of letters, as opposed to using 'Content here, content here', making it look like readable English.
                    </p>
                </div>

                {{-- Book Appointment CTA --}}
                <section class="mt-12 p-8 bg-gradient-to-r from-[#6BA0B8] to-[#4F8AA5] rounded-lg text-white text-center">
                    <h2 class="text-2xl font-bold mb-3">Need medical advice?</h2>
                    <p class="mb-6 text-white/90">
                        If you are experiencing any of these symptoms, book an appointment with our specialists at DS Healthcare.
                    </p>
                    <a href="{{ route('landing') }}#appointment-faq" class="inline-flex items-center gap-2 bg-[#0D9488] hover:bg-[#0F766E] active:bg-[#115E59] disabled:bg-[#94A3B8] disabled:text-[#E5E7EB] text-white font-semibold px-6 py-3 rounded-lg transition-colors duration-200 no-underline">
                        Book an Appointment
                        <i class="icofont-simple-right"></i>
                    </a>
                </section>
            </article>
        </div>
    </div>
</section>
@endsection

