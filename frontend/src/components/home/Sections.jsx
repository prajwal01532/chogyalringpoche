import { useEffect, useRef, useState } from 'react'
import { Link, useNavigate } from 'react-router-dom'
import { nl2br, hoverStyle, ORANGE_FILTER } from './util'

// hero.blade.php — "A Life Dedicated to Compassion and Wisdom"
export function LifeService({ s }) {
  return (
    <section className="relative bg-[#FDFBF7] pt-10 sm:pt-4 pb-6 sm:pb-10 lg:pb-14 px-4 sm:px-6 md:px-12 lg:px-8">
      <div className="max-w-[1200px] mx-auto">

        {/* Main Content Grid */}
        <div className="flex flex-col lg:flex-row gap-12 lg:gap-16 items-center">

          {/* Left Column: Text Content */}
          <div className="w-full lg:w-[35%] order-1">
            {/* Section Label */}

            {/* Heading */}
            <h2 className="mb-3 sm:mb-8" style={{ fontFamily: "'Cormorant Garamond', serif", fontSize: 'clamp(36px, 4vw, 44px)', fontWeight: 500, lineHeight: 1.25, color: '#332C27', letterSpacing: '-0.01em' }}>
              {nl2br(s.life_service_title)}
            </h2>

            {/* First Paragraph */}
            <p style={{ fontFamily: "'Inter', sans-serif", fontSize: '15px', fontWeight: 400, lineHeight: 1.7, color: '#5B524A', marginBottom: '24px' }}>
              {nl2br(s.life_service_paragraph_1)}
            </p>

            {/* Second Paragraph */}
            <p style={{ fontFamily: "'Inter', sans-serif", fontSize: '15px', fontWeight: 400, lineHeight: 1.7, color: '#5B524A', marginBottom: '40px' }}>
              {nl2br(s.life_service_paragraph_2)}
            </p>

            {/* Quote Block */}
            <div style={{ display: 'flex', gap: '20px', marginBottom: '40px' }}>
              {/* Quote Icon & Line Column */}
              <div style={{ display: 'flex', flexDirection: 'column', alignItems: 'center', gap: '10px', flexShrink: 0 }}>
                <div style={{ width: '48px', height: '47px', fontFamily: "'Cormorant Garamond', serif", fontSize: '76px', fontWeight: 600, color: '#D87C2E', lineHeight: '47px', display: 'flex', alignItems: 'center', justifyContent: 'center', userSelect: 'none', marginTop: '-4px' }}>“</div>
                <div style={{ width: '1.5px', backgroundColor: 'rgba(216, 124, 46, 0.3)', flexGrow: 1, minHeight: '40px' }}></div>
              </div>
              {/* Quote Content Column */}
              <div style={{ paddingTop: '4px' }}>
                <p style={{ fontFamily: "'Cormorant Garamond', serif", fontSize: '18px', fontWeight: 400, lineHeight: 1.5, color: '#4A4036', margin: '0 0 12px 0', fontStyle: 'italic' }}>
                  {nl2br(s.life_service_quote)}
                </p>
                <p style={{ fontFamily: "'Inter', sans-serif", fontSize: '15px', fontWeight: 500, color: '#D87C2E', margin: 0, fontStyle: 'italic' }}>
                  - {s.life_service_quote_author}
                </p>
              </div>
            </div>

            {/* Learn More Link */}
            <Link to="/about" style={{ fontFamily: "'Inter', sans-serif", fontSize: '11px', fontWeight: 700, letterSpacing: '0.1em', color: '#D87C2E', textTransform: 'uppercase', textDecoration: 'none', display: 'inline-flex', alignItems: 'center', gap: '6px', borderBottom: '1px solid rgba(216, 124, 46, 0.4)', paddingBottom: '4px', transition: 'all 0.3s ease' }} {...hoverStyle({ borderColor: '#D87C2E' }, { borderColor: 'rgba(216, 124, 46, 0.4)' })}>
              {s.life_service_learn_more_text}
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
                <line x1="5" y1="12" x2="19" y2="12"></line>
                <polyline points="12 5 19 12 12 19"></polyline>
              </svg>
            </Link>
          </div>

          {/* Right Column: Image */}
          <div className="w-full lg:w-[65%] order-2 relative flex justify-end">
            <div className="relative">
              {/* The Image */}
              <img
                src={s.life_service_image}
                alt="Chogyal Rinpoche sitting inside with flowers"
                className="w-full lg:w-[700px] lg:h-[750px] h-auto object-cover"
                style={{ borderRadius: '20px 20px 0 0' }}
              />
              {/* Soft Bottom Fade to Background */}
              <div className="absolute bottom-0 left-0 w-full h-[120px]" style={{ background: 'linear-gradient(to top, #FDFBF7 0%, rgba(253,251,247,0.8) 10%, transparent 100%)', pointerEvents: 'none' }}></div>
            </div>
          </div>

        </div>
      </div>
    </section>
  )
}

