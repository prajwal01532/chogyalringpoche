import { useEffect, useRef, useState } from 'react'
import { Link, useLocation, useParams } from 'react-router-dom'
import { useT } from '../lib/i18n'
import { useApi } from '../lib/useApi'
import { useHead } from '../lib/useHead'
import { useAuth } from '../lib/auth'
import { api, backendUrl } from '../lib/api'
import { takeFlash } from '../lib/flash'
import BuyForm from '../components/courses/BuyForm'
import NotFound from './NotFound'

// livewire/course-detail.blade.php + app/Livewire/CourseDetail.php (GET /api/v1/courses/{slug}).
// Locked lessons come without a video link; playLesson / toggleComplete are local state + API calls.
export default function CourseDetail() {
  const t = useT()
  const { slug } = useParams()
  const location = useLocation()
  const { student, ready } = useAuth()
  const [flash] = useState(() => takeFlash())
  const { data, error, reload } = useApi(ready ? `/courses/${encodeURIComponent(slug)}` : null, { u: student?.id })
  useHead({ title: data?.meta.title, description: data?.meta.description })

  // The lesson shown in the player (null = intro video / cover) and the clicked locked lesson
  const [activeLessonId, setActiveLessonId] = useState(null)
  const [lockedLessonId, setLockedLessonId] = useState(null)
  const [progressState, setProgressState] = useState(null)
  const [purchaseError, setPurchaseError] = useState(flash.purchase_error || null)
  const mountedFor = useRef(null)

  // CourseDetail::mount — start on the first free lesson when the course has no intro video
  useEffect(() => {
    if (!data || mountedFor.current === data.course.slug) return
    mountedFor.current = data.course.slug
    setActiveLessonId(data.initial_lesson_id)
    setLockedLessonId(null)
    // #lessons links from other pages: scroll once the section exists
    if (location.hash) {
      requestAnimationFrame(() => document.getElementById(location.hash.slice(1))?.scrollIntoView())
    }
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, [data])

  useEffect(() => { setProgressState(null) }, [data])

  if (error?.status === 404) return <NotFound />
  if (!data) return <div className="page-loading">…</div>

  const { course, lessons, owns_course: ownsCourse, can_buy: canBuy, is_released: isReleased } = data
  const progress = progressState || data.progress
  const viewerStudent = data.signed_in ? student || true : null
  const enrolExternal = !!course.enrollment_url

  const lessonUnlocked = (l) => l.unlocked
  let activeLesson = lessons.find((l) => l.id === activeLessonId) || null
  // Only an unlocked lesson ever reaches the player
  if (activeLesson && !lessonUnlocked(activeLesson)) activeLesson = null
  const lockedLesson = lessons.find((l) => l.id === lockedLessonId) || null

  const playLesson = (lessonId) => {
    const lesson = lessons.find((l) => l.id === lessonId)
    if (!lesson) return
    if (lessonUnlocked(lesson)) {
      setActiveLessonId(lesson.id)
      setLockedLessonId(null)
    } else {
      setLockedLessonId(lesson.id)
    }
  }

  const toggleComplete = async (lessonId) => {
    try {
      const res = await api.post(`/courses/${course.slug}/lessons/${lessonId}/complete`)
      setProgressState(res.progress)
      if (res.completed && res.next_lesson_id) {
        setActiveLessonId(res.next_lesson_id)
        setLockedLessonId(null)
      }
    } catch { /* not a buyer: nothing happens, like the Livewire action */ }
  }

  const downloadWorkbook = async (e) => {
    e.preventDefault()
    try {
      const { url } = await api.get(`/courses/${course.slug}/workbook-link`)
      window.location.href = url
    } catch { /* refused: the button stays */ }
  }

  const enrolLink = (style, children) => enrolExternal
    ? <a href={course.enrollment_url} target="_blank" rel="noopener" style={style}>{children}</a>
    : <Link to="/contact" style={style}>{children}</Link>

  const completedIds = progress ? progress.completed_ids : []

  return (
    <div className="bg-[#FDFBF7] text-[#2C2520] font-['Inter'] min-h-screen py-12 md:py-20">
      <div className="max-w-[1200px] mx-auto px-6">

        {/* Back Link */}
        <div className="mb-8">
          <Link to="/courses" className="inline-flex items-center gap-2 text-xs font-semibold text-[#D87C2E] uppercase tracking-wider hover:text-[#C36720] transition-colors">
            <svg viewBox="0 0 24 24" className="w-4 h-4" fill="none" stroke="currentColor" strokeWidth="2.5"><line x1="19" y1="12" x2="5" y2="12" /><polyline points="12 19 5 12 12 5" /></svg>
            {t('site.courses_page.back_to_all')}
          </Link>
        </div>

        {/* Title */}
        <header className="mb-12 max-w-4xl">
          <div className="flex items-center gap-3 text-xs font-semibold tracking-wider text-[#D87C2E] uppercase mb-4">
            <span>{course.category}</span>
            <span className="w-1.5 h-1.5 rounded-full bg-[rgba(216,124,46,0.3)]"></span>
            <span className="text-[#8A7860]">{course.format_label}</span>
            <span className="w-1.5 h-1.5 rounded-full bg-[rgba(216,124,46,0.3)]"></span>
            <span className="text-[#8A7860]">{course.level_label}</span>
          </div>
          <h1 className="font-['Cormorant_Garamond'] text-4xl sm:text-5xl md:text-6xl font-medium leading-[1.1] text-[#2C2520] mb-6">
            {course.title}
          </h1>
          <p className="text-lg text-[#6B5F56] leading-relaxed font-light italic">
            {course.excerpt}
          </p>
        </header>

        {/* Player: the selected lesson, else the intro video, else the cover image */}
        {activeLesson && activeLesson.embed_url ? (
          <>
            <div className="mb-4 rounded-2xl overflow-hidden aspect-video bg-[#2C2520] shadow-sm" key={`player-${activeLesson.id}`}>
              <iframe
                src={activeLesson.embed_url}
                title={activeLesson.title}
                className="w-full h-full"
                style={{ border: 0 }}
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; fullscreen"
                allowFullScreen
              ></iframe>
            </div>
            <div className="mb-12">
              <p className="text-[11px] font-bold tracking-[0.15em] text-[#D87C2E] uppercase mb-1">
                {t('site.courses_page.now_playing')} · {t('site.courses_page.lesson_n', { n: lessons.findIndex((l) => l.id === activeLesson.id) + 1 })}
              </p>
              <h2 className="font-['Cormorant_Garamond'] text-2xl md:text-3xl text-[#2C2520]">{activeLesson.title}</h2>
              {activeLesson.description && (
                <p className="mt-2 text-[#6B5F56] leading-relaxed">{activeLesson.description}</p>
              )}
              {progress && (() => {
                const isDone = completedIds.includes(activeLesson.id)
                return (
                  <button type="button" onClick={() => toggleComplete(activeLesson.id)}
                          style={{ marginTop: '16px', display: 'inline-flex', alignItems: 'center', gap: '8px', fontSize: '11px', fontWeight: 700, letterSpacing: '0.12em', textTransform: 'uppercase', padding: '10px 18px', borderRadius: '10px', cursor: 'pointer', ...(isDone ? { background: '#EAF5EC', color: '#2E7D32', border: '1px solid #A5D6A7' } : { background: '#D87C2E', color: '#fff', border: 0 }) }}>
                    <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" strokeWidth="3"><polyline points="20 6 9 17 4 12" /></svg>
                    {isDone ? t('site.account.completed') : t('site.account.mark_complete')}
                  </button>
                )
              })()}
            </div>
          </>
        ) : course.youtube_id ? (
          <div className="mb-12 rounded-2xl overflow-hidden aspect-[16/10] bg-[#2C2520] shadow-sm">
            <iframe
              src={`https://www.youtube-nocookie.com/embed/${course.youtube_id}`}
              title={course.title}
              className="w-full h-full"
              style={{ border: 0 }}
              allow="accelerometer; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
              allowFullScreen
              loading="lazy"
            ></iframe>
          </div>
        ) : course.has_image ? (
          <div className="mb-12 rounded-2xl overflow-hidden aspect-[21/9] bg-[#2C2520] shadow-sm">
            <img src={course.image_url} alt={course.title} className="w-full h-full object-cover opacity-90" />
          </div>
        ) : null}

        <div className="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16">

          {/* Description */}
          <article className="lg:col-span-8">
            {lessons.length > 0 && (
              <section id="lessons" className="mb-12">
                <div className="flex items-baseline justify-between mb-4" style={{ gap: '16px' }}>
                  <h3 className="font-['Cormorant_Garamond'] text-3xl text-[#2C2520]">{t('site.courses_page.lessons_heading')}</h3>
                  <span className="text-xs text-[#8A7860]">
                    {progress
                      ? <>{t('site.account.lessons_done', { done: progress.done, total: progress.total })}{progress.time_left ? <> · {t('site.account.time_left', { time: progress.time_left })}</> : null}</>
                      : data.lessons_summary}
                  </span>
                </div>

                <ol className="border border-[rgba(44,37,32,0.08)] rounded-2xl overflow-hidden bg-white">
                  {lessons.map((lesson, i) => {
                    const unlocked = lessonUnlocked(lesson)
                    const isActive = activeLesson && activeLesson.id === lesson.id
                    const lessonDone = progress && completedIds.includes(lesson.id)
                    const isLocked = lockedLesson && lockedLesson.id === lesson.id
                    return (
                      <li key={`lesson-${lesson.id}`} className={i < lessons.length - 1 ? 'border-b border-[rgba(44,37,32,0.06)]' : ''}>
                        <button type="button" onClick={() => playLesson(lesson.id)}
                          className={'w-full flex items-center text-left px-5 py-4 transition-colors ' + (isActive ? 'bg-[#FAF3EA]' : 'hover:bg-[#FAF8F5]')}
                          style={{ gap: '16px' }}>
                          <span className={'flex-none w-9 h-9 rounded-full flex items-center justify-center text-xs font-bold ' + (unlocked ? 'bg-[#D87C2E] text-white' : 'bg-[#EFEAE3] text-[#8A7860]')} style={lessonDone ? { background: '#2E7D32' } : undefined}>
                            {lessonDone ? (
                              <svg viewBox="0 0 24 24" className="w-4 h-4" fill="none" stroke="currentColor" strokeWidth="3"><polyline points="20 6 9 17 4 12" /></svg>
                            ) : unlocked ? (
                              <svg viewBox="0 0 24 24" className="w-4 h-4" fill="currentColor"><polygon points="7 4 20 12 7 20 7 4" /></svg>
                            ) : (
                              <svg viewBox="0 0 24 24" className="w-4 h-4" fill="none" stroke="currentColor" strokeWidth="2.2"><rect x="5" y="11" width="14" height="10" rx="2" /><path d="M8 11V7a4 4 0 0 1 8 0v4" /></svg>
                            )}
                          </span>
                          <span className="flex-1 min-w-0">
                            <span className="block text-[10px] font-semibold tracking-wider uppercase text-[#8A7860]">{t('site.courses_page.lesson_n', { n: i + 1 })}</span>
                            <span className="block text-[15px] font-medium text-[#2C2520] truncate">{lesson.title}</span>
                          </span>
                          {lesson.duration && (
                            <span className="flex-none text-xs text-[#8A7860]">{lesson.duration}</span>
                          )}
                          <span className={'flex-none text-[10px] font-bold tracking-wider uppercase px-2.5 py-1 rounded-full ' + (lesson.is_free ? 'bg-[rgba(216,124,46,0.12)] text-[#C36720]' : 'bg-[#EFEAE3] text-[#8A7860]')}>
                            {lesson.is_free ? t('site.courses_page.free_preview') : t('site.courses_page.subscribers')}
                          </span>
                        </button>

                        {isLocked && canBuy ? (
                          <div className="mx-5 mb-4 p-4 rounded-xl bg-[#FAF8F5] border border-[rgba(216,124,46,0.25)]">
                            <p className="text-sm text-[#4A4038] mb-3">{t('site.courses_page.locked_message')}</p>
                            <div style={{ maxWidth: '360px' }}>
                              <BuyForm course={course} student={viewerStudent} onOwned={reload} onError={setPurchaseError} />
                            </div>
                          </div>
                        ) : isLocked ? (
                          <div className="mx-5 mb-4 p-4 rounded-xl bg-[#FAF8F5] border border-[rgba(216,124,46,0.25)] flex flex-col sm:flex-row sm:items-center sm:justify-between" style={{ gap: '12px' }}>
                            <p className="text-sm text-[#4A4038]">{t('site.courses_page.locked_message')}</p>
                            {enrolLink({ flex: 'none', textAlign: 'center', background: '#D87C2E', color: '#fff', fontSize: '11px', fontWeight: 600, letterSpacing: '0.12em', textTransform: 'uppercase', textDecoration: 'none', padding: '10px 18px', borderRadius: '10px' },
                              t('site.courses_page.subscribe_unlock'))}
                          </div>
                        ) : null}
                      </li>
                    )
                  })}
                </ol>
              </section>
            )}

            <div className="prose prose-stone max-w-none text-[#4A4038] text-base sm:text-lg leading-relaxed space-y-6" dangerouslySetInnerHTML={{ __html: course.content || '' }} />
          </article>

          {/* Sidebar */}
          <aside className="lg:col-span-4 space-y-10">

            {/* Enrol Card */}
            <div className="bg-[#FAF8F5] border border-[rgba(44,37,32,0.06)] rounded-2xl p-6">
              <h4 className="text-xs font-bold tracking-[0.15em] text-[#D87C2E] uppercase mb-4">{t('site.courses_page.price_label')}</h4>
              <p className="font-['Cormorant_Garamond'] text-4xl font-medium text-[#2C2520] mb-6">{course.price_label}</p>
              {data.ended_notice && (
                <p className="text-sm mb-4 p-3 rounded-xl" style={{ background: '#FDECEA', color: '#8C1D18' }}>
                  {data.ended_notice}
                </p>
              )}
              {purchaseError && (
                <p className="text-sm mb-4" style={{ color: '#B42318' }}>{purchaseError}</p>
              )}
              {ownsCourse ? (
                <>
                  <p className="text-sm text-[#4A4038] mb-4">{flash.purchase_success ? t('site.courses_page.purchase_thanks') : t('site.courses_page.you_own_course')}</p>
                  {progress && (
                    <>
                      <div className="h-2 rounded-full bg-[#EFEAE3] overflow-hidden mb-2"><div className="h-full rounded-full bg-[#D87C2E]" style={{ width: `${progress.percent}%` }}></div></div>
                      <p className="text-xs text-[#8A7860] mb-4">{progress.percent}% · {t('site.account.lessons_done', { done: progress.done, total: progress.total })}</p>
                    </>
                  )}
                  <a href="#lessons"
                     style={{ display: 'block', textAlign: 'center', background: '#D87C2E', color: '#fff', fontSize: '12px', fontWeight: 600, letterSpacing: '0.12em', textTransform: 'uppercase', textDecoration: 'none', padding: '14px 24px', borderRadius: '12px' }}>
                    {t('site.courses_page.start_watching')}
                  </a>
                  <Link to="/my-courses" className="block text-center text-xs mt-3" style={{ color: '#C36720', textDecoration: 'underline' }}>{t('site.courses_page.my_courses')}</Link>
                </>
              ) : !isReleased ? (
                <>
                  <div style={{ textAlign: 'center', background: '#EFEAE3', color: '#6B5F56', fontSize: '12px', fontWeight: 600, letterSpacing: '0.12em', textTransform: 'uppercase', padding: '14px 24px', borderRadius: '12px' }}>
                    {t('site.courses_page.opens_on', { date: course.release_label })}
                  </div>
                  <p className="text-xs text-[#8A7860] mt-3" style={{ textAlign: 'center' }}>{t('site.courses_page.coming_soon_note')}</p>
                </>
              ) : canBuy ? (
                <BuyForm course={course} student={viewerStudent} onOwned={reload} onError={setPurchaseError} />
              ) : (
                enrolLink({ display: 'block', textAlign: 'center', background: '#D87C2E', color: '#fff', fontSize: '12px', fontWeight: 600, letterSpacing: '0.12em', textTransform: 'uppercase', textDecoration: 'none', padding: '14px 24px', borderRadius: '12px' },
                  enrolExternal ? t('site.courses_page.enrol_now') : t('site.courses_page.enquire'))
              )}
              {data.can_download_workbook ? (
                <a href={backendUrl(`/courses/${course.slug}/workbook`)} onClick={downloadWorkbook}
                   style={{ display: 'flex', alignItems: 'center', justifyContent: 'center', gap: '8px', marginTop: '14px', border: '1px solid #D87C2E', color: '#C36720', fontSize: '11px', fontWeight: 700, letterSpacing: '0.12em', textTransform: 'uppercase', textDecoration: 'none', padding: '12px 18px', borderRadius: '12px' }}>
                  <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" strokeWidth="2.2"><path d="M12 3v12" /><polyline points="7 10 12 15 17 10" /><path d="M5 21h14" /></svg>
                  {t('site.courses_page.download_workbook')}
                </a>
              ) : data.workbook_locked ? (
                <>
                  {(() => {
                    const lockedStyle = { display: 'flex', alignItems: 'center', justifyContent: 'center', gap: '8px', marginTop: '14px', border: '1px dashed rgba(44,37,32,0.2)', background: '#FAF8F5', color: '#8A7860', fontSize: '11px', fontWeight: 700, letterSpacing: '0.12em', textTransform: 'uppercase', textDecoration: 'none', padding: '12px 18px', borderRadius: '12px' }
                    const inner = (
                      <>
                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" strokeWidth="2.2"><rect x="5" y="11" width="14" height="10" rx="2" /><path d="M8 11V7a4 4 0 0 1 8 0v4" /></svg>
                        {t('site.courses_page.workbook_locked')}
                      </>
                    )
                    return viewerStudent
                      ? <a href="#lessons" title={t('site.courses_page.workbook_locked_note')} style={lockedStyle}>{inner}</a>
                      : <Link to={`/my-courses/sign-in?course=${encodeURIComponent(course.slug)}`} title={t('site.courses_page.workbook_locked_note')} style={lockedStyle}>{inner}</Link>
                  })()}
                  <p className="text-xs text-[#8A7860] mt-2" style={{ textAlign: 'center' }}>{t('site.courses_page.workbook_locked_note')}</p>
                </>
              ) : null}
            </div>

            {/* What's included */}
            <div className="bg-[#FAF8F5] border border-[rgba(44,37,32,0.06)] rounded-2xl p-6">
              <h4 className="text-xs font-bold tracking-[0.15em] text-[#D87C2E] uppercase mb-4">{t('site.courses_page.included_heading')}</h4>
              <ul className="space-y-3">
                {data.included.map((item, i) => (
                  <li key={i} className="flex text-sm text-[#4A4038]" style={{ gap: '10px' }}>
                    <svg viewBox="0 0 24 24" className="w-4 h-4 flex-none mt-0.5" fill="none" stroke="#D87C2E" strokeWidth="2.5"><polyline points="20 6 9 17 4 12" /></svg>
                    <span>{item}</span>
                  </li>
                ))}
              </ul>
            </div>

            {/* Details Card */}
            <div className="bg-[#FAF8F5] border border-[rgba(44,37,32,0.06)] rounded-2xl p-6">
              <h4 className="text-xs font-bold tracking-[0.15em] text-[#D87C2E] uppercase mb-4">{t('site.courses_page.details_label')}</h4>
              <ul className="space-y-4">
                {data.details.map(({ label, value }) => (
                  <li key={label} className="flex justify-between items-center text-xs pb-3 border-b border-[rgba(44,37,32,0.06)]" style={{ gap: '16px' }}>
                    <span className="text-[#8A7860] font-medium">{label}</span>
                    <span className="text-[#2C2520] font-semibold" style={{ textAlign: 'right' }}>{value}</span>
                  </li>
                ))}
              </ul>
            </div>

            <div className="pt-2">
              <Link to="/courses" className="w-full justify-center inline-flex items-center gap-2 px-6 py-3 border border-[rgba(44,37,32,0.12)] text-xs font-semibold text-[#2C2520] hover:border-[#D87C2E] hover:text-[#D87C2E] rounded-xl transition-all uppercase tracking-wider">
                {t('site.courses_page.explore_all')}
              </Link>
            </div>
          </aside>
        </div>

        {/* Related Courses */}
        {data.related.length > 0 && (
          <div className="mt-20 pt-16 border-t border-[rgba(44,37,32,0.08)]">
            <span className="block text-[11px] font-bold tracking-[0.2em] text-[#D87C2E] uppercase mb-8">{t('site.courses_page.related_courses')}</span>
            <div className="grid grid-cols-1 md:grid-cols-3 gap-8">
              {data.related.map((rel) => (
                <article key={rel.slug} className="bg-white rounded-xl border border-[rgba(44,37,32,0.06)] overflow-hidden flex flex-col justify-between hover:shadow-md transition-shadow">
                  <div>
                    {rel.has_image && (
                      <Link to={`/courses/${rel.slug}`} className="block overflow-hidden aspect-[16/10] bg-[#2C2520] group">
                        <img src={rel.image_url} alt={rel.title} className="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 opacity-90" />
                      </Link>
                    )}
                    <div className="p-5">
                      <div className="flex items-center gap-2 text-[10px] font-semibold tracking-wider text-[#D87C2E] uppercase mb-2">
                        <span>{rel.category}</span>
                      </div>
                      <h4 className="font-['Cormorant_Garamond'] text-xl leading-snug text-[#2C2520] hover:text-[#D87C2E] transition-colors mb-2">
                        <Link to={`/courses/${rel.slug}`}>{rel.title}</Link>
                      </h4>
                    </div>
                  </div>
                  <div className="px-5 pb-5 pt-3 border-t border-[rgba(44,37,32,0.06)] flex items-center justify-between">
                    <span className="text-[9px] text-[#8A7860]">{rel.start_label}</span>
                    <Link to={`/courses/${rel.slug}`} className="inline-flex items-center gap-1 text-[10px] font-bold text-[#D87C2E] uppercase tracking-wider hover:text-[#C36720] transition-colors">
                      {t('site.courses_page.view')}
                      <svg viewBox="0 0 24 24" className="w-3 h-3" fill="none" stroke="currentColor" strokeWidth="2.5"><line x1="5" y1="12" x2="19" y2="12" /><polyline points="12 5 19 12 12 19" /></svg>
                    </Link>
                  </div>
                </article>
              ))}
            </div>
          </div>
        )}

      </div>
    </div>
  )
}
