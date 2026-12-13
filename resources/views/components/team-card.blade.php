@props(['member'])

<article class="agency-card overflow-hidden flex flex-col justify-between group" data-stagger-item>
    <div>
        <div class="relative aspect-[4/3] bg-gradient-to-br from-[#0f172a] via-[#1e293b] to-[#0b1120] overflow-hidden border-b border-[#e5e7eb] flex items-center justify-center p-6">
            <div class="absolute inset-0 opacity-20" style="background-image: radial-gradient(circle at 75% 25%, rgba(59,130,246,0.55), transparent 60%);"></div>
            <div class="relative z-10 flex flex-col items-center text-center gap-3 transition-transform duration-500 group-hover:scale-105">
                <div class="w-20 h-20 rounded-2xl bg-white/10 backdrop-blur-md border border-white/20 flex items-center justify-center text-white shadow-lg">
                    <i data-lucide="users" class="w-9 h-9 text-[#93c5fd]"></i>
                </div>
                <span class="px-3 py-1 rounded-full text-[11px] font-semibold bg-white/10 text-[#e5e7eb] border border-white/15">
                    {{ $member['status'] ?? 'Verified Profile Slot' }}
                </span>
            </div>
        </div>

        <div class="p-6 sm:p-7">
            <p class="text-xs font-bold uppercase tracking-wider text-[rgb(59,130,246)]">
                {{ $member['location'] ?? 'United Kingdom & Pakistan' }}
            </p>
            <h3 class="font-display text-xl font-bold text-[#0f172a] mt-1.5">
                {{ $member['role'] }}
            </h3>
            <p class="mt-3 text-sm text-[#4b5563] leading-relaxed">
                {{ $member['summary'] }}
            </p>

            @if(!empty($member['focus']))
                <div class="flex flex-wrap gap-1.5 mt-5">
                    @foreach($member['focus'] as $skill)
                        <span class="px-2.5 py-1 rounded-md text-[11px] font-semibold bg-[#f3f4f6] text-[#374151] border border-[#e5e7eb]">
                            {{ $skill }}
                        </span>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <div class="px-6 sm:px-7 py-4 border-t border-[#e5e7eb] bg-[#f8fafc] flex items-center justify-between">
        <span class="text-xs font-medium text-[#6b7280]">BUSIAC Multidisciplinary Team</span>
        @if(!empty($member['linkedin']))
            <a href="{{ $member['linkedin'] }}" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn profile" class="text-[#0f172a] hover:text-[rgb(59,130,246)] transition-colors">
                <x-social-icon name="LinkedIn" />
            </a>
        @else
            <a href="{{ route('contact') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#0f172a] hover:text-[rgb(59,130,246)] transition-colors">
                Connect
                <i data-lucide="arrow-up-right" class="w-3.5 h-3.5"></i>
            </a>
        @endif
    </div>
</article>