// hero.blade.php — "Guidance for Everyday Life" (Alpine carousel: focused card is tallest)
export function Guidance({ s, cards }) {
  const containerRef = useRef(null)
  const dims = useRef({ cardWidth: 282, gap: 24 })
  const [activeIndex, setActiveIndex] = useState(1)
  const [isDesktop, setIsDesktop] = useState(() => window.innerWidth >= 1024)

  useEffect(() => {
    const onResize = () => setIsDesktop(window.innerWidth >= 1024)
    window.addEventListener('resize', onResize)
    // @init: measure the real card width and gap after 100ms
    const timer = setTimeout(() => {
      const container = containerRef.current
      if (container) {
        const firstCard = container.firstElementChild
        if (firstCard) {
          dims.current.cardWidth = firstCard.offsetWidth
          const nextCard = firstCard.nextElementSibling
          if (nextCard) {
            dims.current.gap = nextCard.getBoundingClientRect().left - firstCard.getBoundingClientRect().right
          }
        }
      }
    }, 100)
    return () => { window.removeEventListener('resize', onResize); clearTimeout(timer) }
  }, [])

  // @scroll.debounce.10ms="updateActive()"
  const debounce = useRef(null)
  useEffect(() => () => clearTimeout(debounce.current), [])
  const onScroll = () => {
    clearTimeout(debounce.current)
    debounce.current = setTimeout(() => {
      const container = containerRef.current
      if (!container) return
      const cardWidthWithGap = dims.current.cardWidth + dims.current.gap
      setActiveIndex(Math.round(container.scrollLeft / cardWidthWithGap) + 1)
    }, 10)
  }

  const cardHeight = (index) => (isDesktop
    ? (index === activeIndex ? '473px' : (Math.abs(index - activeIndex) === 1 ? '408px' : '363px'))
    : '280px')

  return (
    <section className="relative bg-[#FDFBF7] pt-6 sm:pt-8 pb-4 px-4 sm:px-6 md:px-12 lg:px-16 overflow-hidden">

      <div className="max-w-[1200px] mx-auto">

        {/* Top Row: Heading + Quote side by side */}
        <div className="hidden lg:flex items-start justify-between gap-25 mb-12">
          {/* Heading Block */}
          <div className="max-w-xl">
            <p style={{ fontFamily: "'Inter', sans-serif", fontSize: '14px', fontWeight: 500, letterSpacing: '0.02em', color: '#D87C2E', textTransform: 'uppercase', marginBottom: '6px', lineHeight: '100%' }}>
              {s.guidance_label}
            </p>
            <div style={{ display: 'flex', alignItems: 'center', width: '60px', marginBottom: '20px' }}>
              <div style={{ flex: 1, height: '1px', backgroundColor: '#D87C2E', opacity: 0.5 }}></div>
              <div style={{ width: '5px', height: '5px', borderRadius: '50%', backgroundColor: '#D87C2E', margin: '0 4px' }}></div>
              <div style={{ flex: 1, height: '1px', backgroundColor: '#D87C2E', opacity: 0.5 }}></div>
            </div>
            <h2 style={{ fontFamily: "'Cormorant Garamond', serif", fontSize: '44px', fontWeight: 400, lineHeight: 1.25, color: '#332C27', marginBottom: '16px' }}>
              {s.guidance_heading}
            </h2>
            <p style={{ fontFamily: "'Inter', sans-serif", fontSize: '16px', fontWeight: 400, lineHeight: 1.6, color: '#5D534C', margin: 0 }} dangerouslySetInnerHTML={{ __html: s.guidance_desc_html }} />
          </div>
          {/* Quote Block */}
          <div style={{ maxWidth: '520px', display: 'flex', gap: '48px', paddingTop: '40px' }}>
            {/* Left: " mark stacked above vertical line */}
            <div style={{ display: 'flex', flexDirection: 'column', alignItems: 'center', flexShrink: 0 }}>
              <div style={{ fontFamily: "'Cormorant Garamond', serif", fontSize: '110px', fontWeight: 600, color: '#D87C2E', lineHeight: 0.5, flexShrink: 0 }}>&ldquo;</div>
              <div style={{ width: '2px', flex: 1, minHeight: '60px', background: 'linear-gradient(to bottom, rgba(216, 124, 46,0.6) 0%, rgba(216, 124, 46,0.1) 100%)' }}></div>
            </div>
            {/* Right: quote text + attribution */}
            <div style={{ paddingTop: '8px', paddingLeft: '16px' }}>
              <p style={{ fontFamily: "'Cormorant Garamond', serif", fontSize: '24px', fontStyle: 'italic', fontWeight: 600, lineHeight: 'normal', letterSpacing: '0.24px', color: '#2F2A26', marginBottom: '12px' }}>
                {nl2br(s.guidance_quote)}
              </p>
              <p style={{ fontFamily: "'Inter', sans-serif", fontSize: '14px', fontWeight: 500, color: '#D87C2E', fontStyle: 'italic', margin: 0 }}>
                - {s.guidance_quote_author}
              </p>
            </div>
          </div>
        </div>

        {/* Mobile: heading + quote stacked */}
        <div className="flex lg:hidden flex-col gap-4 mb-5">
          <div>
            <p style={{ fontFamily: "'Inter', sans-serif", fontSize: '14px', fontWeight: 500, letterSpacing: '0.02em', color: '#D87C2E', textTransform: 'uppercase', marginBottom: '4px' }}>{s.guidance_label}</p>
            <div style={{ display: 'flex', alignItems: 'center', width: '60px', marginBottom: '10px' }}>
              <div style={{ flex: 1, height: '1px', backgroundColor: '#D87C2E', opacity: 0.5 }}></div>
              <div style={{ width: '5px', height: '5px', borderRadius: '50%', backgroundColor: '#D87C2E', margin: '0 4px' }}></div>
              <div style={{ flex: 1, height: '1px', backgroundColor: '#D87C2E', opacity: 0.5 }}></div>
            </div>
            <h2 style={{ fontFamily: "'Cormorant Garamond', serif", fontSize: '32px', fontWeight: 400, lineHeight: '120%', color: '#332C27', marginBottom: '10px' }}>
              {s.guidance_heading}
            </h2>
            <div style={{ width: '90%', height: '1px', backgroundColor: '#D87C2E', opacity: 0.4, marginBottom: '10px' }}></div>
            <p style={{ fontFamily: "'Inter', sans-serif", fontSize: '15px', lineHeight: '145%', color: '#2F2A26', marginBottom: '12px' }} dangerouslySetInnerHTML={{ __html: s.guidance_desc_mobile_html }} />
          </div>
          <div style={{ display: 'flex', gap: '24px', borderLeft: '2px solid rgba(216, 124, 46,0.3)', paddingLeft: '24px' }}>
            <div style={{ fontFamily: "'Cormorant Garamond', serif", fontSize: '52px', fontWeight: 600, color: '#D87C2E', lineHeight: 0.5, marginTop: '2px', flexShrink: 0 }}>&ldquo;</div>
            <div>
              <p style={{ fontFamily: "'Cormorant Garamond', serif", fontSize: '18px', fontWeight: 400, lineHeight: '130%', color: '#2F2A26', fontStyle: 'italic', marginBottom: '6px' }}>{nl2br(s.guidance_quote)}</p>
              <p style={{ fontFamily: "'Inter', sans-serif", fontSize: '13px', fontWeight: 500, color: '#D87C2E', fontStyle: 'italic', margin: 0 }}>- {s.guidance_quote_author}</p>
            </div>
          </div>
        </div>

        {/* Cards Grid */}
        <div className="relative w-full">
          <div
            ref={containerRef}
            onScroll={onScroll}
            className="flex overflow-x-auto items-end gap-6 pb-2 sm:pb-8 scrollbar-hide snap-x snap-mandatory"
            style={{ scrollbarWidth: 'none', msOverflowStyle: 'none' }}
          >
            {cards.map((card, index) => (
              <div
                key={index}
                className="relative rounded-lg overflow-hidden bg-[#2C2520] group cursor-pointer shadow-[0_10px_30px_rgba(0,0,0,0.08)] shrink-0 snap-start transition-all duration-500 w-[282px]"
                style={{ height: cardHeight(index) }}
              >
                {card.image_url && (
                  <img src={card.image_url} className="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" alt={card.title} />
                )}
                <div className="absolute inset-0 bg-gradient-to-t from-[#1A1613] via-[#1A1613]/50 to-transparent"></div>
                <div className="absolute bottom-0 left-0 w-full p-6 flex flex-col justify-end z-10">
                  <h3 style={{ fontFamily: "'Cormorant Garamond', serif", fontSize: '22px', fontWeight: 400, color: '#fff', marginBottom: '8px' }}>{card.title}</h3>
                  <p style={{ fontFamily: "'Inter', sans-serif", fontSize: '13px', fontWeight: 400, color: 'rgba(255,255,255,0.7)', lineHeight: 1.5, maxWidth: '90%' }}>{nl2br(card.description)}</p>
                </div>
              </div>
            ))}
          </div>
        </div>
      </div>
    </section>
  )
}

