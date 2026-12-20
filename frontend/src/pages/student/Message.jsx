import { useEffect } from 'react'
import { Link, Navigate, useLocation, useParams } from 'react-router-dom'
import { useAuth } from '../../lib/auth'
import { useApi } from '../../lib/useApi'
import { useT } from '../../lib/i18n'
import { useHead } from '../../lib/useHead'
import { rememberIntended } from '../../components/student/Field'
import NotFound from '../NotFound'

// resources/views/student/message.blade.php (StudentDashboardController::message)
export default function Message() {
  const t = useT()
  const { id } = useParams()
  const location = useLocation()
  const { student, ready, setStudent } = useAuth()
  const { data: msg, error } = useApi(ready && student ? '/me/messages/' + id : null)

  useHead({ title: msg?.subject, description: msg?.subject })

  // Reading it marks it read: keep the unread count in the menu in step
  useEffect(() => { if (msg?.student) setStudent(msg.student) }, [msg]) // eslint-disable-line react-hooks/exhaustive-deps

  if (ready && !student) {
    rememberIntended(location.pathname)
    return <Navigate to="/my-courses/sign-in" replace />
  }
  if (error && error.status === 404) return <NotFound />
  if (!msg) return <div className="page-loading">…</div>

  return (
    <div className="bg-[#FDFBF7] text-[#2C2520] font-['Inter'] min-h-[60vh] py-12 md:py-20">
      <div className="max-w-[720px] mx-auto px-6">
        <Link to="/my-courses#messages" className="inline-flex items-center gap-2 text-xs font-semibold text-[#D87C2E] uppercase tracking-wider hover:text-[#C36720] mb-8">
          ← {t('site.account.back_dashboard')}
        </Link>
        <article className="bg-white rounded-2xl border border-[rgba(44,37,32,0.06)] p-6 md:p-10">
          <p className="text-xs text-[#8A7860] mb-2">
            <time dateTime={msg.created_at}>{msg.sent_at}</time> · Chogyal Rinpoche
          </p>
          <p className="text-[#4A4038] mb-3">{msg.greeting}</p>
          <h1 className="font-['Cormorant_Garamond'] text-3xl md:text-4xl font-bold leading-tight mb-6">{msg.subject}</h1>
          <div className="text-[#4A4038] leading-relaxed" dangerouslySetInnerHTML={{ __html: msg.body_html }} />
        </article>
      </div>
    </div>
  )
}
