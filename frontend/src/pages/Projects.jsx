import { Link } from 'react-router-dom'
import { useApi } from '../lib/useApi'
import { useT } from '../lib/i18n'
import { useHead } from '../lib/useHead'
import NotFound from './NotFound'
import { nl2br } from '../lib/text'

// resources/views/livewire/project.blade.php + app/Livewire/Project.php (GET /api/v1/pages/projects)

function StatIcon({ icon }) {
  switch (icon) {
    case 'cap':
      return <svg viewBox="0 0 24 24" className="w-4 h-4" fill="none" stroke="currentColor" strokeWidth="2"><path d="M22 10L12 5 2 10l10 5 10-5z" /><path d="M6 12v5c0 1.5 3 3 6 3s6-1.5 6-3v-5" /></svg>
    case 'people':
      return <svg viewBox="0 0 24 24" className="w-4 h-4" fill="none" stroke="currentColor" strokeWidth="2"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2" /><circle cx="9" cy="7" r="4" /><path d="M23 21v-2a4 4 0 00-3-3.87" /><path d="M16 3.13a4 4 0 010 7.75" /></svg>
    case 'clinic':
      return <svg viewBox="0 0 24 24" className="w-4 h-4" fill="none" stroke="currentColor" strokeWidth="2"><path d="M12 2v6m0 8v6M5 12H2m20 0h-3M7 7l-2-2m14 14l-2-2M17 7l2-2M5 19l2-2" /><circle cx="12" cy="12" r="4" /></svg>
    case 'lotus':
      return <svg viewBox="0 0 24 24" className="w-4 h-4" fill="currentColor"><path d="M12 2c1.2 2 3 3.2 3 5.5A3 3 0 0112 11a3 3 0 01-3-3.5C9 5.2 10.8 4 12 2zM4 13c1.6-1 3.4-1 5 0-1 1.6-1 3.4 0 5-1.6 1-3.4 1-5 0-1-1.6-1-3.4 0-5zm16 0c1 1.6 1 3.4 0 5-1.6 1-3.4 1-5 0-1-1.6-1-3.4 0-5 1.6-1 3.4-1 5 0zM12 13a4 4 0 014 4 4 4 0 01-8 0 4 4 0 014-4z" /></svg>
    default:
      return null
  }
}

function CtaIcon({ icon }) {
  switch (icon) {
    case 'heart':
      return <svg viewBox="0 0 24 24" className="w-4 h-4" fill="none" stroke="currentColor" strokeWidth="2"><path d="M20.8 4.6a5.5 5.5 0 00-7.8 0L12 5.6l-1-1a5.5 5.5 0 00-7.8 7.8l1 1L12 21l7.8-7.8 1-1a5.5 5.5 0 000-7.8z" /></svg>
    case 'handshake':
      return <svg viewBox="0 0 24 24" className="w-4 h-4" fill="none" stroke="currentColor" strokeWidth="2"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2" /><circle cx="9" cy="7" r="4" /><path d="M23 21v-2a4 4 0 00-3-3.87" /><path d="M16 3.13a4 4 0 010 7.75" /></svg>
    case 'pen':
      return <svg viewBox="0 0 24 24" className="w-4 h-4" fill="none" stroke="currentColor" strokeWidth="2"><path d="M17 3a2.85 2.85 0 114 4L7.5 20.5 2 22l1.5-5.5z" /></svg>
    default:
      return null
  }
}

