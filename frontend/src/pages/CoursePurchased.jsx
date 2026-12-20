import { useEffect } from 'react'
import { Link, useLocation, useNavigate, useParams } from 'react-router-dom'
import { useT } from '../lib/i18n'
import { useApi } from '../lib/useApi'
import { useHead } from '../lib/useHead'
import { useAuth } from '../lib/auth'
import { setFlash } from '../lib/flash'
import NotFound from './NotFound'

// courses/purchased.blade.php + CoursePurchaseController::purchased — where Dodo sends the buyer back.
// GET /api/v1/courses/{slug}/purchase-status?payment_id=&status=
export default function CoursePurchased() {
  const t = useT()
  const { slug } = useParams()
  const location = useLocation()
  const navigate = useNavigate()
  const { student, ready } = useAuth()
  const query = new URLSearchParams(location.search)
  const { data, error, reload } = useApi(ready ? `/courses/${encodeURIComponent(slug)}/purchase-status` : null, {
    payment_id: query.get('payment_id') || '',
    status: query.get('status') || '',
    u: student?.id,
  })
  const state = data?.state
  useHead({ title: state ? t('site.courses_page.purchased_title_' + state) : undefined, description: data?.course.title })

  useEffect(() => {
    if (!data) return
    // Signed in as the buyer and the payment is confirmed: straight to the lessons.
    if (data.owned) {
      setFlash({ purchase_success: true })
      navigate(`/courses/${data.course.slug}`, { replace: true })
      return
    }
    if (data.state !== 'waiting') return
    // Wait for Dodo's webhook: check again every 4 seconds, for about two minutes.
    const key = 'purchase-wait-' + location.search
    let tries = 0
    try { tries = parseInt(sessionStorage.getItem(key) || '0', 10) } catch { /* ignore */ }
    if (tries < 30) {
      try { sessionStorage.setItem(key, String(tries + 1)) } catch { /* ignore */ }
      const id = setTimeout(reload, 4000)
      return () => clearTimeout(id)
    }
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, [data])

  if (error?.status === 404) return <NotFound />
  if (!data || data.owned) return <div className="page-loading">…</div>

  const course = data.course

  return (
    <div className="bg-[#FDFBF7] text-[#2C2520] font-['Inter'] min-h-[60vh] py-16 md:py-24">
      <div className="max-w-[640px] mx-auto px-6 text-center">
        <span className="block text-[11px] font-bold tracking-[0.2em] text-[#D87C2E] uppercase mb-4">{course.title}</span>
        <h1 className="font-['Cormorant_Garamond'] text-4xl md:text-5xl font-medium leading-[1.1] mb-6">
          {t('site.courses_page.purchased_title_' + state)}
        </h1>

        {state === 'confirmed' ? (
          <p className="text-lg text-[#4A4038] leading-relaxed mb-10">{t('site.courses_page.purchased_confirmed', { course: course.title })}</p>
        ) : state === 'failed' ? (
          <p className="text-lg text-[#4A4038] leading-relaxed mb-10">{t('site.courses_page.purchased_failed')}</p>
        ) : (
          <p className="text-lg text-[#4A4038] leading-relaxed mb-10">{t('site.courses_page.purchased_waiting')}</p>
        )}

        <Link to={`/courses/${course.slug}`}
           style={{ display: 'inline-block', background: '#D87C2E', color: '#fff', fontSize: '12px', fontWeight: 600, letterSpacing: '0.12em', textTransform: 'uppercase', textDecoration: 'none', padding: '14px 28px', borderRadius: '12px' }}>
          {t('site.courses_page.back_to_course')}
        </Link>
      </div>
    </div>
  )
}
