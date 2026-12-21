import { useState } from 'react'
import { Link } from 'react-router-dom'
import { useApi } from '../lib/useApi'
import { useT } from '../lib/i18n'
import { useHead } from '../lib/useHead'
import EventLink from '../components/content/EventLink'
import { important } from '../components/content/important'
import NotFound from './NotFound'
import { nl2br } from '../lib/text'

// resources/views/livewire/events.blade.php + app/Livewire/Events.php (GET /api/v1/pages/events?filter=)
export default function Events() {
  const t = useT()
  // public string $activeFilter = 'All'; setFilter() re-renders with the filtered events
  const [activeFilter, setFilter] = useState('All')
  const { data, error } = useApi('/pages/events', { filter: activeFilter })
  useHead({
    title: data?.title || 'Teachings & Events Calendar - Chogyal Rinpoche',
    description: data?.description || 'Join upcoming retreats, seminars, workshops, and meditation teachings with Chogyal Rinpoche. Keep track of global spiritual events.',
  })

  if (error?.status === 404) return <NotFound />
  if (!data) return <div className="page-loading">…</div>

  const s = data.texts
  const featured = data.featured
  const upcomingEvents = data.upcoming || []
  const pastEvents = data.past || []
  const filters = data.filters || ['All', 'Retreat', 'Yoga', 'Seminar']

  return (
    <div>

      {/* ============ HERO ============ */}

      <section className="bg-[#FAF8F5] border-b border-black/5 pt-3 sm:pt-8 pb-4 sm:pb-8">
        <div className="max-w-[1200px] mx-auto px-4 sm:px-6">
          <div className="grid lg:grid-cols-2 gap-4 lg:gap-12 items-center">

            {/* Left: heading + copy + CTAs */}
            <div>
              <h1 className="font-serif text-[32px] sm:text-[40px] md:text-[52px] font-light text-[#2C2520] leading-[1.1] mb-3 sm:mb-6">
                {s.hero_title}{' '}
                <em className="not-italic font-normal text-[#D87C2E] italic">{s.hero_title_italic}</em>
              </h1>

              <div className="flex items-center gap-2 mb-3 sm:mb-6">
                <span className="w-1 h-1 rounded-full bg-[#D87C2E]/40"></span>
                <span className="w-1 h-1 rounded-full bg-[#D87C2E]/60"></span>
                <span className="w-8 h-px bg-[#D87C2E]/40"></span>
                <span className="w-1 h-1 rounded-full bg-[#D87C2E]/60"></span>
                <span className="w-1 h-1 rounded-full bg-[#D87C2E]/40"></span>
              </div>

              <p className="font-sans text-xs sm:text-sm text-[#7E7367] leading-relaxed max-w-md mb-3 sm:mb-9">
                {nl2br(s.hero_desc)}
              </p>


            </div>

            {/* Right: featured upcoming event or placeholder */}
            <div className="relative rounded-2xl sm:rounded-[24px] overflow-hidden shadow-xl sm:shadow-2xl shadow-black/10">
              {featured ? (
                <img src={featured.image_url} alt={featured.title}
                  className="w-full h-[260px] sm:h-[440px] object-cover" />
              ) : (
                <img src="/images/meditation-practice.png" alt="Teachings"
                  className="w-full h-[260px] sm:h-[440px] object-cover" />
              )}
              <div className="absolute inset-0 bg-gradient-to-t from-[#1C1714]/90 via-[#1C1714]/50 to-transparent backdrop-blur-[2.5px]"></div>

              {featured && (
                <div className="absolute bottom-0 left-0 right-0 p-4 sm:p-7 text-white z-10">
                  <p className="text-[#F4A65B] text-[10px] sm:text-[11px] font-bold tracking-[0.12em] uppercase mb-1 sm:mb-2">
                    {featured.label}
                  </p>
                  <h3 className="font-serif text-lg sm:text-2xl font-semibold leading-snug mb-2 sm:mb-3 text-white" ref={important({ color: '#ffffff' })}>{featured.title}</h3>
                  <div className="flex flex-wrap items-center gap-x-4 gap-y-1 font-sans text-xs text-white/85 mb-2" ref={important({ color: 'rgba(255,255,255,0.9)' })}>
                    <span className="inline-flex items-center gap-1.5">
                      <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2"><rect x="3" y="4" width="18" height="18" rx="2" /><line x1="16" y1="2" x2="16" y2="6" /><line x1="8" y1="2" x2="8" y2="6" /><line x1="3" y1="10" x2="21" y2="10" /></svg>
                      {featured.date}
                    </span>
                    <span className="inline-flex items-center gap-1.5">
                      <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z" /><circle cx="12" cy="10" r="3" /></svg>
                      {featured.location}
                    </span>
                  </div>
                  <EventLink to={featured.url}
                    className="inline-flex items-center gap-2 bg-[#D87C2E] font-sans text-xs sm:text-sm font-semibold px-4 sm:px-6 py-2 sm:py-3 rounded-full hover:bg-[#C36720] transition-colors mt-2 sm:mt-4 text-white" ref={important({ color: '#ffffff' })}>
                    {s.view_details}
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2.5"><line x1="5" y1="12" x2="19" y2="12" /><polyline points="12 5 19 12 12 19" /></svg>
                  </EventLink>
                </div>
              )}
            </div>
          </div>
        </div>
      </section>

      {/* ============ FILTER PILLS ============ */}

      <section className="bg-white border-b border-black/5 py-3 sm:py-6">
        <div className="max-w-[1200px] mx-auto px-4 sm:px-6 flex flex-wrap gap-2 sm:gap-3">
          {filters.map((f) => (
            <button
              key={f}
              type="button"
              onClick={() => setFilter(f)}
              className={'font-sans text-xs sm:text-sm font-medium px-4 sm:px-6 py-1.5 sm:py-2.5 rounded-full border transition-colors '
                + (activeFilter === f ? 'bg-[#D87C2E] border-[#D87C2E] text-white shadow-md shadow-[#D87C2E]/20' : 'bg-white border-black/10 text-[#5C5248] hover:border-[#D87C2E] hover:text-[#D87C2E]')}>
              {t('site.events.' + (f === 'All' ? 'all_activity' : f.toLowerCase()))}
            </button>
          ))}
        </div>
      </section>

      {/* ============ UPCOMING EVENTS ============ */}

      <section className="bg-white py-4 sm:py-10">
        <div className="max-w-[1200px] mx-auto px-4 sm:px-6">
          <h2 className="font-serif text-2xl sm:text-3xl font-light text-[#2C2520] mb-2 sm:mb-3">
            {s.upcoming}
          </h2>

          {upcomingEvents.length === 0 ? (
            <div className="text-center py-12 sm:py-20 bg-[#FAF8F5] rounded-2xl border border-dashed border-black/10">
              <p className="font-sans text-sm sm:text-base text-[#9E9285]">{s.no_events}</p>
            </div>
          ) : (
            <div className="grid md:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-8">
              {upcomingEvents.map((event) => (
                <div key={event.id} className="bg-[#FAF8F5] border border-black/5 rounded-2xl overflow-hidden shadow-sm hover:shadow-md transition-shadow flex flex-col h-full">
                  <div className="relative h-36 sm:h-48 overflow-hidden bg-black/5">
                    {event.image_url ? (
                      <img src={event.image_url} alt={event.title}
                        className="w-full h-full object-cover" />
                    ) : (
                      <div className="w-full h-full flex items-center justify-center text-black/20">No image</div>
                    )}
                    <span className="absolute top-3 left-3 sm:top-4 sm:left-4 bg-white/95 text-[#2C2520] font-sans text-[10px] sm:text-xs font-semibold px-2.5 py-0.5 sm:px-3 sm:py-1 rounded-full uppercase tracking-wider shadow-sm">
                      {t('site.events.' + event.category)}
                    </span>
                  </div>
                  <div className="p-3.5 sm:p-6 flex flex-col flex-grow">
                    <div className="flex items-center gap-2 text-[11px] sm:text-xs text-[#D87C2E] font-semibold mb-1.5 sm:mb-3">
                      <span className="uppercase tracking-wider">{event.day}</span>
                      <span>·</span>
                      <span>{event.date}</span>
                    </div>
                    <h3 className="font-serif text-lg sm:text-xl font-semibold text-[#2C2520] mb-1.5 sm:mb-3 line-clamp-2">{event.title}</h3>
                    <p className="font-sans text-xs sm:text-sm text-[#7E7367] leading-relaxed mb-3 sm:mb-6 line-clamp-3 flex-grow">
                      {nl2br(event.description)}
                    </p>
                    <div className="border-t border-black/5 pt-2.5 sm:pt-4 mt-auto flex items-center justify-between">
                      <span className="inline-flex items-center gap-1.5 font-sans text-[11px] sm:text-xs text-[#9E9285] truncate max-w-[150px]">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z" /><circle cx="12" cy="10" r="3" /></svg>
                        {event.location}
                      </span>
                      <EventLink to={event.url}
                        className="inline-flex items-center gap-1 text-[#D87C2E] font-sans text-[10px] sm:text-xs font-bold uppercase tracking-wider hover:text-[#C36720] transition-colors">
                        {s.view_details}
                        <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="3"><line x1="5" y1="12" x2="19" y2="12" /><polyline points="12 5 19 12 12 19" /></svg>
                      </EventLink>
                    </div>
                  </div>
                </div>
              ))}
            </div>
          )}
        </div>
      </section>

      {/* ============ PAST EVENTS ============ */}

      <section className="bg-[#FAF8F5] py-4 sm:py-10 border-t border-black/5">
        <div className="max-w-[1200px] mx-auto px-4 sm:px-6">
          <h2 className="font-serif text-2xl sm:text-3xl font-light text-[#2C2520] mb-2 sm:mb-3">
            {s.past}
          </h2>

          {pastEvents.length === 0 ? (
            <div className="text-center py-10">
              <p className="font-sans text-sm text-[#9E9285]">{t('site.events_page.no_past_events', { default: 'No past events found.' })}</p>
            </div>
          ) : (
            <div className="grid md:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-8">
              {pastEvents.map((event) => (
                <div key={event.id} className="bg-white border border-black/5 rounded-2xl overflow-hidden shadow-sm hover:shadow-md transition-shadow flex flex-col h-full">
                  <div className="relative h-36 sm:h-48 overflow-hidden bg-black/5">
                    {event.image_url ? (
                      <img src={event.image_url} alt={event.title}
                        className="w-full h-full object-cover grayscale opacity-75" />
                    ) : (
                      <div className="w-full h-full flex items-center justify-center text-black/20">No image</div>
                    )}
                    <span className="absolute top-3 left-3 sm:top-4 sm:left-4 bg-white/95 text-[#2C2520] font-sans text-[10px] sm:text-xs font-semibold px-2.5 py-0.5 sm:px-3 sm:py-1 rounded-full uppercase tracking-wider shadow-sm">
                      {t('site.events.' + event.category)}
                    </span>
                  </div>
                  <div className="p-3.5 sm:p-6 flex flex-col flex-grow">
                    <div className="flex items-center gap-2 text-[11px] sm:text-xs text-[#9E9285] font-semibold mb-1.5 sm:mb-3">
                      <span className="uppercase tracking-wider">{event.day}</span>
                      <span>·</span>
                      <span>{event.date}</span>
                    </div>
                    <h3 className="font-serif text-lg sm:text-xl font-semibold text-[#2C2520]/80 mb-1.5 sm:mb-3 line-clamp-2">{event.title}</h3>
                    <p className="font-sans text-xs sm:text-sm text-[#9E9285] leading-relaxed mb-3 sm:mb-6 line-clamp-3 flex-grow">
                      {nl2br(event.description)}
                    </p>
                    <div className="border-t border-black/5 pt-2.5 sm:pt-4 mt-auto flex items-center justify-between">
                      <span className="inline-flex items-center gap-1.5 font-sans text-[11px] sm:text-xs text-[#9E9285] truncate max-w-[150px]">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z" /><circle cx="12" cy="10" r="3" /></svg>
                        {event.location}
                      </span>
                      <EventLink to={event.url}
                        className="inline-flex items-center gap-1 text-[#9E9285] font-sans text-[10px] sm:text-xs font-bold uppercase tracking-wider hover:text-[#C36720] transition-colors">
                        {s.view_details}
                        <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="3"><line x1="5" y1="12" x2="19" y2="12" /><polyline points="12 5 19 12 12 19" /></svg>
                      </EventLink>
                    </div>
                  </div>
                </div>
              ))}
            </div>
          )}
        </div>
      </section>

      {/* ============ MORE INFO & CALLOUTS ============ */}

      <section className="bg-white py-6 sm:py-10 border-t border-black/5">
        <div className="max-w-[1200px] mx-auto px-6">
          <div className="grid md:grid-cols-2 gap-8">
            {/* Join Live */}
            <div className="relative rounded-2xl overflow-hidden min-h-[240px] flex items-end p-8">
              <img src="/images/webcast-hands.png" alt="" className="absolute inset-0 w-full h-full object-cover" />
              <div className="absolute inset-0 bg-gradient-to-t from-[#1C1714]/90 via-[#1C1714]/50 to-transparent backdrop-blur-[2.5px]"></div>
              <div className="relative z-10 text-white">
                <p className="flex items-center gap-2 text-[11px] font-bold tracking-[0.1em] uppercase text-[#F4A65B] mb-3">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2"><path d="M9 19V6l12-3v13" /><circle cx="6" cy="18" r="3" /><circle cx="18" cy="16" r="3" /></svg>
                  {s.cant_travel}
                </p>
                <p className="font-sans text-sm text-white mb-5" ref={important({ color: 'rgba(255, 255, 255, 0.95)' })}>{s.cant_travel_desc}</p>
                <Link to="/contact" className="inline-flex items-center gap-2 bg-[#D87C2E] text-white font-sans text-sm font-semibold px-6 py-3 rounded-full hover:bg-[#C36720] transition-colors mb-3" ref={important({ color: '#ffffff' })}>
                  {s.book_webcast}
                  <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2.5"><line x1="5" y1="12" x2="19" y2="12" /><polyline points="12 5 19 12 12 19" /></svg>
                </Link>
                <p className="font-sans text-xs text-white/80" ref={important({ color: 'rgba(255, 255, 255, 0.8)' })}>{s.recorded_desc}</p>
              </div>
            </div>

            {/* Impact / Orphanage */}
            <div className="relative rounded-2xl overflow-hidden min-h-[240px] flex items-end p-8">
              <img src="/images/orphanage-kids.png" alt="" className="absolute inset-0 w-full h-full object-cover" />
              <div className="absolute inset-0 bg-gradient-to-t from-[#1C1714]/90 via-[#1C1714]/50 to-transparent backdrop-blur-[2.5px]"></div>
              <div className="relative z-10 text-white max-w-md">
                <p className="flex items-center gap-2 text-[11px] font-bold tracking-[0.1em] uppercase text-[#F4A65B] mb-3">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.6l-1-1a5.5 5.5 0 0 0-7.8 7.8l1 1L12 21l7.8-7.6 1-1a5.5 5.5 0 0 0 0-7.8z" /></svg>
                  {s.participation_impact}
                </p>
                <h3 className="font-serif text-2xl font-semibold leading-snug mb-2 text-white" ref={important({ color: '#ffffff' })}>
                  {s.impact_title}
                </h3>
                <p className="font-sans text-sm text-white mb-4" ref={important({ color: 'rgba(255, 255, 255, 0.95)' })}>
                  {s.impact_desc}
                </p>
                <Link to="/project/sertshang-home" className="inline-flex items-center gap-1.5 font-sans text-sm font-semibold text-[#F4A65B] hover:underline" ref={important({ color: '#F4A65B' })}>
                  {s.learn_project}
                  <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2.5"><line x1="5" y1="12" x2="19" y2="12" /><polyline points="12 5 19 12 12 19" /></svg>
                </Link>
              </div>
            </div>
          </div>

        </div>
      </section>

      {/* ============ QUOTE BANNER ============ */}

      <section className="relative bg-black py-16 sm:py-24 px-6 overflow-hidden">
        <img src="/images/banner.png" alt="Prayer Flags" className="absolute inset-0 w-full h-full object-cover" />
        <div className="absolute inset-0 bg-black/70"></div>
        <div className="relative z-10 max-w-4xl mx-auto text-center space-y-5">
          <p style={{ fontFamily: "'Cormorant Garamond', serif", fontSize: 'clamp(26px, 3.5vw, 44px)', fontWeight: '500', fontStyle: 'italic', color: '#ffffff', lineHeight: '1.35', maxWidth: '880px', margin: '0 auto 16px' }}>
            &ldquo;{s.quote}&rdquo;
          </p>
          <p style={{ fontFamily: "'Inter', sans-serif", fontSize: '15px', fontWeight: '600', letterSpacing: '0.2em', color: 'rgba(255,255,255,0.9)', textTransform: 'uppercase' }}>&mdash; {s.quote_author}</p>
        </div>
      </section>

    </div>
  )
}
