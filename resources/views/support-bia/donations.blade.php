@php
    $getSetting = function($key, $default = null) use ($settings) {
        $transKey = "site.donations_page.{$key}";
        if (App::getLocale() === 'zh' && Lang::has($transKey)) {
            return __($transKey);
        }
        return $settings[$key] ?? $default;
    };
@endphp
<x-layouts.app :title="$getSetting('hero_title', __('site.donations_page.hero_title'))" :description="$getSetting('hero_desc', __('site.donations_page.hero_desc'))">
<style>
.donations-hero { background: linear-gradient(135deg, #F8F2EA 0%, #EDE3D5 50%, #F0E8D8 100%); }
.section-label { font-family: 'Inter', sans-serif; font-size: 11px; font-weight: 600; letter-spacing: 0.2em; color: #D87C2E; text-transform: uppercase; }
.section-heading { font-family: 'Cormorant Garamond', serif; font-weight: 700; color: #2C2520; line-height: 1.15; }
.body-text { font-family: 'Inter', sans-serif; font-weight: 400; color: #5B524A; line-height: 1.75; }
.orange-divider { width: 60px; height: 2px; background: linear-gradient(to right, #D87C2E, rgba(216,124,46,0.2)); }
.bank-card {
    background: #fff;
    border-radius: 20px;
    border: 1px solid rgba(216,124,46,0.12);
    box-shadow: 0 4px 20px rgba(44, 37, 32, 0.02);
    transition: all 0.3s ease;
}
.bank-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 30px rgba(216, 124, 46, 0.06);
    border-color: rgba(216, 124, 46, 0.25);
}
.copy-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 4px 8px;
    background: #FFFBF7;
    border: 1px solid rgba(216, 124, 46, 0.2);
    border-radius: 6px;
    font-size: 11px;
    font-family: 'Inter', sans-serif;
    font-weight: 500;
    color: #D87C2E;
    cursor: pointer;
    transition: all 0.2s ease;
}
.copy-btn:hover {
    background: #D87C2E;
    color: #fff;
    border-color: #D87C2E;
}
</style>

<!-- ─── HERO BANNER ─── -->
<section class="donations-hero pt-8 sm:pt-12 pb-4 sm:pb-6 px-4 text-center relative overflow-hidden">
    <div class="absolute inset-0 pointer-events-none"></div>
    <div class="relative z-10 max-w-3xl mx-auto">
        <p class="section-label mb-2">{{ $getSetting('hero_label', __('site.donations_page.hero_label')) }}</p>
        <h1 class="section-heading text-4xl sm:text-6xl mb-3">{{ $getSetting('hero_title', __('site.donations_page.hero_title')) }} <span style="font-style:italic;color:#D87C2E;">{{ $getSetting('hero_title_italic', __('site.donations_page.hero_title_italic')) }}</span></h1>
        <div class="orange-divider mx-auto mb-4"></div>
        <p class="body-text text-base sm:text-lg max-w-2xl mx-auto">{{ $getSetting('hero_desc', __('site.donations_page.hero_desc')) }}</p>
    </div>
</section>

<!-- ─── INTRO SECTION ─── -->
<section class="bg-[#FDFBF7] pt-6 pb-4 px-4">
    <div class="max-w-[1000px] mx-auto">
        <div class="bg-[#FFFBF7] rounded-3xl p-6 md:p-8 border border-[rgba(216,124,46,0.15)] relative overflow-hidden">
            <div class="absolute top-0 right-0 p-8 opacity-10 pointer-events-none">
                <span class="font-serif text-9xl text-[#D87C2E]">“</span>
            </div>
            <p class="font-cormorant text-2xl md:text-3xl font-medium text-[#2C2520] italic leading-relaxed mb-4">
                {{ $getSetting('intro_quote', __('site.donations_page.intro_quote')) }}
            </p>
            <div class="flex items-center gap-3">
                <div class="w-8 h-[1px] bg-[#D87C2E]"></div>
                <span class="font-inter text-xs font-semibold uppercase tracking-wider text-[#D87C2E]">{{ $getSetting('intro_note', __('site.donations_page.intro_note')) }}</span>
            </div>
        </div>
    </div>
</section>

<!-- ─── BANK DETAILS GRID ─── -->
<section class="bg-[#FFFBF7] pt-4 pb-8 px-4 md:px-8">
    <div class="max-w-[1200px] mx-auto">
        <div class="text-center mb-6">
            <p class="section-label mb-2">{{ $getSetting('transfer_methods', __('site.donations_page.transfer_methods')) }}</p>
            <h2 class="section-heading text-3xl sm:text-4xl mb-2">{{ $getSetting('bank_accounts', __('site.donations_page.bank_accounts')) }}</h2>
            <div class="orange-divider mx-auto"></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            
            <!-- NEPAL -->
            <div class="bank-card p-8 flex flex-col justify-between" x-data="{ copied: null }">
                <div>
                    <div class="flex items-center justify-between mb-6">
                        <div class="flex items-center gap-3">
                            <span class="text-3xl">🇳🇵</span>
                            <h3 class="font-cormorant text-2xl font-bold text-[#2C2520]">{{ $getSetting('nepal_country', __('site.donations_page.banks.nepal.country')) }}</h3>
                        </div>
                        <span class="px-3 py-1 rounded bg-[#F8F2EA] text-[#D87C2E] font-inter text-xs font-semibold uppercase tracking-wider">{{ __('site.donations_page.local_int') }}</span>
                    </div>
                    <dl class="space-y-4 font-inter text-sm">
                        <div>
                            <dt class="text-xs font-semibold text-[#8A7860] uppercase tracking-wider">{{ __('site.donations_page.banks.nepal.acc_name_label') }}</dt>
                            <dd class="text-[#2C2520] font-medium mt-1">{{ $getSetting('nepal_acc_name', 'BIA Foundation') }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold text-[#8A7860] uppercase tracking-wider">{{ __('site.donations_page.banks.nepal.bank_name_label') }}</dt>
                            <dd class="text-[#2C2520] font-medium mt-1">{{ $getSetting('nepal_bank_name', 'Nepal Investment Bank Ltd.') }}</dd>
                        </div>
                        <div class="flex justify-between items-start">
                            <div>
                                <dt class="text-xs font-semibold text-[#8A7860] uppercase tracking-wider">{{ __('site.donations_page.banks.nepal.acc_num_label') }}</dt>
                                <dd class="text-[#2C2520] font-mono font-medium mt-1">{{ $getSetting('nepal_acc_num', '02401030255301') }}</dd>
                            </div>
                            <button @click="navigator.clipboard.writeText('{{ $getSetting('nepal_acc_num', '02401030255301') }}').then(() => { copied = 'acc'; setTimeout(() => copied = null, 2000) })" class="copy-btn">
                                <span x-show="copied !== 'acc'">{{ __('site.donations_page.copy') }}</span>
                                <span x-show="copied === 'acc'" class="text-[#2c963f]">{{ __('site.donations_page.copied') }}</span>
                            </button>
                        </div>
                        <div class="flex justify-between items-start">
                            <div>
                                <dt class="text-xs font-semibold text-[#8A7860] uppercase tracking-wider">{{ __('site.donations_page.banks.nepal.swift_label') }}</dt>
                                <dd class="text-[#2C2520] font-mono font-medium mt-1">{{ $getSetting('nepal_swift', 'NIBLNPKT') }}</dd>
                            </div>
                            <button @click="navigator.clipboard.writeText('{{ $getSetting('nepal_swift', 'NIBLNPKT') }}').then(() => { copied = 'swift'; setTimeout(() => copied = null, 2000) })" class="copy-btn">
                                <span x-show="copied !== 'swift'">{{ __('site.donations_page.copy') }}</span>
                                <span x-show="copied === 'swift'" class="text-[#2c963f]">{{ __('site.donations_page.copied') }}</span>
                            </button>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold text-[#8A7860] uppercase tracking-wider">{{ __('site.donations_page.banks.nepal.address_label') }}</dt>
                            <dd class="text-[#5B524A] mt-1">{{ $getSetting('nepal_address_val', __('site.donations_page.banks.nepal.address_val')) }}</dd>
                        </div>
                    </dl>
                </div>
            </div>

            <!-- SWITZERLAND -->
            <div class="bank-card p-8 flex flex-col justify-between" x-data="{ copied: null }">
                <div>
                    <div class="flex items-center justify-between mb-6">
                        <div class="flex items-center gap-3">
                            <span class="text-3xl">🇨🇭</span>
                            <h3 class="font-cormorant text-2xl font-bold text-[#2C2520]">{{ $getSetting('swiss_country', __('site.donations_page.banks.switzerland.country')) }}</h3>
                        </div>
                        <span class="px-3 py-1 rounded bg-[#F8F2EA] text-[#D87C2E] font-inter text-xs font-semibold uppercase tracking-wider">{{ __('site.donations_page.europe') }}</span>
                    </div>
                    <dl class="space-y-4 font-inter text-sm">
                        <div>
                            <dt class="text-xs font-semibold text-[#8A7860] uppercase tracking-wider">{{ __('site.donations_page.banks.switzerland.holder_label') }}</dt>
                            <dd class="text-[#2C2520] font-medium mt-1">{{ $getSetting('swiss_holder', 'B.I.A.') }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold text-[#8A7860] uppercase tracking-wider">{{ __('site.donations_page.banks.switzerland.bank_label') }}</dt>
                            <dd class="text-[#2C2520] font-medium mt-1">{{ $getSetting('swiss_bank', 'Postfinance') }}</dd>
                        </div>
                        <div class="flex justify-between items-start">
                            <div>
                                <dt class="text-xs font-semibold text-[#8A7860] uppercase tracking-wider">{{ __('site.donations_page.banks.switzerland.iban_label') }}</dt>
                                <dd class="text-[#2C2520] font-mono font-medium mt-1 text-xs break-all">{{ $getSetting('swiss_iban', 'CH04 0900 0000 6129 8575 4') }}</dd>
                            </div>
                            <button @click="navigator.clipboard.writeText('{{ str_replace(' ', '', $getSetting('swiss_iban', 'CH04 0900 0000 6129 8575 4')) }}').then(() => { copied = 'iban'; setTimeout(() => copied = null, 2000) })" class="copy-btn">
                                <span x-show="copied !== 'iban'">{{ __('site.donations_page.copy') }}</span>
                                <span x-show="copied === 'iban'" class="text-[#2c963f]">{{ __('site.donations_page.copied') }}</span>
                            </button>
                        </div>
                        <div class="flex justify-between items-start">
                            <div>
                                <dt class="text-xs font-semibold text-[#8A7860] uppercase tracking-wider">{{ __('site.donations_page.banks.switzerland.acc_num_label') }}</dt>
                                <dd class="text-[#2C2520] font-mono font-medium mt-1">{{ $getSetting('swiss_acc_num', '61-298575-4') }}</dd>
                            </div>
                            <button @click="navigator.clipboard.writeText('{{ $getSetting('swiss_acc_num', '61-298575-4') }}').then(() => { copied = 'acc'; setTimeout(() => copied = null, 2000) })" class="copy-btn">
                                <span x-show="copied !== 'acc'">{{ __('site.donations_page.copy') }}</span>
                                <span x-show="copied === 'acc'" class="text-[#2c963f]">{{ __('site.donations_page.copied') }}</span>
                            </button>
                        </div>
                        <div class="flex justify-between items-start">
                            <div>
                                <dt class="text-xs font-semibold text-[#8A7860] uppercase tracking-wider">{{ __('site.donations_page.banks.switzerland.swift_label') }}</dt>
                                <dd class="text-[#2C2520] font-mono font-medium mt-1">{{ $getSetting('swiss_swift', 'POFICHBEXXX') }}</dd>
                            </div>
                            <button @click="navigator.clipboard.writeText('{{ $getSetting('swiss_swift', 'POFICHBEXXX') }}').then(() => { copied = 'swift'; setTimeout(() => copied = null, 2000) })" class="copy-btn">
                                <span x-show="copied !== 'swift'">{{ __('site.donations_page.copy') }}</span>
                                <span x-show="copied === 'swift'" class="text-[#2c963f]">{{ __('site.donations_page.copied') }}</span>
                            </button>
                        </div>
                    </dl>
                </div>
            </div>

            <!-- GERMANY -->
            <div class="bank-card p-8 flex flex-col justify-between" x-data="{ copied: null }">
                <div>
                    <div class="flex items-center justify-between mb-6">
                        <div class="flex items-center gap-3">
                            <span class="text-3xl">🇩🇪</span>
                            <h3 class="font-cormorant text-2xl font-bold text-[#2C2520]">{{ $getSetting('germany_country', __('site.donations_page.banks.germany.country')) }}</h3>
                        </div>
                        <span class="px-3 py-1 rounded bg-[#F8F2EA] text-[#D87C2E] font-inter text-xs font-semibold uppercase tracking-wider">{{ __('site.donations_page.europe') }}</span>
                    </div>
                    <dl class="space-y-4 font-inter text-sm">
                        <div>
                            <dt class="text-xs font-semibold text-[#8A7860] uppercase tracking-wider">{{ __('site.donations_page.banks.germany.assoc_label') }}</dt>
                            <dd class="text-[#2C2520] font-medium mt-1">{{ $getSetting('germany_assoc', 'BIA Deutschland e.V.') }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold text-[#8A7860] uppercase tracking-wider">{{ __('site.donations_page.banks.germany.bank_label') }}</dt>
                            <dd class="text-[#2C2520] font-medium mt-1">{{ $getSetting('germany_bank', 'Mainzer Volksbank eG') }}</dd>
                        </div>
                        <div class="flex justify-between items-start">
                            <div>
                                <dt class="text-xs font-semibold text-[#8A7860] uppercase tracking-wider">{{ __('site.donations_page.banks.germany.iban_label') }}</dt>
                                <dd class="text-[#2C2520] font-mono font-medium mt-1 text-xs break-all">{{ $getSetting('germany_iban', 'DE56 5519 0000 0932 7960 14') }}</dd>
                            </div>
                            <button @click="navigator.clipboard.writeText('{{ str_replace(' ', '', $getSetting('germany_iban', 'DE56 5519 0000 0932 7960 14')) }}').then(() => { copied = 'iban'; setTimeout(() => copied = null, 2000) })" class="copy-btn">
                                <span x-show="copied !== 'iban'">{{ __('site.donations_page.copy') }}</span>
                                <span x-show="copied === 'iban'" class="text-[#2c963f]">{{ __('site.donations_page.copied') }}</span>
                            </button>
                        </div>
                        <div class="flex justify-between items-start">
                            <div>
                                <dt class="text-xs font-semibold text-[#8A7860] uppercase tracking-wider">{{ __('site.donations_page.banks.germany.bic_label') }}</dt>
                                <dd class="text-[#2C2520] font-mono font-medium mt-1">{{ $getSetting('germany_bic', 'MVBMDE55') }}</dd>
                            </div>
                            <button @click="navigator.clipboard.writeText('{{ $getSetting('germany_bic', 'MVBMDE55') }}').then(() => { copied = 'bic'; setTimeout(() => copied = null, 2000) })" class="copy-btn">
                                <span x-show="copied !== 'bic'">{{ __('site.donations_page.copy') }}</span>
                                <span x-show="copied === 'bic'" class="text-[#2c963f]">{{ __('site.donations_page.copied') }}</span>
                            </button>
                        </div>
                    </dl>
                </div>
            </div>

            <!-- AUSTRIA -->
            <div class="bank-card p-8 flex flex-col justify-between" x-data="{ copied: null }">
                <div>
                    <div class="flex items-center justify-between mb-6">
                        <div class="flex items-center gap-3">
                            <span class="text-3xl">🇦🇹</span>
                            <h3 class="font-cormorant text-2xl font-bold text-[#2C2520]">{{ $getSetting('austria_country', __('site.donations_page.banks.austria.country')) }}</h3>
                        </div>
                        <span class="px-3 py-1 rounded bg-[#F8F2EA] text-[#D87C2E] font-inter text-xs font-semibold uppercase tracking-wider">{{ __('site.donations_page.europe') }}</span>
                    </div>
                    <dl class="space-y-4 font-inter text-sm">
                        <div>
                            <dt class="text-xs font-semibold text-[#8A7860] uppercase tracking-wider">{{ __('site.donations_page.banks.austria.rep_label') }}</dt>
                            <dd class="text-[#2C2520] font-medium mt-1">{{ $getSetting('austria_rep', 'Sertshang Orphanage Austria') }}</dd>
                            <dd class="text-xs text-[#8A7860] italic mt-0.5">{{ $getSetting('austria_rep_sub', __('site.donations_page.banks.austria.rep_sub')) }}</dd>
                        </div>
                        <div class="flex justify-between items-start">
                            <div>
                                <dt class="text-xs font-semibold text-[#8A7860] uppercase tracking-wider">{{ __('site.donations_page.banks.austria.email_label') }}</dt>
                                <dd class="text-[#2C2520] font-medium mt-1">{{ $getSetting('austria_email', 'office@sertshang-orphanage.org') }}</dd>
                            </div>
                            <button @click="navigator.clipboard.writeText('{{ $getSetting('austria_email', 'office@sertshang-orphanage.org') }}').then(() => { copied = 'email'; setTimeout(() => copied = null, 2000) })" class="copy-btn">
                                <span x-show="copied !== 'email'">{{ __('site.donations_page.copy') }}</span>
                                <span x-show="copied === 'email'" class="text-[#2c963f]">{{ __('site.donations_page.copied') }}</span>
                            </button>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold text-[#8A7860] uppercase tracking-wider">{{ __('site.donations_page.banks.austria.acc_name_label') }}</dt>
                            <dd class="text-[#2C2520] font-medium mt-1">{{ $getSetting('austria_acc_name', 'Sertshang Orphanage Austria') }}</dd>
                        </div>
                        <div class="flex justify-between items-start">
                            <div>
                                <dt class="text-xs font-semibold text-[#8A7860] uppercase tracking-wider">{{ __('site.donations_page.banks.austria.iban_label') }}</dt>
                                <dd class="text-[#2C2520] font-mono font-medium mt-1 text-xs break-all">{{ $getSetting('austria_iban', 'AT10 1200 0512 6180 9601') }}</dd>
                            </div>
                            <button @click="navigator.clipboard.writeText('{{ str_replace(' ', '', $getSetting('austria_iban', 'AT10 1200 0512 6180 9601')) }}').then(() => { copied = 'iban'; setTimeout(() => copied = null, 2000) })" class="copy-btn">
                                <span x-show="copied !== 'iban'">{{ __('site.donations_page.copy') }}</span>
                                <span x-show="copied === 'iban'" class="text-[#2c963f]">{{ __('site.donations_page.copied') }}</span>
                            </button>
                        </div>
                        <div class="flex justify-between items-start">
                            <div>
                                <dt class="text-xs font-semibold text-[#8A7860] uppercase tracking-wider">{{ __('site.donations_page.banks.austria.swift_label') }}</dt>
                                <dd class="text-[#2C2520] font-mono font-medium mt-1">{{ $getSetting('austria_swift', 'BKAUATWW') }}</dd>
                            </div>
                            <button @click="navigator.clipboard.writeText('{{ $getSetting('austria_swift', 'BKAUATWW') }}').then(() => { copied = 'swift'; setTimeout(() => copied = null, 2000) })" class="copy-btn">
                                <span x-show="copied !== 'swift'">{{ __('site.donations_page.copy') }}</span>
                                <span x-show="copied === 'swift'" class="text-[#2c963f]">{{ __('site.donations_page.copied') }}</span>
                            </button>
                        </div>
                    </dl>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ─── BIA ABOUT INFO ─── -->
<section class="bg-white pt-6 pb-10 px-4 md:px-8">
    <div class="max-w-[900px] mx-auto border-t border-[rgba(216,124,46,0.15)] pt-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-10 items-start">
            <div class="md:col-span-1">
                <h3 class="font-cormorant text-3xl font-bold text-[#2C2520] mb-4">{{ $getSetting('about_title', __('site.donations_page.about_title')) }}</h3>
                <div class="orange-divider"></div>
            </div>
            <div class="md:col-span-2 space-y-4">
                <p class="body-text text-sm">
                    {{ $getSetting('about_p1', __('site.donations_page.about_p1')) }}
                </p>
                <p class="body-text text-sm">
                    {{ $getSetting('about_p2', __('site.donations_page.about_p2')) }}
                </p>
            </div>
        </div>
    </div>
</section>
</x-layouts.app>
