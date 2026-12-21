import { useState } from 'react'
import { Link, useNavigate } from 'react-router-dom'
import { hoverStyle, useXShow } from './util'
import { nl2br } from '../../lib/text'

const CLOCK_12 = <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" className="sm:w-3.5 sm:h-3.5"><circle cx="12" cy="12" r="10" /><polyline points="12 6 12 12 16 14" /></svg>
const ARROW_10 = <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="3" className="sm:w-3 sm:h-3"><line x1="5" y1="12" x2="19" y2="12" /><polyline points="12 5 19 12 12 19" /></svg>

const FEATURED_URL = '/media/retreat/0'
const CARD1_URL = '/media/retreat/1'
const CARD2_URL = '/blogs/buddhism-meets-analytical-psychology-union-of-mind-and-soul'
const CARD3_URL = '/media/podcast/0'

// hero.blade.php — WISDOM LIBRARY SECTION (Alpine activeFilter)
export function WisdomLibrary({ wisdom }) {
  const $t = (text) => (wisdom && wisdom[text]) || text
  const navigate = useNavigate()
  const [activeFilter, setActiveFilter] = useState('all')
  const showVideo = useXShow(activeFilter === 'all' || activeFilter === 'video')
  const showArticle = useXShow(activeFilter === 'all' || activeFilter === 'article')
  const showAudio = useXShow(activeFilter === 'all' || activeFilter === 'audio')
  const stop = (e) => e.stopPropagation()

  return (
    <section className="bg-[#FDFBF7] pt-0 sm:pt-4 pb-8 sm:pb-12 px-4 sm:px-6 md:px-12 lg:px-16 relative overflow-hidden">

      <div className="max-w-[1200px] mx-auto">
        {/* Header & Filter Tabs Row */}
        <div className="flex flex-col md:flex-row justify-between items-start md:items-center gap-6 mb-6 mt-2">
          <div>
            <h2 className="font-['Cormorant_Garamond'] text-[36px] sm:text-[46px] leading-[1.3]">
              <span className="font-bold text-[#2F2A26]">{$t('Wisdom')}</span> <span className="font-medium italic text-[#D87C2E]">{$t('Library')}</span>
            </h2>
            <p className="font-['Inter'] text-[16px] sm:text-[18px] text-[#2F2A26]/95 font-normal leading-[1.4] tracking-[0.18px] mt-3 max-w-lg">
              {$t('Explore recent talks, reflections, and teachings to guide your everyday life.')}
            </p>

            {/* Quote block */}
            <div className="flex items-start gap-2.5 mt-3 max-w-[320px]">
              <span className="font-['Cormorant_Garamond'] italic text-[52px] sm:text-[60px] text-[#D87C2E] leading-none select-none -mt-1.5 sm:-mt-2.5">“</span>
              <p className="font-['Cormorant_Garamond'] italic text-[20px] sm:text-[24px] font-semibold text-[#2F2A26] leading-snug tracking-[0.24px]">
                {$t('Wisdom is not just heard. It is lived, shared, and remembered.')}
              </p>
            </div>
          </div>

          {/* Filter Pills (Top Right) */}
          <div className="flex items-center bg-[#FAF6F0] p-1.5 rounded-full border border-[#EDE3D5]/80 self-start md:self-auto">
            <button type="button"
              onClick={() => setActiveFilter(activeFilter === 'video' ? 'all' : 'video')}
              className={'inline-flex items-center gap-2 font-[\'Inter\'] text-sm font-medium px-5 py-2 rounded-full transition-all ' + ((activeFilter === 'video' || activeFilter === 'all') ? 'bg-[#D87C2E] text-white shadow-sm' : 'text-[#5C5248] hover:text-[#D87C2E]')}>
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2"><rect x="2" y="4" width="20" height="16" rx="3" /><polygon points="10 8 16 12 10 16 10 8" fill="currentColor" /></svg>
              {$t('Video')}
            </button>
            <span className="w-[1px] h-4 bg-black/15 mx-2"></span>
            <button type="button"
              onClick={() => setActiveFilter(activeFilter === 'article' ? 'all' : 'article')}
              className={'inline-flex items-center gap-2 font-[\'Inter\'] text-sm font-medium px-4 py-2 rounded-full transition-all ' + (activeFilter === 'article' ? 'bg-[#D87C2E] text-white shadow-sm' : 'text-[#5C5248] hover:text-[#D87C2E]')}>
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20" /><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z" /></svg>
              {$t('Articles')}
            </button>
            <span className="w-[1px] h-4 bg-black/15 mx-2"></span>
            <button type="button"
              onClick={() => setActiveFilter(activeFilter === 'audio' ? 'all' : 'audio')}
              className={'inline-flex items-center gap-2 font-[\'Inter\'] text-sm font-medium px-4 py-2 rounded-full transition-all ' + (activeFilter === 'audio' ? 'bg-[#D87C2E] text-white shadow-sm' : 'text-[#5C5248] hover:text-[#D87C2E]')}>
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2"><path d="M3 18v-6a9 9 0 0 1 18 0v6" /><path d="M21 19a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3zM3 19a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3z" /></svg>
              {$t('Audio')}
            </button>
          </div>
        </div>

        {/* Main Content Grid */}
        <div className="grid grid-cols-1 lg:grid-cols-12 gap-8 items-stretch">

          {/* Left Featured Video Card (lg:col-span-6) */}
          <div style={showVideo} className="lg:col-span-6 relative rounded-2xl overflow-hidden shadow-md min-h-[500px] sm:min-h-[520px] flex flex-col justify-end group cursor-pointer" onClick={() => navigate(FEATURED_URL)}>
            <img src="/images/herosection.png" alt={$t('The Art of Inner Peace')} className="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" />
            <div className="absolute inset-0 bg-gradient-to-t from-[#1C1714]/95 via-[#1C1714]/40 to-transparent"></div>

            {/* Play Button Center Overlay */}
            <div className="absolute inset-0 flex items-center justify-center">
              <div className="w-16 h-16 rounded-full bg-white/90 text-[#D87C2E] shadow-xl flex items-center justify-center transition-transform duration-300 group-hover:scale-110 pl-1">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="#D87C2E"><polygon points="6 3 20 12 6 21 6 3" /></svg>
              </div>
            </div>

            {/* Text Overlay at Bottom */}
            <div className="relative z-10 p-6 sm:p-9 text-white">
              <h3 className="font-['Cormorant_Garamond'] text-3xl sm:text-4xl font-semibold leading-tight mb-2.5 text-white" ref={(el) => el && el.style.setProperty('color', '#ffffff', 'important')}>{$t('The Art of Inner Peace')}</h3>
              <p className="font-['Inter'] text-sm text-white/80 line-clamp-2 mb-5 leading-relaxed" ref={(el) => el && el.style.setProperty('color', 'rgba(255,255,255,0.85)', 'important')}>{$t('A talk on cultivating stillness, clarity, and compassion in the midst of everyday life')}</p>
              <div className="flex items-center gap-3.5 font-['Inter'] text-xs text-white/70">
                <span className="inline-flex items-center gap-1.5">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2"><circle cx="12" cy="12" r="10" /><polyline points="12 6 12 12 16 14" /></svg>
                  46 {$t('min')}
                </span>
                <span>|</span>
                <span className="inline-flex items-center gap-1.5">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z" /><circle cx="12" cy="10" r="3" /></svg>
                  {$t('Pharping')}
                </span>
                <span>|</span>
                <span>{$t('Talk')}</span>
              </div>
            </div>
          </div>

          {/* Right Stack of 3 Cards (lg:col-span-6) */}
          <div className="lg:col-span-6 flex flex-col justify-start gap-4 sm:gap-5 lg:-mt-20">

            {/* Card 1: TALK */}
            <div style={showVideo} className="bg-white rounded-2xl p-3 sm:p-5 border border-black/5 shadow-sm hover:shadow-md transition-all duration-300 flex items-center gap-3.5 sm:gap-5 group cursor-pointer" onClick={() => navigate(CARD1_URL)}>
              <div className="relative w-28 h-24 sm:w-56 sm:h-36 rounded-xl overflow-hidden shrink-0">
                <img src="/images/1f8297117b100016290e9021f6a4c9d06f5ec7c7.png" alt={$t('From Stressful to Mindful')} className="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" />
                <div className="absolute inset-0 bg-black/25 flex items-center justify-center">
                  <div className="w-8 h-8 sm:w-10 sm:h-10 rounded-full bg-white text-[#D87C2E] flex items-center justify-center shadow-md pl-0.5">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="#D87C2E" className="sm:w-4 sm:h-4"><polygon points="6 3 20 12 6 21 6 3" /></svg>
                  </div>
                </div>
              </div>
              <div className="flex flex-col justify-between flex-grow py-0.5 pr-1 min-h-[96px] sm:min-h-[116px]">
                <div>
                  <span className="font-['Inter'] text-[10px] sm:text-[11px] font-bold text-[#D87C2E] tracking-widest uppercase block mb-1 sm:mb-1.5">{$t('TALK')}</span>
                  <h4 className="font-['Cormorant_Garamond'] text-base sm:text-2xl font-semibold text-[#2C2520] group-hover:text-[#D87C2E] transition-colors leading-snug line-clamp-2">{$t('From Stressful to Mindful: 3 Simple Practices')}</h4>
                </div>
                <div className="flex items-center justify-between mt-2 sm:mt-3 font-['Inter'] text-[11px] sm:text-xs text-[#8E7E73]">
                  <span className="inline-flex items-center gap-1 sm:gap-1.5">
                    {CLOCK_12}
                    46 {$t('min')}
                  </span>
                  <Link to={CARD1_URL} onClick={stop} className="inline-flex items-center gap-1 text-[11px] sm:text-xs font-bold text-[#D87C2E] tracking-wider uppercase group-hover:gap-1.5 transition-all">
                    {$t('WATCH')}
                    {ARROW_10}
                  </Link>
                </div>
              </div>
            </div>

            {/* Card 2: ARTICLE */}
            <div style={showArticle} className="bg-white rounded-2xl p-3 sm:p-5 border border-black/5 shadow-sm hover:shadow-md transition-all duration-300 flex items-center gap-3.5 sm:gap-5 group cursor-pointer" onClick={() => navigate(CARD2_URL)}>
              <div className="relative w-28 h-24 sm:w-56 sm:h-36 rounded-xl overflow-hidden shrink-0">
                <img src="/images/5e4e2f3e8e88a378c02fabbcdd46248667d5cf23.png" alt={$t('Finding Happiness in Worries')} className="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" />
                <div className="absolute inset-0 bg-black/25 flex items-center justify-center">
                  <div className="w-8 h-8 sm:w-10 sm:h-10 rounded-full bg-white text-[#D87C2E] flex items-center justify-center shadow-md">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#D87C2E" strokeWidth="2.5" className="sm:w-4 sm:h-4"><line x1="8" y1="6" x2="16" y2="6" /><line x1="8" y1="12" x2="16" y2="12" /><line x1="8" y1="18" x2="16" y2="18" /></svg>
                  </div>
                </div>
              </div>
              <div className="flex flex-col justify-between flex-grow py-0.5 pr-1 min-h-[96px] sm:min-h-[116px]">
                <div>
                  <span className="font-['Inter'] text-[10px] sm:text-[11px] font-bold text-[#D87C2E] tracking-widest uppercase block mb-1 sm:mb-1.5">{$t('ARTICLE')}</span>
                  <h4 className="font-['Cormorant_Garamond'] text-base sm:text-2xl font-semibold text-[#2C2520] group-hover:text-[#D87C2E] transition-colors leading-snug line-clamp-2">{$t('10 Root Downfalls You Have Never Heard Of')}</h4>
                </div>
                <div className="flex items-center justify-between mt-2 sm:mt-3 font-['Inter'] text-[11px] sm:text-xs text-[#8E7E73]">
                  <span className="inline-flex items-center gap-1 sm:gap-1.5">
                    {CLOCK_12}
                    7 {$t('min')}
                  </span>
                  <Link to={CARD2_URL} onClick={stop} className="inline-flex items-center gap-1 text-[11px] sm:text-xs font-bold text-[#D87C2E] tracking-wider uppercase group-hover:gap-1.5 transition-all">
                    {$t('READ')}
                    {ARROW_10}
                  </Link>
                </div>
              </div>
            </div>

            {/* Card 3: AUDIO */}
            <div style={showAudio} className="bg-white rounded-2xl p-3 sm:p-5 border border-black/5 shadow-sm hover:shadow-md transition-all duration-300 flex items-center gap-3.5 sm:gap-5 group cursor-pointer" onClick={() => navigate(CARD3_URL)}>
              <div className="relative w-28 h-24 sm:w-56 sm:h-36 rounded-xl overflow-hidden shrink-0">
                <img src="/images/97042f77cf19751f9b66c4e64ee708a703a355dc.png" alt={$t('Compassion in Everyday Choices')} className="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" />
                <div className="absolute inset-0 bg-black/25 flex items-center justify-center">
                  <div className="w-8 h-8 sm:w-10 sm:h-10 rounded-full bg-white text-[#D87C2E] flex items-center justify-center shadow-md">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#D87C2E" strokeWidth="2" className="sm:w-4 sm:h-4"><path d="M3 18v-6a9 9 0 0 1 18 0v6" /><path d="M21 19a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3zM3 19a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3z" /></svg>
                  </div>
                </div>
              </div>
              <div className="flex flex-col justify-between flex-grow py-0.5 pr-1 min-h-[96px] sm:min-h-[116px]">
                <div>
                  <span className="font-['Inter'] text-[10px] sm:text-[11px] font-bold text-[#D87C2E] tracking-widest uppercase block mb-1 sm:mb-1.5">{$t('AUDIO')}</span>
                  <h4 className="font-['Cormorant_Garamond'] text-base sm:text-2xl font-semibold text-[#2C2520] group-hover:text-[#D87C2E] transition-colors leading-snug line-clamp-2">{$t('Compassion in Everyday Choices')}</h4>
                </div>
                <div className="flex items-center justify-between mt-2 sm:mt-3 font-['Inter'] text-[11px] sm:text-xs text-[#8E7E73]">
                  <span className="inline-flex items-center gap-1 sm:gap-1.5">
                    {CLOCK_12}
                    24 {$t('min')}
                  </span>
                  <Link to={CARD3_URL} onClick={stop} className="inline-flex items-center gap-1 text-[11px] sm:text-xs font-bold text-[#D87C2E] tracking-wider uppercase group-hover:gap-1.5 transition-all">
                    {$t('LISTEN')}
                    {ARROW_10}
                  </Link>
                </div>
              </div>
            </div>

          </div>

        </div>
      </div>
    </section>
  )
}

