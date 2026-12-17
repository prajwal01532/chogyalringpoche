<x-layouts.app :title="$project->title" :description="is_array($project->description) ? ($project->description[0] ?? '') : $project->description">
<style>
.detail-hero { background: linear-gradient(135deg, #F8F2EA 0%, #EDE3D5 50%, #F0E8D8 100%); }
.section-label { font-family: 'Inter', sans-serif; font-size: 11px; font-weight: 600; letter-spacing: 0.2em; color: #D87C2E; text-transform: uppercase; }
.section-heading { font-family: 'Cormorant Garamond', serif; font-weight: 300; color: rgb(44, 37, 32); line-height: 1.15; }
.body-text { font-family: 'Inter', sans-serif; font-weight: 400; color: #5B524A; line-height: 1.8; }
.orange-divider { width: 50px; height: 2px; background: linear-gradient(to right, #D87C2E, rgba(216,124,46,0.2)); }
.metadata-card {
    background: #fff;
    border-radius: 16px;
    border: 1px solid rgba(216,124,46,0.15);
    box-shadow: 0 10px 30px rgba(0,0,0,0.02);
}
.sidebar-link {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 16px;
    border-radius: 10px;
    font-family: 'Inter', sans-serif;
    font-size: 13px;
    font-weight: 500;
    color: #5B524A;
    text-decoration: none;
    transition: all 0.3s ease;
    border: 1px solid transparent;
}
.sidebar-link:hover, .sidebar-link.active {
    background: #FFFBF7;
    color: #D87C2E;
    border-color: rgba(216,124,46,0.15);
    padding-left: 20px;
}
.back-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-family: 'Inter', sans-serif;
    font-size: 12px;
    font-weight: 600;
    letter-spacing: 0.1em;
    color: #5B524A;
    text-transform: uppercase;
    text-decoration: none;
    transition: all 0.3s ease;
}
.back-btn:hover {
    color: #D87C2E;
    gap: 12px;
}
</style>

<!-- ─── DETAIL HERO ─── -->
<section class="detail-hero pt-8 sm:pt-12 pb-4 sm:pb-6 px-4 relative overflow-hidden">
    <div class="absolute inset-0 pointer-events-none"></div>
    <div class="relative z-10 max-w-5xl mx-auto">
        <div class="mb-3">
            <a href="{{ route('project') }}" class="back-btn">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
                Back to Projects
            </a>
        </div>
        <p class="section-label mb-1.5">{{ $project['badge'] }}</p>
        <h1 class="section-heading text-3xl sm:text-4xl lg:text-5xl mb-3">{{ $project['title'] }}</h1>
        <p class="body-text text-base sm:text-lg italic text-[#D87C2E] max-w-3xl">{{ $project['tagline'] }}</p>
    </div>
</section>

<!-- ─── MAIN CONTENT ─── -->
<section class="bg-[#FDFBF7] pt-8 sm:pt-10 pb-16 sm:pb-20 px-4 sm:px-6 lg:px-8">
    <div class="max-w-5xl mx-auto">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
            
            <!-- LEFT COLUMN: CONTENT -->
            <div class="lg:col-span-2 space-y-8">
                <!-- Large Image -->
                <div class="rounded-2xl overflow-hidden border border-rgba(216,124,46,0.15) shadow-md" style="height: 380px;">
                    <img src="{{ $project->image_url }}" alt="{{ $project['title'] }}" class="w-100 h-100 object-cover w-full h-full" />
                </div>
                
                <!-- Description Paragraphs -->
                <div class="space-y-6">
                    <h2 class="font-cormorant text-3xl font-bold text-[#2C2520] mb-2">About the Program</h2>
                    <div class="orange-divider mb-6"></div>
                    @foreach($project['description'] as $paragraph)
                        <p class="body-text text-base">{{ $paragraph }}</p>
                    @endforeach
                </div>
            </div>

            <!-- RIGHT COLUMN: SIDEBAR -->
            <div class="space-y-8 lg:sticky lg:top-[100px] h-fit">
                <!-- Project Details Card -->
                <div class="metadata-card p-6">
                    <h3 class="font-cormorant text-2xl font-bold text-[#2C2520] mb-4">Project Overview</h3>
                    <hr class="border-[#EDE3D5] mb-4"/>
                    <dl class="space-y-4">
                        @foreach($project['details'] as $label => $value)
                            <div>
                                <dt class="font-inter text-xs font-semibold text-[#D87C2E] uppercase tracking-wider">{{ $label }}</dt>
                                <dd class="font-inter text-sm text-[#5B524A] mt-1 break-words leading-normal">{{ $value }}</dd>
                            </div>
                        @endforeach
                    </dl>
                    
                    <div class="mt-8">
                        <a href="https://shop.biainstitute.org/donation" target="_blank" style="display:flex;align-items:center;justify-content:center;padding:12px;background:#D87C2E;color:#fff;border-radius:8px;font-family:'Inter',sans-serif;font-size:13px;font-weight:600;letter-spacing:0.1em;text-transform:uppercase;text-decoration:none;transition:all 0.3s;" onmouseover="this.style.background='#b86c28'" onmouseout="this.style.background='#D87C2E'">Support Project</a>
                    </div>
                </div>

                <!-- Navigation Sidebar -->
                <div class="space-y-3">
                    <h4 class="font-cormorant text-xl font-bold text-[#2C2520] px-4">Other Institutes</h4>
                    <div class="flex flex-col gap-1">
                        @foreach($allProjects as $key => $otherProject)
                            <a href="{{ route('project.detail', $key) }}" class="sidebar-link {{ $slug === $key ? 'active' : '' }}">
                                <div class="w-1.5 h-1.5 rounded-full bg-[#D87C2E] opacity-0 transition-opacity duration-300 {{ $slug === $key ? 'opacity-100' : '' }}"></div>
                                {{ $otherProject['title'] }}
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ─── CTA BANNER ─── -->
<section class="relative bg-black py-16 sm:py-20 px-4 text-center overflow-hidden">
    <img src="{{ asset('images/banner.png') }}" alt="Prayer Flags" class="absolute inset-0 w-full h-full object-cover" />
    <div class="absolute inset-0 bg-black/70"></div>
    <div class="relative z-10 max-w-2xl mx-auto space-y-4">
        <h2 class="font-['Cormorant_Garamond',serif] text-3xl sm:text-4xl font-bold text-white leading-tight">Help Us Expand Vocational Training</h2>
        <p class="font-['Inter',sans-serif] text-sm text-white/80 leading-relaxed max-w-xl mx-auto">
            Every hand-knotted carpet, painted thangka, or package of incense represents dignity and financial independence.
        </p>
        <div class="flex flex-row items-center justify-center gap-4 pt-2">
            <a href="https://shop.biainstitute.org/donation" target="_blank" class="inline-flex items-center px-6 py-2.5 bg-[#D87C2E] text-white rounded-md font-['Inter',sans-serif] text-xs font-semibold tracking-wider uppercase transition-colors hover:bg-[#b86c28]">Donate Now</a>
            <a href="{{ route('project') }}" class="inline-flex items-center px-6 py-2.5 border border-white/40 text-white rounded-md font-['Inter',sans-serif] text-xs font-semibold tracking-wider uppercase transition-colors hover:border-white">All Projects</a>
        </div>
    </div>
</section>

</x-layouts.app>
