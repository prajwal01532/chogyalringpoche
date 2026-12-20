import { useState } from 'react'
import { Link } from 'react-router-dom'
import { api } from '../../lib/api'
import { takeFlash } from '../../lib/flash'
import { useT } from '../../lib/i18n'
import { useHead } from '../../lib/useHead'
import Notice from '../../components/student/Notice'
import Field, { errorsFrom } from '../../components/student/Field'

// resources/views/student/forgot-password.blade.php (StudentAuthController::showForgot / sendReset)
export default function ForgotPassword() {
  const t = useT()
  const [flash, setFlashState] = useState(() => takeFlash())
  const [errors, setErrors] = useState({})
  const [email, setEmail] = useState('')
  const [busy, setBusy] = useState(false)

  useHead({ title: t('site.account.forgot_title'), description: t('site.account.forgot_desc') })

  const submit = async (e) => {
    e.preventDefault()
    if (busy) return
    setBusy(true)
    try {
      const res = await api.post('/auth/forgot-password', { email })
      setErrors({})
      setFlashState({ account_notice: res.message })
      setEmail('')
    } catch (err) {
      setErrors(errorsFrom(err, 'email'))
      setFlashState({})
    } finally { setBusy(false) }
  }

  return (
    <div className="bg-[#FDFBF7] text-[#2C2520] font-['Inter'] min-h-[60vh] py-16 md:py-24">
      <div className="max-w-[480px] mx-auto px-6">
        <h1 className="font-['Cormorant_Garamond'] text-4xl md:text-5xl font-medium leading-[1.1] mb-4 text-center">{t('site.account.forgot_title')}</h1>
        <p className="text-[#6B5F56] leading-relaxed mb-8 text-center">{t('site.account.forgot_desc')}</p>

        <Notice flash={flash} />

        <form method="POST" onSubmit={submit} className="bg-[#FAF8F5] border border-[rgba(44,37,32,0.06)] rounded-2xl p-6" style={{ display: 'flex', flexDirection: 'column', gap: '14px' }}>
          <Field name="email" type="email" label={t('site.account.email')} value={email} onChange={setEmail} autoComplete="email" error={errors.email} />
          <button type="submit" style={{ width: '100%', background: '#D87C2E', color: '#fff', fontSize: '12px', fontWeight: 600, letterSpacing: '0.12em', textTransform: 'uppercase', padding: '14px 24px', borderRadius: '12px', border: 0, cursor: 'pointer' }}>{t('site.account.forgot_button')}</button>
          <Link to="/my-courses/sign-in" className="text-sm text-center" style={{ color: '#C36720', textDecoration: 'underline' }}>{t('site.account.back_to_sign_in')}</Link>
        </form>
      </div>
    </div>
  )
}
