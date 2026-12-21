import { useState } from 'react'
import { Link } from 'react-router-dom'
import { useT } from '../lib/i18n'
import { useApi } from '../lib/useApi'
import { useHead } from '../lib/useHead'
import NotFound from './NotFound'
import { nl2br } from '../lib/text'

// livewire/media.blade.php + app/Livewire/Media.php (data: GET /api/v1/pages/media)
const WAVE = [40, 60, 30, 80, 50, 65, 35, 90, 45, 55, 70, 40, 60]

function ViewAll({ t }) {
  return (
    <a href="#" className="flex items-center gap-1 text-xs font-bold text-[#2C2520] hover:text-[#D87C2E] transition flex-none">
      {t('site.media_page.view_all')}
      <svg className="w-3 h-3" fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" d="M9 5l7 7-7 7"/></svg>
    </a>
  )
}

export default function Media() {
  const t = useT()
  const { data: d, loading, error } = useApi('/pages/media')
  const [playerTab, setPlayerTab] = useState('audio')

  useHead({
    title: 'Media, Videos & Albums - Chogyal Rinpoche',
    description: 'Watch filmed retreats, listen to sacred chants albums, and access audio-visual teachings by Chogyal Rinpoche online.',
  })

  if (error && error.status === 404) return <NotFound />
  if (loading || !d) return <div className="page-loading">…</div>

  const scrollTo = (id) => (e) => {
    e.preventDefault()
    document.getElementById(id).scrollIntoView({ behavior: 'smooth' })
  }
  const heroImage = d.hero_image || '/images/herosection.png'

  return (
    <div className="bg-[#FBF6EF] min-h-screen text-[#2C2520] font-sans">

      {/* ─── HERO ─── */}
      <section className="px-4 sm:px-6 pt-3 sm:pt-12 pb-3 sm:pb-16">
        <div className="max-w-[1200px] mx-auto grid grid-cols-1 lg:grid-cols-2 gap-4 lg:gap-10 items-center">

          {/* Hero image */}
          <div className="relative rounded-2xl overflow-hidden aspect-[16/9] sm:aspect-[4/3] shadow-md">
            <img src={heroImage} alt="Chogyal Rinpoche" className="w-full h-full object-cover" />
            <Link to="/media/retreat/0" className="absolute inset-0 flex items-center justify-center group">
              <span className="w-12 h-12 sm:w-16 sm:h-16 rounded-full border border-white/70 bg-black/20 backdrop-blur-sm flex items-center justify-center text-white group-hover:bg-black/35 group-hover:scale-105 transition">
                <svg className="w-5 h-5 sm:w-6 sm:h-6 fill-current ml-1" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
              </span>
            </Link>
            <div className="absolute bottom-3 left-3 sm:bottom-4 sm:left-4 flex items-center gap-1.5 text-white text-[11px] sm:text-xs font-semibold drop-shadow">
              <svg className="w-3.5 h-3.5" fill="none" stroke="currentColor" strokeWidth="1.8" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" d="M12 21s-7-6.1-7-11a7 7 0 1114 0c0 4.9-7 11-7 11z"/><circle cx="12" cy="10" r="2.3" strokeLinecap="round" strokeLinejoin="round"/></svg>
              {d.hero_place}
            </div>
          </div>

          {/* Hero copy */}
          <div className="space-y-2 sm:space-y-5 lg:pl-6">
            <span className="text-[10px] sm:text-[11px] font-bold tracking-[0.25em] uppercase text-[#D87C2E]">{d.hero_label}</span>
            <h1 className="font-serif text-2xl sm:text-5xl font-medium text-[#2C2520] leading-[1.15]" dangerouslySetInnerHTML={{ __html: d.hero_title }} />
            <p className="text-xs sm:text-sm text-[#5C5248] leading-relaxed max-w-md">
              {nl2br(d.hero_desc)}
            </p>
            <div className="flex items-center gap-2 sm:gap-4 pt-1">
              <a href="#podcasts-section" onClick={scrollTo('podcasts-section')} className="inline-flex items-center gap-1.5 sm:gap-2 bg-[#D87C2E] text-white text-[11px] sm:text-xs font-bold uppercase tracking-wider px-4 sm:px-6 py-2 sm:py-3 rounded-full hover:bg-[#C36720] transition shadow-md cursor-pointer">
                <svg className="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M9 3v6l4-3-4-3zM3 13a1 1 0 011-1h1v6H4a1 1 0 01-1-1v-4zm5-1h1a1 1 0 011 1v6a1 1 0 01-1 1H8v-8zm5 3a1 1 0 011-1h1v4a1 1 0 01-1 1h-1v-4z"/></svg>
                {d.listen_btn}
              </a>
              <a href="#retreats-section" onClick={scrollTo('retreats-section')} className="inline-flex items-center gap-1.5 sm:gap-2 border border-[#2C2520]/20 text-[#2C2520] text-[11px] sm:text-xs font-bold uppercase tracking-wider px-4 sm:px-6 py-2 sm:py-3 rounded-full hover:border-[#2C2520]/40 hover:text-[#D87C2E] transition cursor-pointer">
                <svg className="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                {d.watch_btn}
              </a>
            </div>
          </div>
        </div>
      </section>

      {/* ─── PODCASTS ─── */}
      <section id="podcasts-section" className="px-6 py-8">
        <div className="max-w-[1200px] mx-auto space-y-5">
          <div className="flex items-end justify-between">
            <div>
              <div className="flex items-center gap-2">
                <svg className="w-3.5 h-3.5 text-[#D87C2E]" fill="none" stroke="currentColor" strokeWidth="1.8" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" d="M12 15a3 3 0 003-3V6a3 3 0 00-6 0v6a3 3 0 003 3zM19 11a7 7 0 01-14 0M12 18v3"/></svg>
                <span className="text-[11px] font-bold tracking-[0.2em] uppercase text-[#D87C2E]">{d.podcasts_label}</span>
              </div>
              <p className="text-xs text-[#7E7367] mt-1.5">{d.podcasts_desc}</p>
            </div>
            <ViewAll t={t} />
          </div>

          <div className="grid grid-cols-2 lg:grid-cols-4 gap-5">
            {d.podcasts.map((p, i) => (
              <Link key={i} to={`/media/podcast/${i}`} className="bg-white rounded-xl overflow-hidden border border-[#2C2520]/[0.06] hover:border-[#D87C2E] transition shadow-sm group block">
                <div className="relative aspect-[4/3] overflow-hidden">
                  <img src={'/images/' + p.img} alt={p.title} className="w-full h-full object-cover group-hover:scale-105 transition duration-500" />
                  <div className="absolute inset-0 bg-gradient-to-t from-black/55 via-black/0 to-black/0"></div>
                  <span className="absolute top-2.5 right-2.5 bg-white/90 text-[#2C2520] text-[8px] font-bold tracking-widest uppercase px-2 py-1 rounded-full">Podcast</span>
                  <span className="absolute bottom-2.5 left-2.5 text-white text-[10px] font-bold">{p.duration}</span>
                  <span className="absolute bottom-2 right-2 w-8 h-8 rounded-full bg-white/95 flex items-center justify-center text-[#D87C2E] shadow group-hover:scale-110 transition">
                    <svg className="w-3.5 h-3.5 fill-current ml-0.5" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                  </span>
                </div>
                <div className="p-4 space-y-1.5">
                  <h3 className="font-serif text-sm font-bold text-[#2C2520] leading-snug group-hover:text-[#D87C2E] transition-colors">{p.title}</h3>
                  <span className="inline-flex items-center gap-1 text-[11px] font-bold text-[#D87C2E]">
                    {d.listen_btn}
                    <svg className="w-3 h-3" fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                  </span>
                </div>
              </Link>
            ))}
          </div>
        </div>
      </section>

      {/* ─── FILMED RETREATS ─── */}
      <section id="retreats-section" className="px-6 py-8">
        <div className="max-w-[1200px] mx-auto space-y-5">
          <div className="flex items-end justify-between">
            <div>
              <div className="flex items-center gap-2">
                <svg className="w-3.5 h-3.5 text-[#D87C2E]" fill="none" stroke="currentColor" strokeWidth="1.8" viewBox="0 0 24 24"><rect x="3" y="6" width="14" height="12" rx="2"/><path strokeLinecap="round" strokeLinejoin="round" d="M17 10l4-2v8l-4-2"/></svg>
                <span className="text-[11px] font-bold tracking-[0.2em] uppercase text-[#D87C2E]">{d.retreats_label}</span>
              </div>
              <p className="text-xs text-[#7E7367] mt-1.5">{d.retreats_desc}</p>
            </div>
            <ViewAll t={t} />
          </div>

          <div className="grid grid-cols-2 lg:grid-cols-4 gap-5">
            {d.retreats.map((r, i) => (
              <Link key={i} to={`/media/retreat/${i}`} className="space-y-2.5 group block">
                <div className="relative rounded-xl overflow-hidden aspect-[4/3] shadow-sm">
                  <img src={'/images/' + r.img} alt={r.title} className="w-full h-full object-cover group-hover:scale-105 transition duration-500" />
                  <div className="absolute inset-0 bg-black/25 group-hover:bg-black/35 transition"></div>
                  <span className="absolute top-2.5 left-2.5 bg-black/60 text-white text-[10px] font-bold px-2 py-1 rounded-md">{r.duration}</span>
                  <span className="absolute inset-0 flex items-center justify-center">
                    <span className="w-11 h-11 rounded-full border border-white/80 flex items-center justify-center text-white group-hover:scale-110 transition">
                      <svg className="w-4 h-4 fill-current ml-0.5" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                    </span>
                  </span>
                </div>
                <h3 className="font-serif text-sm font-bold text-[#2C2520] leading-snug group-hover:text-[#D87C2E] transition-colors">{r.title}</h3>
                <div className="flex items-center gap-1.5 text-[10px] text-[#7E7367] font-semibold">
                  <svg className="w-3 h-3" fill="none" stroke="currentColor" strokeWidth="1.8" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" d="M12 21s-7-6.1-7-11a7 7 0 1114 0c0 4.9-7 11-7 11z"/><circle cx="12" cy="10" r="2.3" strokeLinecap="round" strokeLinejoin="round"/></svg>
                  {r.place}
                  <span>·</span>
                  {r.kind}
                </div>
              </Link>
            ))}
          </div>
        </div>
      </section>

      {/* ─── STREAMING ALBUMS ─── */}
      <section className="px-6 py-8">
        <div className="max-w-[1200px] mx-auto space-y-5">
          <div className="flex items-end justify-between">
            <div>
              <div className="flex items-center gap-2">
                <svg className="w-3.5 h-3.5 text-[#D87C2E]" fill="currentColor" viewBox="0 0 24 24"><path d="M12 1a3 3 0 00-3 3v8a3 3 0 006 0V4a3 3 0 00-3-3zM5 11v1a7 7 0 0014 0v-1h-2v1a5 5 0 01-10 0v-1H5zm6 10.93V22h2v-.07a8.02 8.02 0 006.93-6.93h-2.06A6 6 0 0111 21.93z"/></svg>
                <span className="text-[11px] font-bold tracking-[0.2em] uppercase text-[#D87C2E]">{d.albums_label}</span>
              </div>
              <p className="text-xs text-[#7E7367] mt-1.5">{d.albums_desc}</p>
            </div>
            <ViewAll t={t} />
          </div>

          <div className="grid grid-cols-2 lg:grid-cols-4 gap-5">
            {d.albums.map((a, i) => (
              <Link key={i} to={`/media/album/${i}`} className="rounded-xl overflow-hidden p-5 flex flex-col justify-between bg-[linear-gradient(160deg,#2E2216,#17110B)] min-h-[168px] group hover:shadow-lg border border-transparent hover:border-[#D87C2E]/30 transition duration-300 block">
                <span className="w-9 h-9 rounded-full border border-[#D87C2E]/40 flex items-center justify-center text-[#D87C2E] group-hover:border-[#D87C2E] transition-colors">
                  <svg className="w-4 h-4" fill="none" stroke="currentColor" strokeWidth="1.5" viewBox="0 0 24 24"><circle cx="12" cy="12" r="7"/><circle cx="12" cy="12" r="2.5"/></svg>
                </span>
                <div className="space-y-2">
                  <div>
                    <h3 className="font-serif text-sm font-bold text-white leading-snug group-hover:text-[#D87C2E] transition-colors">{a.title}</h3>
                    <p className="text-[10px] text-white/50 mt-0.5">{a.meta}</p>
                  </div>
                  <span className="inline-flex items-center gap-1.5 text-[10px] font-bold text-[#D87C2E] group-hover:text-[#E9A15C] transition">
                    <span className="w-5 h-5 rounded-full border border-[#D87C2E]/50 flex items-center justify-center">
                      <svg className="w-2.5 h-2.5 fill-current ml-0.5" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                    </span>
                    {t('site.media_page.play_album')}
                  </span>
                </div>
              </Link>
            ))}
          </div>
        </div>
      </section>

      {/* ─── NOW PLAYING ─── */}
      <section className="px-6 py-8">
        <div className="max-w-[1200px] mx-auto">
          <div className="bg-white rounded-2xl border border-[#2C2520]/[0.06] shadow-sm overflow-hidden">
            <div className="grid grid-cols-1 lg:grid-cols-[280px_1fr_260px]">

              {/* Thumbnail + mini controls */}
              <div className="p-5 space-y-4 border-b lg:border-b-0 lg:border-r border-[#2C2520]/[0.06]">
                <div className="relative rounded-lg overflow-hidden aspect-[4/3]">
                  <img src={heroImage} alt="The Art of Inner Peace" className="w-full h-full object-cover" />
                  <Link to="/media/retreat/0" className="absolute inset-0 flex items-center justify-center bg-black/20 hover:bg-black/35 transition group">
                    <span className="w-12 h-12 rounded-full bg-white/95 flex items-center justify-center text-[#D87C2E] group-hover:scale-110 transition shadow-lg">
                      <svg className="w-5 h-5 fill-current ml-0.5" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                    </span>
                  </Link>
                  <span className="absolute bottom-2 right-2 bg-black/60 text-white text-[9px] font-bold px-1.5 py-0.5 rounded">12:34 / 46:00</span>
                </div>

                <div className="flex items-center gap-3">
                  <Link to="/media/retreat/0" className="w-8 h-8 rounded-full bg-[#D87C2E] text-white flex items-center justify-center flex-none hover:bg-[#C36720] transition">
                    <svg className="w-3.5 h-3.5 fill-current ml-0.5" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                  </Link>
                  <svg className="w-3.5 h-3.5 text-[#7E7367] flex-none" fill="currentColor" viewBox="0 0 24 24"><path d="M3 9v6h4l5 5V4L7 9H3zm13.5 3c0-1.77-1.02-3.29-2.5-4.03v8.05c1.48-.73 2.5-2.25 2.5-4.02z"/></svg>
                  <input type="range" min="0" max="100" defaultValue="27" className="flex-grow accent-[#D87C2E] h-1" />
                  <span className="text-[9px] text-[#7E7367] font-semibold flex-none">12:34 / 46:00</span>
                </div>
              </div>

              {/* Title + progress */}
              <div className="p-6 space-y-4 border-b lg:border-b-0 lg:border-r border-[#2C2520]/[0.06]">
                <div>
                  <h3 className="font-serif text-2xl font-bold text-[#2C2520]">{d.now_playing.title}</h3>
                  <p className="text-xs text-[#7E7367] mt-1">{d.now_playing.place}, {d.now_playing.kind} · 46 min</p>
                </div>

                <div className="flex items-end gap-[3px] h-10">
                  {Array.from({ length: 46 }, (_, i) => (
                    <span key={i} className={'w-[3px] rounded-full ' + (i < 13 ? 'bg-[#D87C2E]' : 'bg-[#2C2520]/10')} style={{ height: WAVE[i % 13] + '%' }}></span>
                  ))}
                </div>
                <div className="flex items-center justify-between text-[10px] text-[#7E7367] font-semibold">
                  <span>12:34</span>
                  <span>46:00</span>
                </div>

                <Link to="/media/retreat/0" className="inline-flex items-center gap-1.5 text-xs font-bold text-[#D87C2E] hover:text-[#C36720] transition">
                  <svg className="w-3.5 h-3.5" fill="none" stroke="currentColor" strokeWidth="1.8" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path strokeLinecap="round" strokeLinejoin="round" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                  Watch Teaching
                </Link>
              </div>

              {/* Tracks */}
              <div className="p-6 space-y-4">
                <div className="inline-flex bg-[#F3EEE4] rounded-full p-1 text-[11px] font-bold">
                  <button onClick={() => setPlayerTab('audio')} className={'px-4 py-1.5 rounded-full transition ' + (playerTab === 'audio' ? 'bg-[#D87C2E] text-white' : 'text-[#5C5248]')}>{t('site.media_page.audio_tab')}</button>
                  <button onClick={() => setPlayerTab('video')} className={'px-4 py-1.5 rounded-full transition ' + (playerTab === 'video' ? 'bg-[#D87C2E] text-white' : 'text-[#5C5248]')}>{t('site.media_page.video_tab')}</button>
                </div>

                <div>
                  <h4 className="text-[10px] font-bold tracking-[0.15em] uppercase text-[#7E7367] mb-2">{t('site.media_page.tracks_label')}</h4>
                  <ul className="space-y-1.5">
                    {d.tracks.map((tr) => (
                      <li key={tr.n} className={'flex items-center gap-2.5 text-xs py-1 hover:text-[#D87C2E] cursor-pointer transition ' + (tr.n === 1 ? 'text-[#D87C2E] font-bold' : 'text-[#5C5248]')}>
                        <span className="w-4 text-[10px] font-semibold flex-none">{tr.n}.</span>
                        <span className="flex-grow truncate">{tr.title}</span>
                        <span className="text-[10px] font-semibold text-[#7E7367] flex-none">{tr.duration}</span>
                      </li>
                    ))}
                  </ul>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      {/* ─── QUOTE BANNER ─── */}
      <section className="relative bg-black py-16 sm:py-24 px-6 overflow-hidden mt-8">
        <img src="/images/banner.png" alt="Prayer Flags" className="absolute inset-0 w-full h-full object-cover" />
        <div className="absolute inset-0 bg-black/70"></div>
        <div className="relative z-10 max-w-4xl mx-auto text-center space-y-5">
          <p style={{ fontFamily: "'Cormorant Garamond', serif", fontSize: 'clamp(26px, 3.5vw, 44px)', fontWeight: '500', fontStyle: 'italic', color: '#ffffff', lineHeight: '1.35', maxWidth: '880px', margin: '0 auto 16px' }} dangerouslySetInnerHTML={{ __html: '\u201C' + (d.quote_text ?? '') + '\u201D' }} />
          <p style={{ fontFamily: "'Inter', sans-serif", fontSize: '15px', fontWeight: '600', letterSpacing: '0.2em', color: 'rgba(255,255,255,0.9)', textTransform: 'uppercase' }}>&mdash; {d.quote_author}</p>
        </div>
      </section>

    </div>
  )
}
