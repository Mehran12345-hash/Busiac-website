@props([
    'eyebrow' => null,
    'title',
    'description' => null,
    'center' => false,
    'dark' => false,
])

<div class="max-w-3xl mb-12 {{ $center ? 'mx-auto text-center' : '' }}" data-reveal>
    @if($eyebrow)
        <span class="eyebrow-pill {{ $dark ? 'eyebrow-pill--dark' : '' }}">
            <span class="eyebrow-dot"></span>
            {{ $eyebrow }}
        </span>
    @endif

    <h2 class="font-display text-3xl sm:text-4xl lg:text-[44px] font-extrabold tracking-tight leading-[1.12] mt-5 {{ $dark ? 'text-white' : 'text-[#0f172a]' }}">
        {!! $title !!}
    </h2>

    @if($description)
        <p class="mt-4 text-base sm:text-lg leading-relaxed {{ $dark ? 'text-[#d1d5db]' : 'text-[#4b5563]' }} {{ $center ? 'mx-auto max-w-2xl' : 'max-w-2xl' }}">
            {{ $description }}
        </p>
    @endif
</div>
