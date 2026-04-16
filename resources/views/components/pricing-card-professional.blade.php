@props([
    'title' => 'Professional',
    'price',
    'priceUnit' => '/Per month',
    'description' => 'The perfect way To get started & get used',
    'features' => [],
    'height' => '',
    'width' => '',
    'showBadge' => true,
    'badgeText' => 'Popular',
])

<div class="rounded-2xl bg-white shadow-md p-6 relative transition-all duration-300 hover:-translate-y-2 hover:shadow-xl {{ $height }} {{ $width }}">
    @if($showBadge)
    {{-- Popular Badge --}}
    <div class="absolute top-4 right-4 bg-[#0F766E] text-white text-xs font-semibold px-2.5 py-1 rounded">
        {{ $badgeText }}
    </div>
    @endif
    <div class="text-xl font-bold text-[#0D9488] mb-3">{{ $title }}</div>
    <div class="mb-3">
        <span class="text-3xl font-bold text-slate-800">${{ $price }}</span>
        <span class="text-m text-slate-500 ml-1">{{ $priceUnit }}</span>
    </div>
    <p class="text-m text-slate-500 py-2">{{ $description }}</p>
    
    <div class="mb-5">
        <h4 class="text-xs font-bold text-slate-800 mb-4">Our Best Features:</h4>
        <ul class="space-y-5">
            @foreach($features as $feature)
            <li class="flex items-center gap-1.5 text-m text-slate-500">
                <svg class="w-3.5 h-3.5 text-[#0D9488] flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>
                {{ $feature }}
            </li>
            @endforeach
        </ul>
    </div>
    <button class="w-full py-2.5 bg-[#0D9488] text-white text-lg font-semibold rounded-lg hover:bg-[#0F766E] transition-colors">
        Choose This Plan
    </button>
</div>

