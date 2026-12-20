import { useEffect, useState } from 'react'
import { Link, useNavigate, useSearchParams } from 'react-router-dom'
import { api } from '../../lib/api'
import { useAuth } from '../../lib/auth'
import { setFlash, takeFlash } from '../../lib/flash'
import { useT } from '../../lib/i18n'
import { useHead } from '../../lib/useHead'
import Notice from '../../components/student/Notice'
import Field, { errorsFrom, takeIntended } from '../../components/student/Field'

// resources/views/student/sign-in.blade.php (StudentLoginController::show / StudentAuthController::login)
export default function SignIn() {
  const t = useT()
  const navigate = useNavigate()
  const { student, ready, signIn } = useAuth()
  const [params] = useSearchParams()
  const course = params.get('course') || ''
  const [flash, setFlashState] = useState(() => takeFlash())
  const [errors, setErrors] = useState({})
  const [email, setEmail] = useState('')
  const [password, setPassword] = useState('')
  const [remember, setRemember] = useState(true)
  const [linkEmail, setLinkEmail] = useState('')
  const [busy, setBusy] = useState(false)

  useHead({ title: t('site.account.sign_in_title'), description: t('site.account.sign_in_desc') })

  // Already signed in: to the course (when given) or the dashboard
  useEffect(() => {
    if (ready && student && !busy) navigate(course ? '/courses/' + course : '/my-courses', { replace: true })
  }, [ready, student]) // eslint-disable-line react-hooks/exhaustive-deps

  const login = async (e) => {
    e.preventDefault()
    if (busy) return
    setBusy(true)
    try {
      const res = await api.post('/auth/login', { email, password, remember: remember ? 1 : 0, ...(course ? { course } : {}) })
      const intended = res.intended ? takeIntended() : null
      if (res.account_notice) setFlash({ account_notice: res.account_notice })
      signIn(res)
      navigate(intended || res.redirect)
    } catch (err) {
      setErrors(errorsFrom(err, 'password'))
      setFlashState({})
      setPassword('')
      setBusy(false)
    }
  }

  const sendLink = async (e) => {
    e.preventDefault()
    if (busy) return
    setBusy(true)
    try {
      const res = await api.post('/auth/magic-link', { link_email: linkEmail, ...(course ? { course } : {}) })
      setErrors({})
      setFlashState({ sign_in_sent: res.sign_in_sent })
      setLinkEmail('')
      setEmail('')
      setPassword('')
      window.scrollTo({ top: 0 })
    } catch (err) {
      setErrors(errorsFrom(err, 'link_email'))
      setFlashState({})
    } finally { setBusy(false) }
  }

  return (
    <div className="bg-[#FDFBF7] text-[#2C2520] font-['Inter'] min-h-[60vh] py-16 md:py-24">
      <div className="max-w-[480px] mx-auto px-6">
        <h1 className="font-['Cormorant_Garamond'] text-4xl md:text-5xl font-medium leading-[1.1] mb-4 text-center">{t('site.account.sign_in_title')}</h1>
        <p className="text-[#6B5F56] leading-relaxed mb-8 text-center">{t('site.account.sign_in_desc')}</p>

        <Notice flash={flash} />

        {/* Email + password */}
        <form method="POST" onSubmit={login} className="bg-[#FAF8F5] border border-[rgba(44,37,32,0.06)] rounded-2xl p-6" style={{ display: 'flex', flexDirection: 'column', gap: '14px' }}>
          {course && (
            <input type="hidden" name="course" value={course} />
          )}
          <Field name="email" type="email" label={t('site.account.email')} value={email} onChange={setEmail} autoComplete="email" formId="login" error={errors.email} />
          <Field name="password" type="password" label={t('site.account.password')} value={password} onChange={setPassword} autoComplete="current-password" formId="login" error={errors.password} />
          <div className="flex items-center justify-between text-xs" style={{ gap: '12px' }}>
            <label className="flex items-center text-[#6B5F56]" style={{ gap: '6px' }}><input type="checkbox" name="remember" value="1" checked={remember} onChange={(e) => setRemember(e.target.checked)} /> {t('site.account.remember')}</label>
            <Link to="/my-courses/forgot-password" style={{ color: '#C36720', textDecoration: 'underline' }}>{t('site.account.forgot')}</Link>
          </div>
          <button type="submit" style={{ width: '100%', background: '#D87C2E', color: '#fff', fontSize: '12px', fontWeight: 600, letterSpacing: '0.12em', textTransform: 'uppercase', padding: '14px 24px', borderRadius: '12px', border: 0, cursor: 'pointer' }}>{t('site.account.sign_in_button')}</button>
          <p className="text-sm text-center text-[#6B5F56]" style={{ margin: 0 }}>
            {t('site.account.no_account')}{' '}
            <Link to={'/my-courses/register' + (course ? '?course=' + encodeURIComponent(course) : '')} style={{ color: '#C36720', fontWeight: 600, textDecoration: 'underline' }}>{t('site.account.create_account')}</Link>
          </p>
        </form>

        {/* One-time link by email (buyers who never set a password) */}
        <div className="flex items-center my-8 text-[11px] uppercase tracking-wider text-[#8A7860]" style={{ gap: '12px' }}>
          <span className="flex-1 h-px bg-[rgba(44,37,32,0.1)]"></span>{t('site.account.or')}<span className="flex-1 h-px bg-[rgba(44,37,32,0.1)]"></span>
        </div>
        <form method="POST" onSubmit={sendLink} className="bg-[#FAF8F5] border border-[rgba(44,37,32,0.06)] rounded-2xl p-6" style={{ display: 'flex', flexDirection: 'column', gap: '14px' }}>
          {course && (
            <input type="hidden" name="course" value={course} />
          )}
          <p className="text-sm text-[#6B5F56]" style={{ margin: 0 }}>{t('site.account.link_desc')}</p>
          <Field name="link_email" type="email" label={t('site.account.email')} value={linkEmail} onChange={setLinkEmail} autoComplete="email" formId="link" error={errors.link_email} />
          <button type="submit" style={{ width: '100%', background: '#fff', color: '#C36720', border: '1px solid #D87C2E', fontSize: '12px', fontWeight: 600, letterSpacing: '0.12em', textTransform: 'uppercase', padding: '13px 24px', borderRadius: '12px', cursor: 'pointer' }}>{t('site.courses_page.sign_in_button')}</button>
        </form>
      </div>
    </div>
  )
}
