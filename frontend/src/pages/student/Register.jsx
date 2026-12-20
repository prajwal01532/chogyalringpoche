import { useEffect, useState } from 'react'
import { Link, useNavigate, useSearchParams } from 'react-router-dom'
import { api } from '../../lib/api'
import { useAuth } from '../../lib/auth'
import { setFlash } from '../../lib/flash'
import { useT } from '../../lib/i18n'
import { useHead } from '../../lib/useHead'
import Field, { errorsFrom } from '../../components/student/Field'

// resources/views/student/register.blade.php (StudentAuthController::showRegister / register)
export default function Register() {
  const t = useT()
  const navigate = useNavigate()
  const { student, ready } = useAuth()
  const [params] = useSearchParams()
  const course = params.get('course') || ''
  const [errors, setErrors] = useState({})
  const [name, setName] = useState('')
  const [email, setEmail] = useState('')
  const [password, setPassword] = useState('')
  const [passwordConfirmation, setPasswordConfirmation] = useState('')
  const [busy, setBusy] = useState(false)

  useHead({ title: t('site.account.register_title'), description: t('site.account.register_desc') })

  useEffect(() => {
    if (ready && student) navigate('/my-courses', { replace: true })
  }, [ready, student, navigate])

  const submit = async (e) => {
    e.preventDefault()
    if (busy) return
    setBusy(true)
    try {
      const res = await api.post('/auth/register', { name, email, password, password_confirmation: passwordConfirmation, ...(course ? { course } : {}) })
      setFlash({ account_notice: res.message })
      navigate('/my-courses/sign-in' + (course ? '?course=' + encodeURIComponent(course) : ''))
    } catch (err) {
      setErrors(errorsFrom(err, 'email'))
      setPassword('')
      setPasswordConfirmation('')
      setBusy(false)
    }
  }

  return (
    <div className="bg-[#FDFBF7] text-[#2C2520] font-['Inter'] min-h-[60vh] py-16 md:py-24">
      <div className="max-w-[480px] mx-auto px-6">
        <h1 className="font-['Cormorant_Garamond'] text-4xl md:text-5xl font-medium leading-[1.1] mb-4 text-center">{t('site.account.register_title')}</h1>
        <p className="text-[#6B5F56] leading-relaxed mb-8 text-center">{t('site.account.register_desc')}</p>

        <form method="POST" onSubmit={submit} className="bg-[#FAF8F5] border border-[rgba(44,37,32,0.06)] rounded-2xl p-6" style={{ display: 'flex', flexDirection: 'column', gap: '14px' }}>
          {course && (
            <input type="hidden" name="course" value={course} />
          )}
          <Field name="name" label={t('site.account.name')} value={name} onChange={setName} autoComplete="name" error={errors.name} />
          <Field name="email" type="email" label={t('site.account.email')} value={email} onChange={setEmail} autoComplete="email" error={errors.email} />
          <Field name="password" type="password" label={t('site.account.password')} value={password} onChange={setPassword} autoComplete="new-password" help={t('site.account.password_help')} error={errors.password} />
          <Field name="password_confirmation" type="password" label={t('site.account.password_confirm')} value={passwordConfirmation} onChange={setPasswordConfirmation} autoComplete="new-password" error={errors.password_confirmation} />
          <button type="submit" style={{ width: '100%', background: '#D87C2E', color: '#fff', fontSize: '12px', fontWeight: 600, letterSpacing: '0.12em', textTransform: 'uppercase', padding: '14px 24px', borderRadius: '12px', border: 0, cursor: 'pointer' }}>{t('site.account.register_button')}</button>
          <p className="text-sm text-center text-[#6B5F56]" style={{ margin: 0 }}>
            {t('site.account.have_account')}{' '}
            <Link to={'/my-courses/sign-in' + (course ? '?course=' + encodeURIComponent(course) : '')} style={{ color: '#C36720', fontWeight: 600, textDecoration: 'underline' }}>{t('site.account.sign_in_title')}</Link>
          </p>
        </form>
      </div>
    </div>
  )
}
