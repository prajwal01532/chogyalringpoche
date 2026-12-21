import { Link, useParams } from 'react-router-dom'
import { useApi } from '../lib/useApi'
import { useHead } from '../lib/useHead'
import NotFound from './NotFound'
import { nl2br } from '../lib/text'

// resources/views/project-detail.blade.php + the /project/{slug} route closure (GET /api/v1/projects/{slug})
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
.sidebar-link {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 16px;
    border-radius: 10px;
    font-family: 'Inter', sans-serif;
    font-size: 13px;
    font-weight: 500;
    color: #5B524A;
    text-decoration: none;
    transition: all 0.3s ease;
    border: 1px solid transparent;
}
.sidebar-link:hover, .sidebar-link.active {
    background: #FFFBF7;
    color: #D87C2E;
    border-color: rgba(216,124,46,0.15);
    padding-left: 20px;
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

export default function ProjectDetail() {
  const { slug } = useParams()
  const { data, loading, error } = useApi(`/projects/${encodeURIComponent(slug)}`)
  useHead({ title: data?.title, description: data?.description })

  if (error?.status === 404) return <NotFound />
  if (loading || !data) return <div className="page-loading">…</div>

  const project = data.project

  return (
    <>
      <style>{DETAIL_CSS}</style>

      {/* ─── DETAIL HERO ─── */}
      <section className="detail-hero pt-8 sm:pt-12 pb-4 sm:pb-6 px-4 relative overflow-hidden">
        <div className="absolute inset-0 pointer-events-none"></div>
        <div className="relative z-10 max-w-5xl mx-auto">
          <div className="mb-3">
            <Link to="/project" className="back-btn">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2.5" strokeLinecap="round" strokeLinejoin="round"><line x1="19" y1="12" x2="5" y2="12" /><polyline points="12 19 5 12 12 5" /></svg>
              Back to Projects
            </Link>
          </div>
          <p className="section-label mb-1.5">{project.badge}</p>
          <h1 className="section-heading text-3xl sm:text-4xl lg:text-5xl mb-3">{project.title}</h1>
          <p className="body-text text-base sm:text-lg italic text-[#D87C2E] max-w-3xl">{project.tagline}</p>
        </div>
      </section>

      {/* ─── MAIN CONTENT ─── */}
      <section className="bg-[#FDFBF7] pt-8 sm:pt-10 pb-16 sm:pb-20 px-4 sm:px-6 lg:px-8">
        <div className="max-w-5xl mx-auto">
          <div className="grid grid-cols-1 lg:grid-cols-3 gap-12">

            {/* LEFT COLUMN: CONTENT */}
            <div className="lg:col-span-2 space-y-8">
              {/* Large Image */}
              <div className="rounded-2xl overflow-hidden border border-rgba(216,124,46,0.15) shadow-md" style={{ height: '380px' }}>
                <img src={project.image_url} alt={project.title} className="w-100 h-100 object-cover w-full h-full" />
              </div>

              {/* Description Paragraphs */}
              <div className="space-y-6">
                <h2 className="font-cormorant text-3xl font-bold text-[#2C2520] mb-2">About the Program</h2>
                <div className="orange-divider mb-6"></div>
                {project.description.map((paragraph, i) => (
                  <p key={i} className="body-text text-base">{nl2br(paragraph)}</p>
                ))}
              </div>
            </div>

            {/* RIGHT COLUMN: SIDEBAR */}
            <div className="space-y-8 lg:sticky lg:top-[100px] h-fit">
              {/* Project Details Card */}
              <div className="metadata-card p-6">
                <h3 className="font-cormorant text-2xl font-bold text-[#2C2520] mb-4">Project Overview</h3>
                <hr className="border-[#EDE3D5] mb-4" />
                <dl className="space-y-4">
                  {project.details.map(({ label, value }) => (
                    <div key={label}>
                      <dt className="font-inter text-xs font-semibold text-[#D87C2E] uppercase tracking-wider">{label}</dt>
                      <dd className="font-inter text-sm text-[#5B524A] mt-1 break-words leading-normal">{value}</dd>
                    </div>
                  ))}
                </dl>

                <div className="mt-8">
                  <a href="https://shop.biainstitute.org/donation" target="_blank" style={{ display: 'flex', alignItems: 'center', justifyContent: 'center', padding: '12px', background: '#D87C2E', color: '#fff', borderRadius: '8px', fontFamily: "'Inter',sans-serif", fontSize: '13px', fontWeight: '600', letterSpacing: '0.1em', textTransform: 'uppercase', textDecoration: 'none', transition: 'all 0.3s' }} onMouseOver={(e) => { e.currentTarget.style.background = '#b86c28' }} onMouseOut={(e) => { e.currentTarget.style.background = '#D87C2E' }}>Support Project</a>
                </div>
              </div>

              {/* Navigation Sidebar */}
              <div className="space-y-3">
                <h4 className="font-cormorant text-xl font-bold text-[#2C2520] px-4">Other Institutes</h4>
                <div className="flex flex-col gap-1">
                  {data.all_projects.map((otherProject) => (
                    <Link key={otherProject.slug} to={`/project/${otherProject.slug}`} className={`sidebar-link ${slug === otherProject.slug ? 'active' : ''}`}>
                      <div className={`w-1.5 h-1.5 rounded-full bg-[#D87C2E] opacity-0 transition-opacity duration-300 ${slug === otherProject.slug ? 'opacity-100' : ''}`}></div>
                      {otherProject.title}
                    </Link>
                  ))}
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
          <h2 className="font-['Cormorant_Garamond',serif] text-3xl sm:text-4xl font-bold text-white leading-tight">Help Us Expand Vocational Training</h2>
          <p className="font-['Inter',sans-serif] text-sm text-white/80 leading-relaxed max-w-xl mx-auto">
            Every hand-knotted carpet, painted thangka, or package of incense represents dignity and financial independence.
          </p>
          <div className="flex flex-row items-center justify-center gap-4 pt-2">
            <a href="https://shop.biainstitute.org/donation" target="_blank" className="inline-flex items-center px-6 py-2.5 bg-[#D87C2E] text-white rounded-md font-['Inter',sans-serif] text-xs font-semibold tracking-wider uppercase transition-colors hover:bg-[#b86c28]">Donate Now</a>
            <Link to="/project" className="inline-flex items-center px-6 py-2.5 border border-white/40 text-white rounded-md font-['Inter',sans-serif] text-xs font-semibold tracking-wider uppercase transition-colors hover:border-white">All Projects</Link>
          </div>
        </div>
      </section>
    </>
  )
}