// hero.blade.php — Think Freely Quote Section
export function ThinkFreely({ s }) {
  return (
    <section className="relative pt-3 sm:pt-20 pb-16 sm:pb-32 lg:pb-36 overflow-hidden flex items-center justify-center px-4 sm:px-6 md:px-12 lg:px-16 -mt-[1px]">
      {/* Background Image */}
      <div className="absolute -top-[1px] bottom-0 left-0 right-0">
        <img
          src={s.quote_think_freely_image}
          alt="Mountain monastery at sunset"
          className="w-full h-full object-cover"
          style={{ objectPosition: 'center 30%' }}
        />
        {/* Overlay gradient: white radial center, fading out to edges and merging to solid top and bottom */}
        <div className="absolute inset-0 z-0" style={{ background: 'radial-gradient(45% 80% at center, rgba(253,251,247,0.95) 0%, rgba(253,251,247,0.65) 60%, rgba(253,251,247,0) 100%), linear-gradient(to bottom, #FDFBF7 0%, rgba(253,251,247,0) 25%, rgba(253,251,247,0) 75%, #FDFBF7 100%)' }}></div>
      </div>

      {/* Content */}
      <div className="relative z-10 max-w-[1400px] mx-auto text-center">

        <div style={{ width: '160px', height: '1px', background: 'linear-gradient(to right, transparent, #D87C2E 50%, transparent 100%)', margin: '0 auto 20px auto' }}></div>

        {/* Large " mark */}
        <div style={{ fontFamily: "'Cormorant Garamond', serif", fontSize: '72px', fontWeight: 600, color: '#D87C2E', lineHeight: 0.8, marginBottom: '24px' }}>&ldquo;</div>

        {/* Main Quote Lines */}
        <div style={{ fontFamily: "'Cormorant Garamond', serif", fontSize: 'clamp(28px, 4.5vw, 44px)', fontWeight: 500, lineHeight: 1.4, color: '#2C2520', marginBottom: '32px', fontStyle: 'italic', letterSpacing: '0.01em' }}>
          {nl2br(s.quote_think_freely)}
        </div>

        {/* Decorative horizontal line */}
        <div style={{ display: 'flex', alignItems: 'center', justifyContent: 'center', marginBottom: '20px' }}>
          <div style={{ width: '48px', height: '1px', background: 'linear-gradient(to right, transparent, #D87C2E)' }}></div>
          <div style={{ width: '24px', height: '1px', background: '#D87C2E', opacity: 0.6 }}></div>
          <div style={{ width: '48px', height: '1px', background: 'linear-gradient(to left, transparent, #D87C2E)' }}></div>
        </div>

        {/* Attribution */}
        <p style={{ fontFamily: "'Inter', sans-serif", fontSize: '15px', fontWeight: 400, color: '#D87C2E', fontStyle: 'italic', letterSpacing: '0.05em' }}>
          {s.quote_think_freely_author}
        </p>
      </div>

      {/* Curved bottom mask */}
      <div className="absolute bottom-0 left-0 w-full pointer-events-none select-none z-20 h-[50px] sm:h-[80px] md:h-[120px] scale-y-105 origin-bottom" style={{ overflow: 'hidden' }}>
        <svg viewBox="0 0 1440 100" preserveAspectRatio="none" className="w-full h-full" style={{ display: 'block' }}>
          <path d="M0 100 Q720 -20, 1440 100 L1440 100 L0 100 Z" fill="#ffffff" />
        </svg>
      </div>
    </section>
  )
}

