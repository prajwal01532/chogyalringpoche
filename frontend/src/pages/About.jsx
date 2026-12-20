import { Link } from 'react-router-dom'
import { useApi } from '../lib/useApi'
import { useT } from '../lib/i18n'
import { useHead } from '../lib/useHead'
import NotFound from './NotFound'

// resources/views/livewire/about.blade.php + app/Livewire/About.php (texts come from GET /api/v1/pages/about,
// where the view's $getSetting closure runs).
export default function About() {
  const t = useT()
  const { data, loading, error } = useApi('/pages/about')
  useHead({
    title: data?.title || 'About Chogyal Rinpoche - Wisdom & Compassion',
    description: data?.description || 'Learn about Chogyal Rinpoche’s life journey, the East-West legacy, and the humanitarian work of the BIA Foundation and Sertshang Home.',
  })

  if (error?.status === 404) return <NotFound />
  if (loading || !data) return <div className="page-loading">…</div>

  const s = data.texts
  const img = (key, fallback) => s[key] ?? fallback

  return (
    <div>
      <div className="bg-[#FDFBF7] min-h-screen text-[#2C2520] font-['Inter',sans-serif] overflow-x-hidden">

        {/* ─── HERO SECTION ─── */}
        <section className="relative bg-[#FDFBF7] pt-3 sm:pt-10 lg:pt-12 pb-3 sm:pb-6 lg:pb-8 px-4 sm:px-6 overflow-hidden">

          <div className="max-w-[1200px] mx-auto grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-16 items-center relative">
            {/* Left Info Pane */}
            <div className="lg:col-span-6 space-y-2 sm:space-y-5">
              <span className="text-[10px] sm:text-xs font-semibold tracking-[0.18em] text-[#D87C2E] uppercase">{s.about_subtitle}</span>
              <h1 className="font-['Cormorant_Garamond',serif] text-[28px] xs:text-[32px] sm:text-7xl font-medium leading-[1.1] text-[#2C2520]" dangerouslySetInnerHTML={{ __html: s.about_name_html }} />
              <p className="font-['Cormorant_Garamond',serif] italic text-lg sm:text-3xl text-[#D87C2E] font-medium">
                {s.about_titles}
              </p>
              <div className="h-[1.5px] bg-[#D87C2E] w-12 sm:w-16 my-1 sm:my-0"></div>
              <p className="text-base text-[#5C5248] leading-relaxed max-w-md">
                {s.about_birth_info}
              </p>
            </div>

            {/* Right Image Pane */}
            <div className="lg:col-span-6 relative flex justify-center lg:justify-end">
              <div className="w-full max-w-[420px] h-[280px] sm:h-[460px] rounded-2xl sm:rounded-[2.5rem] overflow-hidden shadow-xl sm:shadow-2xl">
                <img src={img('about_bio_image', '/images/chogyal-rinpoche-compassion.png')} alt={s.about_bio_quote_author} className="w-full h-full object-cover" />
              </div>
            </div>
          </div>
        </section>

        {/* ─── BIOGRAPHY INTRO ─── */}
        <section id="biography" className="pt-4 sm:pt-6 lg:pt-8 pb-8 sm:pb-12 lg:pb-14 px-6 max-w-[1200px] mx-auto grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-16 items-start">
          {/* Biography Body */}
          <div className="lg:col-span-8 space-y-5 text-[#5C5248] text-base leading-relaxed">
            <p className="first-letter:font-['Cormorant_Garamond',serif] first-letter:float-left first-letter:text-[4.8rem] first-letter:leading-[0.8] first-letter:pt-[6px] first-letter:pr-[12px] first-letter:font-bold first-letter:text-[#D87C2E]">
              {s.about_bio_p1}
            </p>
            <p>
              {s.about_bio_p2}
            </p>
          </div>

          {/* Quote */}
          <div className="lg:col-span-4 border-l-2 border-[#D87C2E] pl-6 space-y-3 lg:pt-2">
            <blockquote className="font-['Cormorant_Garamond',serif] text-2xl sm:text-3xl italic text-[#2C2520] font-light leading-snug">
              &ldquo;{s.about_bio_quote}&rdquo;
            </blockquote>
            <p className="text-xs font-bold tracking-widest text-[#D87C2E] uppercase">&mdash; {s.about_bio_quote_author}</p>
          </div>
        </section>

        {/* ─── MONASTIC TRAINING & EDUCATION ─── */}
        <section className="py-8 sm:py-12 lg:py-14 bg-[#FAF8F5] border-t border-b border-[#2C2520]/[0.08] px-6">
          <div className="max-w-[1200px] mx-auto space-y-10">
            <div className="text-center space-y-3">
              <span className="text-xs font-semibold tracking-[0.25em] text-[#D87C2E] uppercase font-['Inter',sans-serif]">{s.about_monastic_heading}</span>
              <div className="h-[1.5px] bg-[#D87C2E] w-16 mx-auto"></div>
            </div>

            <div className="grid grid-cols-1 md:grid-cols-3 gap-8">
              {/* Card 1 */}
              <div className="bg-white rounded-xl overflow-hidden shadow-sm">
                <div className="aspect-[4/3]">
                  <img src={img('about_monastic_c1_image', '/images/projects/nepal_buddhist_association.png')} alt={s.about_monastic_c1_title} className="w-full h-full object-cover" />
                </div>
                <div className="p-6 space-y-2">
                  <svg className="w-6 h-6 text-[#D87C2E]" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.6"><path d="M12 2l3 4H9l3-4z" /><path d="M6 9h12v2H6z" /><path d="M7 11v9M11 11v9M13 11v9M17 11v9" /><path d="M4 20h16" /></svg>
                  <h3 className="font-['Cormorant_Garamond',serif] text-xl font-bold text-[#2C2520]">{s.about_monastic_c1_title}</h3>
                  <p className="text-sm text-[#5C5248] leading-relaxed">
                    {s.about_monastic_c1_desc}
                  </p>
                </div>
              </div>

              {/* Card 2 */}
              <div className="bg-white rounded-xl overflow-hidden shadow-sm">
                <div className="aspect-[4/3]">
                  <img src={img('about_monastic_c2_image', '/images/projects/nepal_buddhist_nunnery.png')} alt={s.about_monastic_c2_title} className="w-full h-full object-cover" />
                </div>
                <div className="p-6 space-y-2">
                  <svg className="w-6 h-6 text-[#D87C2E]" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.6"><path d="M2 5c3-1.5 6-1.5 9 0v14c-3-1.5-6-1.5-9 0V5z" /><path d="M22 5c-3-1.5-6-1.5-9 0v14c3-1.5 6-1.5 9 0V5z" /></svg>
                  <h3 className="font-['Cormorant_Garamond',serif] text-xl font-bold text-[#2C2520]">{s.about_monastic_c2_title}</h3>
                  <p className="text-sm text-[#5C5248] leading-relaxed">
                    {s.about_monastic_c2_desc}
                  </p>
                </div>
              </div>

              {/* Card 3 */}
              <div className="bg-white rounded-xl overflow-hidden shadow-sm">
                <div className="aspect-[4/3]">
                  <img src={img('about_monastic_c3_image', '/images/projects/repa_retreat.png')} alt={s.about_monastic_c3_title} className="w-full h-full object-cover" />
                </div>
                <div className="p-6 space-y-2">
                  <svg className="w-6 h-6 text-[#D87C2E]" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.6"><path d="M3 20l6-10 4 6 3-4 5 8H3z" /></svg>
                  <h3 className="font-['Cormorant_Garamond',serif] text-xl font-bold text-[#2C2520]">{s.about_monastic_c3_title}</h3>
                  <p className="text-sm text-[#5C5248] leading-relaxed">
                    {s.about_monastic_c3_desc}
                  </p>
                </div>
              </div>
            </div>
          </div>
        </section>

        {/* ─── MERGING EAST & WEST ─── */}
        <section className="py-8 sm:py-12 lg:py-14 px-6 max-w-[1200px] mx-auto grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-16 items-center">
          {/* Image Left */}
          <div className="lg:col-span-6 relative">
            <div className="aspect-[4/3] rounded-2xl overflow-hidden shadow-xl">
              <img src={img('about_east_west_image', '/images/first.png')} alt={s.about_bio_quote_author} className="w-full h-full object-cover" />
            </div>
          </div>

          {/* Text Right */}
          <div className="lg:col-span-6 space-y-4">
            <span className="text-xs font-semibold tracking-[0.2em] text-[#D87C2E] uppercase font-['Inter',sans-serif]">{s.about_east_west_title}</span>
            <p className="text-base text-[#5C5248] leading-relaxed">
              {s.about_east_west_desc}
            </p>
            <Link to="/blogs" className="inline-block font-semibold text-[#D87C2E] hover:text-[#C36720] transition text-sm tracking-wide underline underline-offset-4">
              {s.about_east_west_link}
            </Link>
          </div>
        </section>

        {/* ─── HUMANITARIAN WORK ─── */}
        <section id="our-story" className="py-8 sm:py-12 lg:py-14 bg-[#FAF8F5] border-t border-b border-[#2C2520]/[0.08] px-6">
          <div className="max-w-[1200px] mx-auto space-y-10">
            <div className="text-center space-y-3">
              <span className="text-xs font-semibold tracking-[0.25em] text-[#D87C2E] uppercase font-['Inter',sans-serif]">{s.about_humanitarian_heading}</span>
              <div className="h-[1.5px] bg-[#D87C2E] w-16 mx-auto"></div>
            </div>

            <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
              {/* BIA Foundation (tall card) */}
              <div className="bg-white rounded-xl overflow-hidden shadow-sm flex flex-col group">
                <Link to="/project/bia-institute" className="aspect-[4/3] block overflow-hidden">
                  <img src={img('about_bia_image', '/images/bia.jpg')} alt={s.about_bia_title} className="w-full h-full object-cover group-hover:scale-105 transition duration-500" />
                </Link>
                <div className="p-6 space-y-2 flex flex-col flex-1">
                  <svg className="w-6 h-6 text-[#D87C2E]" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.6"><path d="M12 21c-4-2.5-7-5.5-7-9a5 5 0 0 1 7-4.6A5 5 0 0 1 19 12c0 3.5-3 6.5-7 9z" /></svg>
                  <h3 className="font-['Cormorant_Garamond',serif] text-lg font-bold text-[#2C2520] leading-snug">
                    <Link to="/project/bia-institute" className="hover:text-[#D87C2E] transition-colors">
                      {s.about_bia_title}
                    </Link>
                    <span className="block font-['Inter',sans-serif] font-normal text-sm text-[#7E7367]">{s.about_bia_subtitle}</span>
                  </h3>
                  <p className="text-sm text-[#5C5248] leading-relaxed flex-1">
                    {s.about_bia_desc}
                  </p>
                  <Link to="/project/bia-institute" className="text-xs font-bold text-[#D87C2E] hover:text-[#C36720] inline-flex items-center gap-1.5 transition pt-2">
                    {t('site.common.learn_more')} <svg className="w-3.5 h-3.5" fill="none" stroke="currentColor" strokeWidth="2.5" viewBox="0 0 24 24"><line x1="5" y1="12" x2="19" y2="12" /><polyline points="12 5 19 12 12 19" /></svg>
                  </Link>
                </div>
              </div>

              {/* Sertshang Orphanage Home (tall card) */}
              <div className="bg-white rounded-xl overflow-hidden shadow-sm flex flex-col group">
                <Link to="/project/sertshang-home" className="aspect-[4/3] block overflow-hidden">
                  <img src={img('about_orphanage_image', '/images/sertshang.jpg')} alt={s.about_orphanage_title} className="w-full h-full object-cover group-hover:scale-105 transition duration-500" />
                </Link>
                <div className="p-6 space-y-2 flex flex-col flex-1">
                  <svg className="w-6 h-6 text-[#D87C2E]" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.6"><circle cx="9" cy="7" r="3" /><circle cx="17" cy="8" r="2.5" /><path d="M2 21c0-4 3-6 7-6s7 2 7 6" /><path d="M15 15.5c2.8.3 5 2.1 5 5.5" /></svg>
                  <h3 className="font-['Cormorant_Garamond',serif] text-lg font-bold text-[#2C2520] leading-snug">
                    <Link to="/project/sertshang-home" className="hover:text-[#D87C2E] transition-colors">
                      {s.about_orphanage_title}
                    </Link>
                  </h3>
                  <p className="text-sm text-[#5C5248] leading-relaxed flex-1">
                    {s.about_orphanage_desc}
                  </p>
                  <Link to="/project/sertshang-home" className="text-xs font-bold text-[#D87C2E] hover:text-[#C36720] inline-flex items-center gap-1.5 transition pt-2">
                    {t('site.common.learn_more')} <svg className="w-3.5 h-3.5" fill="none" stroke="currentColor" strokeWidth="2.5" viewBox="0 0 24 24"><line x1="5" y1="12" x2="19" y2="12" /><polyline points="12 5 19 12 12 19" /></svg>
                  </Link>
                </div>
              </div>

              {/* Stacked small cards: Music Academy + Yushu */}
              <div className="flex flex-col gap-6">
                {/* Music Academy (Bodhisattva School) */}
                <div className="bg-white rounded-xl overflow-hidden shadow-sm flex flex-1 group">
                  <Link to="/project/bodhisattva-school" className="w-2/5 shrink-0 block overflow-hidden">
                    <img src={img('about_music_image', '/images/bodhisattva.jpg')} alt={s.about_music_title} className="w-full h-full object-cover group-hover:scale-105 transition duration-500" />
                  </Link>
                  <div className="w-3/5 p-5 space-y-1.5">
                    <svg className="w-5 h-5 text-[#D87C2E]" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.6"><path d="M9 18V5l12-2v13" /><circle cx="6" cy="18" r="3" /><circle cx="18" cy="16" r="3" /></svg>
                    <h3 className="font-['Cormorant_Garamond',serif] text-base font-bold text-[#2C2520] leading-snug">
                      <Link to="/project/bodhisattva-school" className="hover:text-[#D87C2E] transition-colors">
                        {s.about_music_title}
                      </Link>
                    </h3>
                    <p className="text-xs text-[#5C5248] leading-relaxed">
                      {s.about_music_desc}
                    </p>
                    <Link to="/project/bodhisattva-school" className="text-[11px] font-bold text-[#D87C2E] hover:text-[#C36720] inline-flex items-center gap-1 transition pt-1">
                      {t('site.common.learn_more')} <svg className="w-3 h-3" fill="none" stroke="currentColor" strokeWidth="2.5" viewBox="0 0 24 24"><line x1="5" y1="12" x2="19" y2="12" /><polyline points="12 5 19 12 12 19" /></svg>
                    </Link>
                  </div>
                </div>

                {/* Yushu Medical Institute (Rural Education Support) */}
                <div className="bg-white rounded-xl overflow-hidden shadow-sm flex flex-1 group">
                  <Link to="/project/rural-education-support" className="w-2/5 shrink-0 block overflow-hidden">
                    <img src={img('about_yushu_image', '/images/rural.jpg')} alt={s.about_yushu_title} className="w-full h-full object-cover group-hover:scale-105 transition duration-500" />
                  </Link>
                  <div className="w-3/5 p-5 space-y-1.5">
                    <svg className="w-5 h-5 text-[#D87C2E]" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.6"><path d="M12 21s-7-4.5-9.5-9A5.5 5.5 0 0 1 12 6.5 5.5 5.5 0 0 1 21.5 12c-2.5 4.5-9.5 9-9.5 9z" /><path d="M9 12h6M12 9v6" /></svg>
                    <h3 className="font-['Cormorant_Garamond',serif] text-base font-bold text-[#2C2520] leading-snug">
                      <Link to="/project/rural-education-support" className="hover:text-[#D87C2E] transition-colors">
                        {s.about_yushu_title}
                      </Link>
                    </h3>
                    <p className="text-xs text-[#5C5248] leading-relaxed">
                      {s.about_yushu_desc}
                    </p>
                    <Link to="/project/rural-education-support" className="text-[11px] font-bold text-[#D87C2E] hover:text-[#C36720] inline-flex items-center gap-1 transition pt-1">
                      {t('site.common.learn_more')} <svg className="w-3 h-3" fill="none" stroke="currentColor" strokeWidth="2.5" viewBox="0 0 24 24"><line x1="5" y1="12" x2="19" y2="12" /><polyline points="12 5 19 12 12 19" /></svg>
                    </Link>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>

        {/* ─── QUOTE BANNER ─── */}
        <section className="relative bg-black py-16 sm:py-24 px-6 overflow-hidden">
          <img src="/images/banner.png" alt="Prayer Flags" className="absolute inset-0 w-full h-full object-cover" />
          <div className="absolute inset-0 bg-black/70"></div>
          <div className="relative z-10 max-w-4xl mx-auto text-center space-y-5">
            <p style={{ fontFamily: "'Cormorant Garamond', serif", fontSize: 'clamp(26px, 3.5vw, 44px)', fontWeight: '500', fontStyle: 'italic', color: '#ffffff', lineHeight: '1.35', maxWidth: '880px', margin: '0 auto 16px' }}>
              &ldquo;{s.about_banner_quote}&rdquo;
            </p>
            <p style={{ fontFamily: "'Inter', sans-serif", fontSize: '15px', fontWeight: '600', letterSpacing: '0.2em', color: 'rgba(255,255,255,0.9)', textTransform: 'uppercase' }}>&mdash; {s.about_banner_quote_author}</p>
          </div>
        </section>

      </div>
    </div>
  )
}
