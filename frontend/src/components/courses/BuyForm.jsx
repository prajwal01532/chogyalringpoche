import { useState } from 'react'
import { Link, useNavigate } from 'react-router-dom'
import { useT } from '../../lib/i18n'
import { api } from '../../lib/api'
import { setFlash } from '../../lib/flash'

// courses/partials/buy-form.blade.php — buy button for one course. Buying needs an account, so a guest gets
// a sign-in button that brings them back to this course.
// POST /api/v1/courses/{slug}/buy → {checkout_url} (Dodo's page) | {owned: true}.
// onOwned(): already bought → reload the course; onError(message): shown as purchase_error by the page.
export default function BuyForm({ course, student, onOwned, onError }) {
  const t = useT()
  const navigate = useNavigate()
  const [busy, setBusy] = useState(false)

  const submit = async (e) => {
    e.preventDefault()
    if (busy) return
    setBusy(true)
    try {
      const res = await api.post(`/courses/${course.slug}/buy`)
      if (res.checkout_url) { window.location.href = res.checkout_url; return }
      setBusy(false)
      if (res.owned) onOwned?.()
    } catch (err) {
      setBusy(false)
      if (err.status === 401) {
        // Same as the controller's redirect to the sign-in page with account_notice
        setFlash({ account_notice: t('site.account.sign_in_to_enroll') })
        navigate(`/my-courses/sign-in?course=${encodeURIComponent(course.slug)}`)
        return
      }
      onError?.((err.data && (err.data.purchase_error || err.data.message)) || t('site.courses_page.checkout_failed'))
    }
  }

  if (student) {
    return (
      <form method="POST" onSubmit={submit} style={{ display: 'flex', flexDirection: 'column', gap: '10px' }}>
        <button type="submit"
                style={{ display: 'block', width: '100%', textAlign: 'center', background: '#D87C2E', color: '#fff', fontSize: '12px', fontWeight: 600, letterSpacing: '0.12em', textTransform: 'uppercase', padding: '14px 24px', borderRadius: '12px', border: 0, cursor: 'pointer' }}>
          {t('site.courses_page.buy_button', { price: course.price_label })}
        </button>
        <p style={{ fontSize: '11px', color: '#8A7860', margin: 0, textAlign: 'center' }}>{t('site.courses_page.buy_note', { access: course.access_label })}</p>
      </form>
    )
  }

  return (
    <div style={{ display: 'flex', flexDirection: 'column', gap: '10px' }}>
      <Link to={`/my-courses/sign-in?course=${encodeURIComponent(course.slug)}`}
         style={{ display: 'block', width: '100%', textAlign: 'center', background: '#D87C2E', color: '#fff', fontSize: '12px', fontWeight: 600, letterSpacing: '0.12em', textTransform: 'uppercase', textDecoration: 'none', padding: '14px 24px', borderRadius: '12px' }}>
        {t('site.courses_page.enroll_now')}
      </Link>
      <p style={{ fontSize: '11px', color: '#8A7860', margin: 0, textAlign: 'center' }}>{t('site.account.sign_in_to_enroll')}</p>
      <Link to={`/my-courses/register?course=${encodeURIComponent(course.slug)}`} style={{ fontSize: '12px', color: '#C36720', textAlign: 'center', textDecoration: 'underline' }}>
        {t('site.account.create_account')}
      </Link>
    </div>
  )
}
