import { Link } from 'react-router-dom'
import { useT } from '../../lib/i18n'
import { nl2br, hoverStyle, ORANGE_FILTER } from './util'

// hero.blade.php — Hero Section + Bottom Features Strip
export default function HeroSection({ s }) {
  const t = useT()
  return (
    <>
      {/* Hero Section */}
      <section className="relative w-full min-h-[580px] sm:min-h-0 sm:h-[90vh] overflow-hidden">
        {/* Hero Background Image */}
        <div className="absolute inset-0">
          <img
            src={s.hero_image}
            alt="Chogyal Rinpoche overlooking mountains at sunrise"
            className="w-full h-full object-cover object-[38%_15%] sm:object-[25%_15%]"
            loading="eager"
            fetchPriority="high"
            decoding="async"
          />

          {/* Right-side gradient overlay — softer fade so image is clear */}
          <div className="absolute inset-0 pointer-events-none" style={{ background: 'linear-gradient(to left, rgba(253,251,247,0.95) 0%, rgba(253,251,247,0.82) 45%, rgba(253,251,247,0.2) 75%, transparent 100%)' }}></div>

          {/* Soft gradient blending straight into the white section below */}
          <div className="absolute bottom-[-2px] left-0 right-0 h-[90px] pointer-events-none" style={{ background: 'linear-gradient(to top, #FDFBF7 0%, #FDFBF7 20px, rgba(253,251,247,0.3) 70%, transparent 100%)', zIndex: 5 }}></div>
        </div>

        {/* Hero Content */}
        <div className="relative z-10 w-full min-h-[580px] sm:min-h-0 sm:h-full flex items-start sm:items-center justify-center pt-4 pb-12 sm:pt-0 sm:pb-0">
          <div className="max-w-[1400px] w-full mx-auto px-4 sm:px-6 md:px-12 lg:px-16">
            {/* Right-positioned text block */}
            <div className="w-[58%] sm:w-full ml-auto text-center py-0 sm:py-[60px]" style={{ maxWidth: '550px' }}>

              {/* Subtitle Label */}
              <p className="mb-3 sm:mb-5" style={{ fontFamily: "'Inter', sans-serif", fontSize: '11px', fontWeight: 600, letterSpacing: '0.2em', lineHeight: 1, color: '#D87C2E', textTransform: 'uppercase' }}>
                {s.hero_subtitle}
              </p>

              {/* Main Headline — dark bold + italic orange last word */}
              <h1 className="mb-4 sm:mb-6" style={{ fontFamily: "'Cormorant Garamond', serif", fontSize: 'clamp(36px, 5.5vw, 64px)', fontWeight: 700, color: '#2C2520', letterSpacing: '0.01em', lineHeight: 1.2 }}>
                {nl2br(s.hero_title_main)}<span style={{ fontStyle: 'italic', color: '#D87C2E' }}>{s.hero_title_last}</span>
              </h1>

              {/* Decorative Quote Divider */}
              <div className="mb-4 sm:mb-6 flex items-center justify-center gap-4">
                <div style={{ width: '70px', height: '1px', background: '#D87C2E', opacity: 0.45 }}></div>
                <span style={{ fontFamily: "'Cormorant Garamond', serif", fontSize: '44px', fontWeight: 600, color: '#D87C2E', lineHeight: 0.5, display: 'inline-block', transform: 'translateY(10px)' }}>&ldquo;</span>
                <div style={{ width: '70px', height: '1px', background: '#D87C2E', opacity: 0.45 }}></div>
              </div>

              {/* Quote Text */}
              <p className="mb-3 sm:mb-5 font-['Cormorant_Garamond',serif] italic font-medium text-[#2F2A26] text-center mx-auto text-[15px] sm:text-[28px] lg:text-[40px] leading-[1.5] sm:leading-[1.35] max-w-[320px] sm:max-w-[850px]">
                &ldquo;{nl2br(s.hero_quote)}&rdquo;
              </p>

              {/* Attribution */}
              <p className="mb-5 sm:mb-10 font-['Inter',sans-serif] font-semibold text-[#D87C2E] text-center uppercase tracking-[0.15em] text-[13px] sm:text-[16px] leading-none">
                &mdash; {s.hero_quote_author}
              </p>

              {/* CTA Buttons */}
              <div className="flex flex-col sm:flex-row items-center justify-center gap-3 sm:gap-4 w-full px-4 sm:px-0">
                <Link to="/events" className="inline-flex items-center justify-center w-full sm:w-auto px-6 py-3.5 sm:px-7 whitespace-nowrap" style={{ background: '#D87C2E', color: '#fff', borderRadius: '10px', fontFamily: "'Inter', sans-serif", fontSize: '13px', fontWeight: 500, letterSpacing: '0.12em', textTransform: 'uppercase', textDecoration: 'none', transition: 'all 0.3s ease', boxShadow: '0 4px 16px rgba(216,124,46,0.38)' }} {...hoverStyle({ background: '#b86c28' }, { background: '#D87C2E' })}>
                  {s.hero_cta1_text}
                </Link>
                <Link to="/blogs" className="inline-flex items-center justify-center gap-2 w-full sm:w-auto px-6 py-3.5 sm:px-7 whitespace-nowrap" style={{ background: 'transparent', border: '1.5px solid #2F2A26', color: '#2F2A26', borderRadius: '10px', fontFamily: "'Inter', sans-serif", fontSize: '13px', fontWeight: 500, letterSpacing: '0.12em', textTransform: 'uppercase', textDecoration: 'none', transition: 'all 0.3s ease' }} {...hoverStyle({ background: '#2F2A26', color: '#fff' }, { background: 'transparent', color: '#2F2A26' })}>
                  <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.8" strokeLinecap="round" strokeLinejoin="round" className="flex-shrink-0">
                    <circle cx="12" cy="12" r="10" />
                    <polygon points="10,8 16,12 10,16" fill="currentColor" stroke="none" />
                  </svg>
                  {s.hero_cta2_text}
                </Link>
              </div>
            </div>
          </div>
        </div>
      </section>
      {/* Bottom Features Strip (Transparent) */}
      <section className="relative z-20 w-full bg-transparent -mt-[80px] md:mt-0">
        <div className="max-w-[1200px] mx-auto px-4 flex justify-center hidden md:flex">
          <div style={{ display: 'flex', alignItems: 'center', justifyContent: 'center', gap: '36px' }}>
            {/* Wisdom */}
            <Link to="/media" style={{ display: 'flex', alignItems: 'center', gap: '16px', textDecoration: 'none' }} className="hover:opacity-85 transition-opacity">
              <StripIcon src="/images/teaching.png" alt="Wisdom" />
              <StripText title={t('site.strip.teachings')} sub={t('site.strip.timeless')} />
            </Link>

            <div style={{ width: '1px', height: '32px', background: 'rgba(216, 124, 46, 0.15)' }}></div>

            {/* Events */}
            <a href="#events" style={{ display: 'flex', alignItems: 'center', gap: '16px', textDecoration: 'none' }} className="hover:opacity-85 transition-opacity">
              <StripIcon src="/images/events.png" alt="Events" />
              <StripText title={t('site.strip.events')} sub={t('site.strip.join_events')} />
            </a>

            <div style={{ width: '1px', height: '32px', background: 'rgba(216, 124, 46, 0.15)' }}></div>

            {/* Humanitarian Work */}
            <a href="#humanitarian" style={{ display: 'flex', alignItems: 'center', gap: '16px', textDecoration: 'none' }} className="hover:opacity-85 transition-opacity">
              <StripIcon src="/images/humanitarian.png" alt="Humanitarian Work" />
              <StripText title={t('site.strip.humanitarian')} sub={t('site.strip.compassion_in_action')} />
            </a>

            <div style={{ width: '1px', height: '32px', background: 'rgba(216, 124, 46, 0.15)' }}></div>

            {/* Organizations */}
            <a href="#organizations" style={{ display: 'flex', alignItems: 'center', gap: '16px', textDecoration: 'none' }} className="hover:opacity-85 transition-opacity">
              <StripIcon src="/images/organization.png" alt="Organizations" />
              <StripText title={t('site.strip.organizations')} sub={t('site.strip.network')} />
            </a>
          </div>
        </div>

        {/* Mobile version (stacked vertical card) */}
        <div className="max-w-[1400px] mx-auto px-4 sm:px-6 md:hidden mt-12">
          <div style={{ background: '#F6F0E8', borderRadius: '24px', padding: '24px 20px', display: 'flex', flexDirection: 'column', gap: '20px' }}>
            {/* Teachings */}
            <a href="#teachings" style={{ display: 'flex', alignItems: 'center', gap: '16px', textDecoration: 'none' }}>
              <MobileIcon src="/images/teaching.png" alt="Teachings" />
              <MobileText title={t('site.strip.teachings')} sub={t('site.strip.timeless')} />
            </a>

            {/* Events */}
            <a href="#events" style={{ display: 'flex', alignItems: 'center', gap: '16px', textDecoration: 'none' }}>
              <MobileIcon src="/images/events.png" alt="Events" />
              <MobileText title={t('site.strip.events')} sub={t('site.strip.join_events')} />
            </a>

            {/* Humanitarian Work */}
            <a href="#humanitarian" style={{ display: 'flex', alignItems: 'center', gap: '16px', textDecoration: 'none' }}>
              <MobileIcon src="/images/humanitarian.png" alt="Humanitarian Work" border="1px solid #D87C2E" />
              <MobileText title={t('site.strip.humanitarian')} sub={t('site.strip.compassion_in_action')} />
            </a>

            {/* Organizations */}
            <a href="#organizations" style={{ display: 'flex', alignItems: 'center', gap: '16px', textDecoration: 'none' }}>
              <MobileIcon src="/images/organization.png" alt="Organizations" />
              <MobileText title={t('site.strip.organizations')} sub={t('site.strip.network')} />
            </a>
          </div>
        </div>
      </section>
    </>
  )
}

