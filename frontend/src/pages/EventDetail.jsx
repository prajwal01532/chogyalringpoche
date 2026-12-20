import { Link, useParams } from 'react-router-dom'
import { useApi } from '../lib/useApi'
import { useHead } from '../lib/useHead'
import NotFound from './NotFound'

// resources/views/event-detail.blade.php + the /events/{slug} route closure (GET /api/v1/events/{slug}):
// config/events.php entry → DB event (id / title LIKE) → placeholder event.
const DETAIL_CSS = `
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
`

export default function EventDetail() {
  const { slug } = useParams()
  const { data, loading, error } = useApi(`/events/${encodeURIComponent(slug)}`)
  useHead({ title: data?.title, description: data?.description ?? '' })

  if (error?.status === 404) return <NotFound />
  if (loading || !data) return <div className="page-loading">…</div>

  const event = data.event

  return (
    <>
      <style>{DETAIL_CSS}</style>

      {/* ─── DETAIL HERO ─── */}
      <section className="detail-hero pt-8 sm:pt-12 pb-4 sm:pb-6 px-4 relative overflow-hidden">
        <div className="absolute inset-0 pointer-events-none"></div>
        <div className="relative z-10 max-w-5xl mx-auto">
          <div className="mb-3">
            <Link to="/events" className="back-btn">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2.5" strokeLinecap="round" strokeLinejoin="round"><line x1="19" y1="12" x2="5" y2="12" /><polyline points="12 19 5 12 12 5" /></svg>
              Back to Events
            </Link>
          </div>
          <p className="section-label mb-1.5">{event.category_label}</p>
          <h1 className="section-heading text-3xl sm:text-4xl lg:text-5xl mb-3">{event.title}</h1>
          <div className="flex flex-wrap items-center gap-6 font-sans text-sm text-[#5B524A]">
            <span className="inline-flex items-center gap-2">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#D87C2E" strokeWidth="2"><rect x="3" y="4" width="18" height="18" rx="2" /><line x1="16" y1="2" x2="16" y2="6" /><line x1="8" y1="2" x2="8" y2="6" /><line x1="3" y1="10" x2="21" y2="10" /></svg>
              {event.date_long}
            </span>
            <span className="inline-flex items-center gap-2">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#D87C2E" strokeWidth="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z" /><circle cx="12" cy="10" r="3" /></svg>
              {event.location}
            </span>
          </div>
        </div>
      </section>

      {/* ─── MAIN CONTENT ─── */}
      <section className="bg-[#FDFBF7] pt-8 sm:pt-10 pb-16 sm:pb-20 px-4 sm:px-6 lg:px-8">
        <div className="max-w-5xl mx-auto">
          <div className="grid grid-cols-1 lg:grid-cols-3 gap-12">

            {/* LEFT COLUMN: CONTENT */}
            <div className="lg:col-span-2 space-y-8">
              {/* Large Image */}
              {event.image_url && (
                <div className="rounded-2xl overflow-hidden border border-[#D87C2E]/15 shadow-md" style={{ height: '380px' }}>
                  <img src={event.image_url} alt={event.title} className="w-full h-full object-cover" />
                </div>
              )}

              {/* Description Paragraphs */}
              <div className="space-y-6">
                <h2 className="font-serif text-3xl font-bold text-[#2C2520] mb-2">Event Information</h2>
                <div className="orange-divider mb-6"></div>
                <p className="body-text text-base whitespace-pre-line">{event.description}</p>
              </div>
            </div>

            {/* RIGHT COLUMN: SIDEBAR */}
            <div className="space-y-8 lg:sticky lg:top-[100px] h-fit">
              {/* Event Details Card */}
              <div className="metadata-card p-6">
                <h3 className="font-serif text-2xl font-bold text-[#2C2520] mb-4">Event Details</h3>
                <hr className="border-[#EDE3D5] mb-4" />
                <dl className="space-y-4">
                  <div>
                    <dt className="font-sans text-xs font-bold text-[#D87C2E] uppercase tracking-wider">Date & Time</dt>
                    <dd className="body-text text-sm mt-0.5">{event.date_short}</dd>
                  </div>
                  <div>
                    <dt className="font-sans text-xs font-bold text-[#D87C2E] uppercase tracking-wider">Location</dt>
                    <dd className="body-text text-sm mt-0.5">{event.location}</dd>
                  </div>
                  <div>
                    <dt className="font-sans text-xs font-bold text-[#D87C2E] uppercase tracking-wider">Category</dt>
                    <dd className="body-text text-sm mt-0.5">{event.category}</dd>
                  </div>
                  {event.details.map(({ label, value }) => (
                    <div key={label}>
                      <dt className="font-sans text-xs font-bold text-[#D87C2E] uppercase tracking-wider">{label}</dt>
                      <dd className="body-text text-sm mt-0.5">{value}</dd>
                    </div>
                  ))}
                </dl>

                <div className="mt-8 pt-6 border-t border-[#EDE3D5]">
                  <Link to="/contact" className="w-full inline-flex items-center justify-center gap-2 bg-[#D87C2E] text-white font-sans text-xs font-bold uppercase tracking-wider px-6 py-3.5 rounded-full hover:bg-[#C36720] transition-colors shadow-md shadow-[#D87C2E]/20">
                    Register / Inquire
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2.5"><line x1="5" y1="12" x2="19" y2="12" /><polyline points="12 5 19 12 12 19" /></svg>
                  </Link>
                </div>
              </div>
            </div>

          </div>
        </div>
      </section>

      {/* ─── CTA BANNER ─── */}
      <section className="relative bg-black py-16 sm:py-20 px-4 text-center overflow-hidden">
        <img src="/images/banner.png" alt="Prayer Flags" className="absolute inset-0 w-full h-full object-cover" />
        <div className="absolute inset-0 bg-black/70"></div>
        <div className="relative z-10 max-w-2xl mx-auto space-y-4">
          <h2 className="font-['Cormorant_Garamond',serif] text-3xl sm:text-4xl font-bold text-white leading-tight">Join Us in Practice and Service</h2>
          <p className="font-['Inter',sans-serif] text-sm text-white/80 leading-relaxed max-w-xl mx-auto">
            Participate in upcoming retreats, teachings, and events to deepen your practice and cultivate wisdom.
          </p>
          <div className="flex flex-row items-center justify-center gap-4 pt-2">
            <Link to="/contact" className="inline-flex items-center px-6 py-2.5 bg-[#D87C2E] text-white rounded-md font-['Inter',sans-serif] text-xs font-semibold tracking-wider uppercase transition-colors hover:bg-[#b86c28]">Register / Inquire</Link>
            <Link to="/events" className="inline-flex items-center px-6 py-2.5 border border-white/40 text-white rounded-md font-['Inter',sans-serif] text-xs font-semibold tracking-wider uppercase transition-colors hover:border-white">All Events</Link>
          </div>
        </div>
      </section>
    </>
  )
}