// hero.blade.php — Dive Deeper Banner
export function DiveDeeper({ s }) {
  return (
    <section className="bg-[#FDFBF7] px-4 sm:px-6 md:px-12 lg:px-16 pb-8 sm:pb-12 mt-4">
      <div className="max-w-[1000px] mx-auto relative rounded-3xl overflow-hidden shadow-sm h-[160px] flex flex-col md:flex-row items-center justify-between px-8 md:px-16 py-8">
        {/* Background Image */}
        <img src="/images/dive.png" alt="Dive deeper" className="absolute inset-0 w-full h-full object-cover z-0" style={{ opacity: 0.55, filter: 'blur(4px)', transform: 'scale(1.05)' }} />
        {/* Soft cream overlay for airy look */}
        <div className="absolute inset-0 z-0" style={{ background: 'rgba(253,251,247,0.45)' }}></div>

        {/* Banner Content */}
        <div className="relative z-10 max-w-lg mb-6 md:mb-0 md:pl-24">
          <p style={{ fontFamily: "'Cormorant Garamond', serif", fontSize: 'clamp(20px, 2.5vw, 24px)', fontWeight: 500, fontStyle: 'italic', color: '#2C2520', lineHeight: 1.3 }}>
            {nl2br(s.dive_banner_text)}
          </p>
        </div>
        <div className="relative z-10 shrink-0">
          <Link to="/blogs" style={{ display: 'inline-flex', alignItems: 'center', gap: '8px', height: '44px', borderRadius: '22px', border: '1.5px solid rgba(216, 124, 46,0.4)', background: 'rgba(253,251,247,0.8)', backdropFilter: 'blur(4px)', fontFamily: "'Inter', sans-serif", fontSize: '11px', fontWeight: 700, letterSpacing: '0.12em', color: '#D87C2E', textDecoration: 'none', textTransform: 'uppercase', transition: 'all 0.3s', padding: '0 24px' }} {...hoverStyle({ backgroundColor: '#D87C2E', color: '#FFF' }, { backgroundColor: 'rgba(253,251,247,0.8)', color: '#D87C2E' })}>
            {s.dive_banner_button_text}
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2.5" strokeLinecap="round" strokeLinejoin="round"><line x1="5" y1="12" x2="19" y2="12" /><polyline points="12 5 19 12 12 19" /></svg>
          </Link>
        </div>
      </div>
    </section>
  )
}
