import { useApi } from '../lib/useApi'
import { useHead } from '../lib/useHead'
import ContactForm from '../components/contact/ContactForm'
import NotFound from './NotFound'
import { nl2br } from '../lib/text'

// livewire/contact.blade.php + app/Livewire/Contact.php (data: GET /api/v1/pages/contact)

const HUB_ICONS = [
  <svg key="1" className="w-4 h-4 sm:w-5 sm:h-5 text-[#D87C2E]" fill="none" stroke="currentColor" strokeWidth="1.5" viewBox="0 0 24 24">
    <path strokeLinecap="round" strokeLinejoin="round" d="M12 3c1.5 2 1.5 5 0 7-1.5-2-1.5-5 0-7zM12 3c-1.5 2-4.5 2.5-6 1.5.5 2 3 3.5 6 2M12 3c1.5 2 4.5 2.5 6 1.5-.5 2-3 3.5-6 2M12 10v11"/>
  </svg>,
  <svg key="2" className="w-4 h-4 sm:w-5 sm:h-5 text-[#D87C2E]" fill="none" stroke="currentColor" strokeWidth="1.5" viewBox="0 0 24 24">
    <path strokeLinecap="round" strokeLinejoin="round" d="M12 21s-7-4.5-9.5-9C.5 8 2 4.5 5.5 4c2-.3 3.7.7 4.5 2 .8-1.3 2.5-2.3 4.5-2 3.5.5 5 4 3 8-2.5 4.5-9.5 9-9.5 9z"/>
  </svg>,
  <svg key="3" className="w-4 h-4 sm:w-5 sm:h-5 text-[#D87C2E]" fill="none" stroke="currentColor" strokeWidth="1.5" viewBox="0 0 24 24">
    <rect x="3" y="7" width="18" height="13" rx="2"/>
    <path strokeLinecap="round" strokeLinejoin="round" d="M8 7l1.5-2.5h5L16 7"/>
    <circle cx="12" cy="13.5" r="3.2"/>
  </svg>,
  <svg key="4" className="w-4 h-4 sm:w-5 sm:h-5 text-[#D87C2E]" fill="none" stroke="currentColor" strokeWidth="1.5" viewBox="0 0 24 24">
    <path strokeLinecap="round" strokeLinejoin="round" d="M3 11l9-7 9 7"/>
    <path strokeLinecap="round" strokeLinejoin="round" d="M5 10v9a1 1 0 001 1h4v-6h4v6h4a1 1 0 001-1v-9"/>
  </svg>,
]

const BASE_DEFAULTS = [
  { image: '/images/projects/bia_institute.png', alt: 'Kathmandu Base' },
  { image: '/images/philosophy-practice.png', alt: 'Zurich Base' },
  { image: '/images/meditation-practice-2.png', alt: 'Kalimpong Base' },
]