export default function Projects() {
  const t = useT()
  const { data, loading, error } = useApi('/pages/projects')
  useHead({
    title: data?.title || 'BIA Projects & Initiatives - Chogyal Rinpoche',
    description: data?.description || 'Discover BIA Foundation’s initiatives including the BIA Institute, Sertshang Home, Bodhisattva School, and Rural Education Support program.',
  })

  if (error?.status === 404) return <NotFound />
  if (loading || !data) return <div className="page-loading">…</div>

  const s = data.texts
  const projects = data.projects || []

  return (
    <div className="bg-[#FDFBF7] min-h-screen text-[#2C2520] font-['Inter']">

      {/* ─── HERO ─── */}
      <section className="relative overflow-hidden bg-[#FDFBF7]">
        {/* Hero Background Image with Soft Left Blur/Fade (Hidden on Mobile) */}
        <div className="hidden lg:block absolute inset-0 lg:left-auto lg:right-0 w-full lg:w-[56%]">
          <img src={s.projects_hero_image ?? '/images/project-banner.jpg'} alt="Artisan at work" className="w-full h-full object-cover" loading="eager" fetchPriority="high" decoding="async" />
          {/* Soft left-side gradient fade blending seamlessly into #FDFBF7 background */}
          <div className="absolute inset-0 pointer-events-none" style={{ background: 'linear-gradient(to right, #FDFBF7 0%, rgba(253,251,247,0.88) 18%, rgba(253,251,247,0.45) 42%, transparent 70%)' }}></div>
        </div>

        <div className="relative z-10 max-w-[1200px] mx-auto px-4 sm:px-6 pt-3 sm:pt-12 pb-2 sm:pb-8">
          <div className="max-w-xl space-y-2 sm:space-y-4">
            <span className="block text-[10px] sm:text-[11px] font-bold tracking-[0.25em] text-[#D87C2E] uppercase">{s.hero_label}</span>
            <h1 className="font-['Cormorant_Garamond'] text-2xl sm:text-5xl font-light leading-[1.1] text-[#2C2520]">
              {s.hero_title_line1}<br />
              {s.hero_title_line2} <span className="italic text-[#D87C2E] font-normal">{s.hero_title_italic}</span>.
            </h1>
            <p className="text-xs sm:text-[15px] text-[#5C5248] leading-relaxed max-w-md">
              {nl2br(s.hero_desc)}
            </p>
          </div>
        </div>
      </section>

      {/* ─── PROJECTS GRID ─── */}
      {projects.length > 0 && (
        <section className="py-2 sm:py-8 px-4 sm:px-6 max-w-[1200px] mx-auto">
          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-8">
            {projects.map((project) => (
              <div key={project.slug} className="relative rounded-2xl border border-[rgba(44,37,32,0.08)] bg-[#FDFBF7] overflow-hidden flex flex-col h-full hover:shadow-lg transition-all duration-300 group">
                <div className="relative w-full h-36 sm:h-56 overflow-hidden shrink-0">
                  <img src={project.image_url} alt={project.title} className="w-full h-full object-cover group-hover:scale-105 transition duration-500" />
                </div>
                <div className="p-3.5 sm:p-6 flex flex-col justify-between flex-grow gap-2 sm:gap-3">
                  <div className="space-y-1.5 sm:space-y-2">
                    <h3 className="font-['Cormorant_Garamond'] italic text-xl sm:text-2xl font-semibold leading-snug text-[#2C2520] group-hover:text-[#D87C2E] transition-colors flex items-center">{project.title}</h3>
                    <p className="text-xs sm:text-[13px] text-[#5C5248] leading-relaxed line-clamp-3">{nl2br(project.description)}</p>
                  </div>
                  <div className="pt-1 sm:pt-2">
                    <Link to={`/project/${project.slug}`} className="inline-flex items-center gap-1.5 text-xs sm:text-[13px] font-semibold text-[#D87C2E] hover:text-[#C36720] transition mt-1">
                      {t('site.projects_page.learn_more')}
                      <svg viewBox="0 0 24 24" className="w-4 h-4" fill="none" stroke="currentColor" strokeWidth="2.5"><line x1="5" y1="12" x2="19" y2="12" /><polyline points="12 5 19 12 12 19" /></svg>
                    </Link>
                  </div>
                </div>
              </div>
            ))}
          </div>
        </section>
      )}


      {/* ─── MEASURABLE IMPACT (STATS) ─── */}
      <section className="relative py-6 sm:py-12 px-4 sm:px-6 overflow-hidden">
        <img src={s.projects_stats_banner ?? '/images/banner.png'} alt="" className="absolute inset-0 w-full h-full object-cover" />
        <div className="absolute inset-0 bg-black/55"></div>

        <div className="relative z-10 max-w-[1200px] mx-auto space-y-6 sm:space-y-12">
          <div className="text-center space-y-2 sm:space-y-3">
            <span className="block text-[10px] sm:text-[11px] font-bold tracking-[0.25em] text-[#D87C2E] uppercase">{s.stats_badge}</span>
            <h2 className="font-['Cormorant_Garamond'] text-2xl sm:text-5xl font-light text-white">
              {s.stats_title_main} <span className="italic text-[#D87C2E]">{s.stats_title_italic}</span>.
            </h2>
            <p className="text-xs sm:text-sm text-white/80">{s.stats_desc}</p>
          </div>

          <div className="grid grid-cols-2 lg:grid-cols-4 divide-y divide-white/15 lg:divide-y-0 lg:divide-x">
            {data.stats.map((stat, index) => (
              <div key={index} className="text-center space-y-1.5 sm:space-y-2 px-2 sm:px-4 py-4 lg:py-0">
                <div className="w-8 h-8 sm:w-10 sm:h-10 mx-auto rounded-full border border-white/25 flex items-center justify-center text-[#D87C2E]">
                  <StatIcon icon={stat.icon} />
                </div>
                <span className="font-['Cormorant_Garamond'] text-3xl sm:text-5xl font-bold text-[#D87C2E] block">{stat.value}</span>
                <span className="text-[11px] sm:text-xs font-semibold text-white tracking-wide block">{stat.label}</span>
                {stat.sub && (
                  <p className="text-[10px] sm:text-[11px] text-white/70">{stat.sub}</p>
                )}
              </div>
            ))}
          </div>

          <p className="text-center text-[10px] sm:text-xs italic text-white/60">{s.stats_disclaimer}</p>
        </div>
      </section>

      {/* ─── WALK THE PATH WITH US ─── */}
      <section className="bg-white">
        <div className="py-8 sm:py-20 px-4 sm:px-6 max-w-[1200px] mx-auto text-center space-y-6 sm:space-y-8">
          <div className="space-y-2 sm:space-y-3">
            <h2 className="font-['Cormorant_Garamond'] text-2xl sm:text-5xl font-light text-[#2C2520]">{s.walk_title}</h2>
            <p className="text-xs sm:text-sm text-[#5C5248]">{s.walk_desc}</p>
          </div>

          <div className="flex flex-col sm:flex-row items-center justify-center gap-3 sm:gap-4">
            {data.ctas.map((option, index) => (
              <Link key={index} to={option.href} className="inline-flex items-center gap-2 px-6 py-2.5 sm:px-7 sm:py-3 rounded-full border border-[rgba(44,37,32,0.15)] bg-white text-xs sm:text-sm font-semibold text-[#2C2520] hover:border-[#D87C2E] hover:text-[#D87C2E] transition shadow-sm w-full sm:w-auto justify-center">
                <span className="text-[#D87C2E]">
                  <CtaIcon icon={option.icon} />
                </span>
                {option.label}
              </Link>
            ))}
          </div>

          <p className="text-xs sm:text-sm italic text-[#7E7367]">{s.walk_note}</p>
        </div>
      </section>

    </div>
  )
}
