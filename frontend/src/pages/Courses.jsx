import { useEffect, useState } from 'react'
import { Link } from 'react-router-dom'
import { useT } from '../lib/i18n'
import { useApi } from '../lib/useApi'
import { useHead } from '../lib/useHead'
import { useAuth } from '../lib/auth'
import { takeFlash } from '../lib/flash'
import Notice from '../components/student/Notice'
import CardAction from '../components/courses/CardAction'
import { nl2br } from '../lib/text'

// livewire/courses.blade.php + app/Livewire/Courses.php (GET /api/v1/courses)
export default function Courses() {
  const t = useT()
  const { student, ready } = useAuth()
  const [flash] = useState(() => takeFlash())
  useHead({ title: 'Courses - Chogyal Rinpoche', description: t('site.courses_page.hero_desc') })

  const [activeCategory, setCategory] = useState('all')
  const [search, setSearch] = useState('')
  // wire:model.live.debounce.300ms="search"
  const [debounced, setDebounced] = useState('')
  useEffect(() => {
    const id = setTimeout(() => setDebounced(search), 300)
    return () => clearTimeout(id)
  }, [search])

  // Card states ("owned") depend on the signed-in user: wait for the token check, reload when it changes
  const { data } = useApi(ready ? '/courses' : null, { category: activeCategory, search: debounced, u: student?.id })

  if (!data) return <div className="page-loading">…</div>

  const { courses, categories } = data
  const pill = (active) => 'px-3.5 sm:px-5 py-1.5 sm:py-2.5 rounded-full text-[11px] sm:text-xs font-semibold uppercase tracking-wider transition-all duration-300 cursor-pointer ' + (active ? 'bg-[#D87C2E] text-white shadow-sm' : 'bg-[#FAF8F5] border border-[rgba(44,37,32,0.08)] text-[#5B524A] hover:border-[#D87C2E] hover:text-[#D87C2E]')
  const chip = 'px-2.5 py-1 rounded-full bg-[#FAF8F5] border border-[rgba(44,37,32,0.06)]'

  return (
    <div className="bg-[#FDFBF7] text-[#2C2520] font-['Inter'] min-h-screen py-4 md:py-20">
      <div className="max-w-[1200px] mx-auto px-4 sm:px-6">
        <Notice flash={flash} />

        {/* Header & Search */}
        <div className="flex flex-col md:flex-row md:items-end justify-between gap-3 md:gap-8 pb-4 md:pb-12 border-b border-[rgba(44,37,32,0.08)]">
          <div>
            <span className="block text-[10px] sm:text-[11px] font-bold tracking-[0.25em] text-[#D87C2E] uppercase mb-1.5 md:mb-3">{t('site.courses_page.hero_label')}</span>
            <h1 className="font-['Cormorant_Garamond'] text-3xl md:text-6xl leading-[1.05] text-[#2C2520] font-medium">
              {t('site.courses_page.hero_title')} <span className="italic">{t('site.courses_page.hero_title_italic')}</span>
            </h1>
            <p className="text-xs sm:text-sm text-[#6B5F56] mt-2 md:mt-4 max-w-lg leading-relaxed">
              {t('site.courses_page.hero_desc')}
            </p>
          </div>

          <div className="w-full md:w-80 relative">
            <input
              type="text"
              value={search}
              onChange={(e) => setSearch(e.target.value)}
              placeholder={t('site.courses_page.search_placeholder')}
              className="w-full px-4 py-2 sm:py-3 pl-10 sm:pl-12 rounded-xl bg-white border border-[rgba(44,37,32,0.12)] text-xs sm:text-sm text-[#2C2520] placeholder-[#8A7860] focus:outline-none focus:border-[#D87C2E] focus:ring-1 focus:ring-[#D87C2E] transition-all"
            />
            <span className="absolute left-3.5 sm:left-4 top-1/2 -translate-y-1/2 text-[#8A7860]">
              <svg className="w-4 h-4" fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">
                <path strokeLinecap="round" strokeLinejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
              </svg>
            </span>
          </div>
        </div>

        {/* Categories */}
        <div className="flex flex-wrap gap-1.5 sm:gap-3 py-3 md:py-8 overflow-x-auto scrollbar-none">
          <button
            onClick={() => setCategory('all')}
            className={pill(activeCategory === 'all')}
          >
            {t('site.courses_page.all_courses')}
          </button>
          {categories.map((cat) => (
            <button
              key={cat.category}
              onClick={() => setCategory(cat.category)}
              className={pill(activeCategory === cat.category)}
            >
              {cat.category} <span className="text-[10px] opacity-70 ml-1">({cat.count})</span>
            </button>
          ))}
        </div>

        {/* Course Cards */}
        {courses.length > 0 ? (
          <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-8">
            {courses.map((course) => (
              <article key={`course-${course.id}`} className="group bg-white rounded-2xl border border-[rgba(44,37,32,0.08)] overflow-hidden flex flex-col hover:shadow-lg hover:-translate-y-0.5 transition-all duration-300">
                {/* Image */}
                <Link to={`/courses/${course.slug}`} className="relative block overflow-hidden aspect-[16/10] bg-[#2C2520]">
                  {course.image_url && (
                    <img src={course.image_url} alt={course.title} loading="lazy" className="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 opacity-90" />
                  )}
                  <span className="absolute top-3 left-3 px-2.5 py-1 rounded-full bg-white/90 text-[10px] font-bold tracking-wider uppercase text-[#C36720]">{course.category}</span>
                  {!course.released ? (
                    <span className="absolute top-3 right-3 px-2.5 py-1 rounded-full bg-[#2C2520]/85 text-[10px] font-bold tracking-wider uppercase text-white">{t('site.courses_page.opens_on', { date: course.release_label })}</span>
                  ) : course.state === 'owned' ? (
                    <span className="absolute top-3 right-3 px-2.5 py-1 rounded-full bg-[#2E7D32] text-[10px] font-bold tracking-wider uppercase text-white">{t('site.courses_page.enrolled_badge')}</span>
                  ) : null}
                </Link>

                {/* Details */}
                <div className="p-4 md:p-6 flex-1 flex flex-col">
                  <h3 className="font-['Cormorant_Garamond'] text-xl sm:text-2xl leading-snug text-[#2C2520] group-hover:text-[#D87C2E] transition-colors mb-2">
                    <Link to={`/courses/${course.slug}`}>{course.title}</Link>
                  </h3>
                  <p className="text-xs sm:text-[13px] text-[#6B5F56] leading-relaxed line-clamp-3 mb-4">{nl2br(course.excerpt)}</p>

                  <ul className="flex flex-wrap gap-1.5 mb-4 mt-auto text-[11px] text-[#5B524A]">
                    {course.lessons_label && (
                      <li className={chip}>{course.lessons_label}</li>
                    )}
                    {course.duration && (
                      <li className={chip}>{course.duration}</li>
                    )}
                    {course.level_label && (
                      <li className={chip}>{course.level_label}</li>
                    )}
                    {course.language_label && (
                      <li className={chip}>{course.language_label}</li>
                    )}
                    <li className={chip}>{course.access_label}</li>
                    {course.workbook_label && (
                      <li className="px-2.5 py-1 rounded-full bg-[rgba(216,124,46,0.08)] border border-[rgba(216,124,46,0.2)] text-[#C36720]">+ {course.workbook_label}</li>
                    )}
                  </ul>
                </div>

                {/* Price + button */}
                <div className="px-4 pb-4 pt-3 md:px-6 md:pb-6 md:pt-4 border-t border-[rgba(44,37,32,0.06)] flex items-center justify-between" style={{ gap: '12px' }}>
                  <span className="font-['Cormorant_Garamond'] text-2xl md:text-3xl font-medium text-[#2C2520]">{course.price_label}</span>
                  <CardAction course={course} state={course.state} />
                </div>
              </article>
            ))}
          </div>
        ) : (
          <div className="text-center py-12 sm:py-20 bg-[#FAF8F5] rounded-2xl border border-dashed border-[rgba(44,37,32,0.12)]">
            <h3 className="font-['Cormorant_Garamond'] text-2xl text-[#2C2520] mb-2">{t('site.courses_page.empty_title')}</h3>
            <p className="text-sm text-[#6B5F56]">{t('site.courses_page.empty_desc')}</p>
          </div>
        )}

      </div>
    </div>
  )
}