export default function Contact() {
  const { data, loading, error } = useApi('/pages/contact')

  useHead({
    title: 'Contact & Global Bases - Chogyal Rinpoche',
    description: 'Get in touch with the team and discover our global bases in Kathmandu, Zurich, and Kalimpong. Send a message to our support hubs.',
  })

  if (error && error.status === 404) return <NotFound />
  if (loading || !data) return <div className="page-loading">…</div>

  const s = data.settings

  return (
    <div>
      <div className="bg-[#FAF8F5] min-h-screen text-[#2C2520] font-['Inter',sans-serif] pb-0">

        {/* ─── HERO SECTION ─── */}
        <section className="relative bg-[#FAF8F5] overflow-hidden">

          <div className="max-w-[1280px] mx-auto grid lg:grid-cols-2 items-stretch">
            {/* Left: Text */}
            <div className="relative z-10 px-4 sm:px-6 lg:pl-16 lg:pr-12 pt-4 pb-8 lg:pt-10 lg:pb-28 flex flex-col justify-center space-y-3 sm:space-y-5">
              <h1 className="font-['Cormorant_Garamond',serif] text-3xl sm:text-6xl font-light text-[#2C2520] leading-[1.05]">
                {s.hero_title} <span className="italic text-[#D87C2E] font-normal">{s.hero_title_italic}</span>.
              </h1>

              <div className="h-[1.5px] w-24 sm:w-32 bg-gradient-to-r from-[#D87C2E] to-transparent"></div>

              <p className="text-xs sm:text-base text-[#5C5248] leading-relaxed max-w-md">
                {nl2br(s.hero_desc)}
              </p>

              <blockquote className="space-y-0.5 pt-1 sm:pt-2">
                <p className="font-['Cormorant_Garamond',serif] italic text-base sm:text-lg text-[#2C2520]">"{s.hero_quote}"</p>
                <p className="text-[11px] sm:text-xs text-[#7E7367] font-semibold">— {s.hero_quote_author}</p>
              </blockquote>
            </div>

            {/* Right: Photo, bleeds off edge and overlaps into next section */}
            <div className="relative h-[240px] sm:h-[360px] lg:h-auto lg:absolute lg:right-0 lg:top-0 lg:bottom-[-96px] lg:w-1/2 z-0">
              <img src={s.contact_hero_image || '/images/chogyal-rinpoche-compassion.png'} alt="Chogyal Rinpoche"
                className="w-full h-full object-cover" />
            </div>
          </div>
        </section>

        {/* ─── MESSAGE + HUBS CARD (overlaps hero) ─── */}
        <section className="relative z-10 px-4 sm:px-6 -mt-4 lg:-mt-12">
          <div className="max-w-[1200px] mx-auto bg-white rounded-2xl shadow-xl border border-[#2C2520]/[0.06] p-4 sm:p-8 lg:p-14">
            <div className="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-16">

              {/* Left: Form */}
              <div className="lg:col-span-7 space-y-4 sm:space-y-6">
                <div className="space-y-1 sm:space-y-2 mb-1 sm:mb-2">
                  <span className="text-[9px] sm:text-[10px] font-bold text-[#D87C2E] tracking-widest uppercase">{s.form_badge}</span>
                  <h2 className="font-['Cormorant_Garamond',serif] text-2xl sm:text-3xl font-bold text-[#2C2520]">{s.form_heading}</h2>
                  <p className="text-xs sm:text-sm text-[#7E7367]">{s.form_desc}</p>
                </div>
                <ContactForm />
              </div>

              {/* Right: Contact Hubs */}
              <div className="lg:col-span-5 space-y-3 sm:space-y-4">
                <h3 className="text-xs font-bold text-[#2C2520] tracking-wider uppercase mb-2 sm:mb-4">{s.hubs_title}</h3>

                <div className="space-y-2.5 sm:space-y-4">
                  {data.hubs.map((hub, i) => (
                    /* Hub {i + 1} */
                    <div key={i} className="flex items-start gap-3 sm:gap-4 bg-[#FDFBF7] p-3.5 sm:p-5 rounded-xl border border-[#2C2520]/[0.06]">
                      <div className="w-9 h-9 sm:w-11 sm:h-11 shrink-0 rounded-full bg-[#D87C2E]/10 flex items-center justify-center mt-0.5">
                        {HUB_ICONS[i]}
                      </div>
                      <div className="flex-1">
                        <h4 className="text-xs sm:text-sm font-bold text-[#2C2520]">{hub.title}</h4>
                        <p className="text-[11px] sm:text-xs text-[#7E7367] leading-relaxed mt-0.5 sm:mt-1">{nl2br(hub.desc)}</p>
                        <a href={'mailto:' + hub.email} className="text-[11px] sm:text-xs text-[#D87C2E] hover:underline mt-0.5 sm:mt-1 block">{hub.email}</a>
                      </div>
                    </div>
                  ))}
                </div>
              </div>
            </div>
          </div>
        </section>

        {/* ─── MINDFUL NOTE ─── */}
        <section className="px-4 sm:px-6 mt-4 sm:mt-8">
          <div className="max-w-[1200px] mx-auto relative bg-[#FAF3E7] rounded-xl border border-[#D87C2E]/[0.15] py-3 px-3.5 sm:py-5 sm:px-6 flex items-center justify-between gap-4 sm:gap-6 overflow-hidden">
            <div className="flex items-start gap-3 sm:gap-4 relative z-10 w-full">
              <div className="w-8 h-8 sm:w-10 sm:h-10 shrink-0 rounded-full bg-[#D87C2E]/10 flex items-center justify-center mt-0.5">
                <svg className="w-4 h-4 sm:w-5 sm:h-5 text-[#D87C2E]" fill="none" stroke="currentColor" strokeWidth="1.5" viewBox="0 0 24 24">
                  <path strokeLinecap="round" strokeLinejoin="round" d="M18 8a6 6 0 10-12 0c0 7-3 9-3 9h18s-3-2-3-9"/>
                  <path strokeLinecap="round" strokeLinejoin="round" d="M13.73 21a2 2 0 01-3.46 0"/>
                </svg>
              </div>
              <div className="flex-1">
                <span className="text-[10px] sm:text-xs font-bold text-[#D87C2E] tracking-wider uppercase block mb-0.5 sm:mb-1">{s.note_badge}</span>
                <p className="text-[11px] sm:text-xs text-[#5C5248] leading-relaxed w-full">
                  {s.note_text}
                </p>
              </div>
            </div>
          </div>
        </section>

        {/* ─── OUR GLOBAL BASES ─── */}
        <section className="py-8 sm:py-20 mt-4 sm:mt-8 bg-white border-t border-[#2C2520]/[0.08] px-4 sm:px-6">
          <div className="max-w-[1200px] mx-auto space-y-6 sm:space-y-12">
            <div className="text-center space-y-2 sm:space-y-3">
              <span className="text-[10px] sm:text-xs font-semibold tracking-[0.25em] text-[#D87C2E] uppercase">{s.bases_badge}</span>
              <h2 className="font-['Cormorant_Garamond',serif] text-2xl sm:text-5xl font-light text-[#2C2520]">{s.bases_title}</h2>
              <div className="h-[1.5px] w-24 sm:w-32 bg-gradient-to-r from-[#D87C2E] to-transparent mx-auto"></div>
            </div>

            <div className="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-8">
              {data.bases.map((base, i) => (
                /* Base {i + 1} */
                <div key={i} className="bg-white border border-[#2C2520]/[0.08] rounded-xl overflow-hidden shadow-sm hover:shadow-md transition group">
                  <div className="h-36 sm:h-48 overflow-hidden bg-[#2C2520]/[0.08] relative">
                    <img src={base.image || BASE_DEFAULTS[i].image} alt={BASE_DEFAULTS[i].alt} className="w-full h-full object-cover group-hover:scale-105 transition duration-500" />
                  </div>
                  <div className="p-3.5 sm:p-6 space-y-1">
                    <p className="font-['Cormorant_Garamond',serif] italic text-xl sm:text-2xl text-[#2C2520]">{base.country}</p>
                    <h3 className="text-sm sm:text-base font-bold text-[#2C2520]">{base.city}</h3>
                    <p className="text-[11px] sm:text-xs text-[#5C5248] leading-relaxed pt-0.5 sm:pt-1" dangerouslySetInnerHTML={{ __html: base.address ?? '' }} />
                  </div>
                </div>
              ))}
            </div>
          </div>
        </section>

      </div>
    </div>
  )
}