const ARROW_12 = <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2.5" strokeLinecap="round" strokeLinejoin="round"><line x1="5" y1="12" x2="19" y2="12" /><polyline points="12 5 19 12 12 19" /></svg>

// hero.blade.php — Compassion in Action (featured initiative + initiative cards)
export function Compassion({ s, featured, initiatives }) {
  const navigate = useNavigate()
  const stop = (e) => e.stopPropagation()
  return (
    <section className="relative bg-white pt-1 sm:pt-4 pb-4 sm:pb-10 lg:pb-12 px-4 sm:px-6 md:px-12 lg:px-16 overflow-hidden -mt-[1px]">

      <div className="max-w-[1200px] mx-auto">

        {/* Top row: Left text + Right featured card */}
        <div className="flex flex-col lg:flex-row gap-4 sm:gap-8 lg:gap-12 mb-4 sm:mb-8">

          {/* Left: Text content */}
          <div className="w-full lg:w-5/12 flex flex-col justify-center">
            <h2 style={{ fontFamily: "'Cormorant Garamond', serif", fontSize: 'clamp(32px, 4vw, 52px)', fontWeight: 600, lineHeight: 1.15, color: '#2C2520', letterSpacing: '-0.01em' }} className="mb-1 sm:mb-1">
              {s.compassion_title}
            </h2>
            <p style={{ fontFamily: "'Cormorant Garamond', serif", fontSize: 'clamp(24px, 3vw, 38px)', fontWeight: 400, fontStyle: 'italic', color: '#D87C2E', lineHeight: 1.2 }} className="mb-2 sm:mb-6">
              {s.compassion_subtitle}
            </p>
            <p style={{ fontFamily: "'Inter', sans-serif", fontSize: '14px', fontWeight: 400, lineHeight: 1.6, color: '#5B524A', maxWidth: '340px' }} className="mb-3 sm:mb-8">
              {nl2br(s.compassion_desc)}
            </p>
            <Link to="/project" style={{ display: 'inline-flex', alignItems: 'center', gap: '8px', fontFamily: "'Inter', sans-serif", fontSize: '11px', fontWeight: 700, letterSpacing: '0.12em', color: '#D87C2E', textDecoration: 'none', textTransform: 'uppercase', borderBottom: '1px solid rgba(216, 124, 46,0.4)', paddingBottom: '4px', width: 'fit-content', transition: 'border-color 0.3s' }} {...hoverStyle({ borderColor: '#D87C2E' }, { borderColor: 'rgba(216, 124, 46,0.4)' })} className="mb-2 sm:mb-0">
              {s.compassion_link_text}
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round"><line x1="5" y1="12" x2="19" y2="12" /><polyline points="12 5 19 12 12 19" /></svg>
            </Link>
          </div>

          {/* Right: Featured Initiative Card */}
          {featured ? (
            <div className="w-full lg:w-7/12 relative rounded-xl overflow-hidden min-h-[250px] sm:min-h-[280px] group cursor-pointer" style={{ background: '#2C2520' }} onClick={() => navigate(featured.url)}>
              {featured.image_url && (
                <img src={featured.image_url} alt={featured.title} className="absolute inset-0 w-full h-full object-cover opacity-80 transition-transform duration-700 group-hover:scale-105" />
              )}
              <div className="absolute inset-0" style={{ background: 'linear-gradient(to right, rgba(20,16,12,0.85) 0%, rgba(20,16,12,0.3) 60%, transparent 100%)' }}></div>
              <div className="absolute inset-0 p-6 sm:p-8 flex flex-col justify-end" style={{ maxWidth: '340px' }}>
                {/* Icon circle */}
                <div style={{ width: '36px', height: '36px', borderRadius: '50%', background: '#ffffff', display: 'flex', alignItems: 'center', justifyContent: 'center', marginBottom: '12px', border: '1.5px solid #D87C2E' }}>
                  <img src="/images/bia.png" className="w-4 h-4 object-contain" style={{ filter: ORANGE_FILTER }} alt="BIA" />
                </div>
                <h3 style={{ fontFamily: "'Inter', sans-serif", fontSize: '18px', fontWeight: 700, letterSpacing: '0.08em', color: '#fff', marginBottom: '8px' }}>{featured.title_upper}</h3>
                <p style={{ fontFamily: "'Inter', sans-serif", fontSize: '13px', fontWeight: 400, color: 'rgba(255,255,255,0.75)', lineHeight: 1.5, marginBottom: '12px' }}>{nl2br(featured.description)}</p>
                <Link to={featured.url} onClick={stop} style={{ display: 'inline-flex', alignItems: 'center', gap: '6px', fontFamily: "'Inter', sans-serif", fontSize: '11px', fontWeight: 700, letterSpacing: '0.1em', color: '#D87C2E', textDecoration: 'none', textTransform: 'uppercase' }}>
                  DISCOVER THIS INITIATIVE
                  {ARROW_12}
                </Link>
              </div>
            </div>
          ) : (
            <div className="w-full lg:w-7/12 relative rounded-xl overflow-hidden min-h-[250px] sm:min-h-[280px] bg-[#2C2520] flex items-center justify-center">
              <p style={{ fontFamily: "'Inter', sans-serif", color: 'rgba(255,255,255,0.6)' }}>No featured initiative available.</p>
            </div>
          )}
        </div>

        <div className="flex flex-col lg:flex-row gap-6 items-end w-full">
          {/* Left: Static floral image */}
          <div className="hidden lg:flex rounded-xl overflow-hidden items-end justify-center bg-transparent shrink-0 w-[282px] mx-auto lg:mx-0" style={{ height: '363px' }}>
            <img src="/images/svg.png" alt="Decorative floral illustration" style={{ maxWidth: '280px', width: '100%', opacity: 0.95 }} />
          </div>

          {/* Right: Scrollable cards container */}
          <div className="flex overflow-x-auto gap-6 pb-2 sm:pb-8 scrollbar-hide snap-x snap-mandatory flex-grow w-full" style={{ scrollbarWidth: 'none', msOverflowStyle: 'none' }}>
            {initiatives.map((initiative, index) => (
              <div
                key={index}
                className="bg-white rounded-xl overflow-hidden shadow-[0_4px_24px_rgba(0,0,0,0.06)] group cursor-pointer shrink-0 snap-start w-[282px] flex flex-col justify-between"
                style={{ height: '363px' }}
                onClick={() => navigate(initiative.url)}
              >
                <div className="relative overflow-hidden flex-shrink-0 w-full h-[180px]">
                  {initiative.image_url && (
                    <img src={initiative.image_url} alt={initiative.title} className="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" />
                  )}
                </div>
                <div className="p-5 flex-grow flex flex-col justify-between">
                  <div>
                    <h3 style={{ fontFamily: "'Cormorant Garamond', serif", fontSize: '22px', fontWeight: 600, color: '#2C2520', marginBottom: '8px' }}>{initiative.title}</h3>
                    <p style={{ fontFamily: "'Inter', sans-serif", fontSize: '13px', fontWeight: 400, color: '#6B5F56', lineHeight: 1.6, marginBottom: '16px' }} className="line-clamp-3">{nl2br(initiative.description)}</p>
                  </div>
                  <Link to={initiative.url} onClick={stop} style={{ display: 'inline-flex', alignItems: 'center', gap: '6px', fontFamily: "'Inter', sans-serif", fontSize: '11px', fontWeight: 700, letterSpacing: '0.1em', color: '#D87C2E', textDecoration: 'none', textTransform: 'uppercase', borderBottom: '1px solid rgba(216, 124, 46,0.3)', paddingBottom: '2px' }} {...hoverStyle({ borderColor: '#D87C2E' }, { borderColor: 'rgba(216, 124, 46,0.3)' })}>
                    LEARN MORE
                    {ARROW_12}
                  </Link>
                </div>
              </div>
            ))}
          </div>
        </div>

        {/* Curved bottom mask */}
        <div className="absolute bottom-0 left-0 w-full pointer-events-none select-none z-20 h-[35px] sm:h-[75px] md:h-[130px]" style={{ overflow: 'hidden', transform: 'translateY(1px)' }}>
          <svg viewBox="0 0 1440 100" preserveAspectRatio="none" className="w-full h-full" style={{ display: 'block' }}>
            <path d="M0 0 Q720 120, 1440 0 L1440 100 L0 100 Z" fill="#FDFBF7" />
          </svg>
        </div>
      </div>
    </section>
  )
}
