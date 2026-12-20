import { useState } from 'react'
import { useNavigate, useParams, useSearchParams } from 'react-router-dom'
import { api } from '../../lib/api'
import { useAuth } from '../../lib/auth'
import { setFlash } from '../../lib/flash'
import { useT } from '../../lib/i18n'
import { useHead } from '../../lib/useHead'
import Field, { errorsFrom } from '../../components/student/Field'

// resources/views/student/reset-password.blade.php (StudentAuthController::showReset / reset)
export default function ResetPassword() {
  const t = useT()
  const navigate = useNavigate()
  const { signIn } = useAuth()
  const { token } = useParams()
  const [params] = useSearchParams()
  const [errors, setErrors] = useState({})
  const [email, setEmail] = useState(() => params.get('email') || '')
  const [password, setPassword] = useState('')
  const [passwordConfirmation, setPasswordConfirmation] = useState('')
  const [busy, setBusy] = useState(false)

  useHead({ title: t('site.account.reset_title'), description: t('site.account.reset_title') })

  const submit = async (e) => {
    e.preventDefault()
    if (busy) return
    setBusy(true)
    try {
      const res = await api.post('/auth/reset-password', { token, email, password, password_confirmation: passwordConfirmation })
      if (res.account_notice) setFlash({ account_notice: res.account_notice })
      signIn(res)
      navigate(res.redirect)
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
        <h1 className="font-['Cormorant_Garamond'] text-4xl md:text-5xl font-medium leading-[1.1] mb-8 text-center">{t('site.account.reset_title')}</h1>

        <form method="POST" onSubmit={submit} className="bg-[#FAF8F5] border border-[rgba(44,37,32,0.06)] rounded-2xl p-6" style={{ display: 'flex', flexDirection: 'column', gap: '14px' }}>
          <input type="hidden" name="token" value={token} />
          <Field name="email" type="email" label={t('site.account.email')} value={email} onChange={setEmail} autoComplete="email" error={errors.email} />
          <Field name="password" type="password" label={t('site.account.new_password')} value={password} onChange={setPassword} autoComplete="new-password" help={t('site.account.password_help')} error={errors.password} />
          <Field name="password_confirmation" type="password" label={t('site.account.password_confirm')} value={passwordConfirmation} onChange={setPasswordConfirmation} autoComplete="new-password" error={errors.password_confirmation} />
          <button type="submit" style={{ width: '100%', background: '#D87C2E', color: '#fff', fontSize: '12px', fontWeight: 600, letterSpacing: '0.12em', textTransform: 'uppercase', padding: '14px 24px', borderRadius: '12px', border: 0, cursor: 'pointer' }}>{t('site.account.reset_button')}</button>
        </form>
      </div>
    </div>
  )
}