function StripIcon({ src, alt }) {
  return (
    <div style={{ width: '48px', height: '48px', borderRadius: '50%', border: '1.5px solid #D87C2E', display: 'flex', alignItems: 'center', justifyContent: 'center', flexShrink: 0, background: '#ffffff' }}>
      <img src={src} className="w-5 h-5 object-contain" style={{ filter: ORANGE_FILTER }} alt={alt} />
    </div>
  )
}

function StripText({ title, sub }) {
  return (
    <div style={{ whiteSpace: 'nowrap' }}>
      <div style={{ fontFamily: "'Inter', sans-serif", fontSize: '14px', fontWeight: 500, lineHeight: '120%', letterSpacing: '0.02em', color: '#2F2A26', marginBottom: '2px' }}>{title}</div>
      <div style={{ fontFamily: "'Inter', sans-serif", fontSize: '13px', fontWeight: 400, lineHeight: '120%', letterSpacing: '0.02em', color: 'rgba(90, 75, 58, 0.6)' }}>{sub}</div>
    </div>
  )
}

function MobileIcon({ src, alt, border = '1.5px solid #D87C2E' }) {
  return (
    <div style={{ width: '44px', height: '44px', borderRadius: '50%', border, display: 'flex', alignItems: 'center', justifyContent: 'center', flexShrink: 0, background: '#ffffff' }}>
      <img src={src} className="w-[18px] h-[18px] object-contain" style={{ filter: ORANGE_FILTER }} alt={alt} />
    </div>
  )
}

function MobileText({ title, sub }) {
  return (
    <div style={{ whiteSpace: 'nowrap' }}>
      <div style={{ fontFamily: "'Inter', sans-serif", fontSize: '15px', fontWeight: 500, lineHeight: '100%', letterSpacing: '0.02em', color: '#2F2A26', marginBottom: '2px' }}>{title}</div>
      <div style={{ fontFamily: "'Inter', sans-serif", fontSize: '13px', fontWeight: 400, lineHeight: '100%', letterSpacing: '0.02em', color: 'rgba(90, 75, 58, 0.6)' }}>{sub}</div>
    </div>
  )
}
