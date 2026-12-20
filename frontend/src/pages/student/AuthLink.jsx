import { useEffect, useRef, useState } from 'react'
import { Link, useNavigate, useSearchParams } from 'react-router-dom'
import { api } from '../../lib/api'
import { useAuth } from '../../lib/auth'
import { setFlash } from '../../lib/flash'
import { useHead } from '../../lib/useHead'

// Opens an emailed link (sign-in link, "confirm your email"): /auth/link?u=<signed API URL>.
// Does what the web routes student.sign-in.verify / student.verify do, then goes where they redirect.
export default function AuthLink() {
  const navigate = useNavigate()
  const { signIn } = useAuth()
  const [params] = useSearchParams()
  const [error, setError] = useState(null)
  const done = useRef(false)

  useHead({ title: error ? 'Invalid Link' : undefined })

  useEffect(() => {
    if (done.current) return
    done.current = true
    const url = params.get('u')
    if (!url) { setError({ status: 403, message: 'Invalid signature.' }); return }
    api.post('/auth/link', { url })
      .then((res) => {
        if (res.account_notice) setFlash({ account_notice: res.account_notice })
        signIn(res)
        navigate(res.redirect, { replace: true })
      })
      .catch((err) => setError({ status: err.status || 500, message: err.message }))
  }, []) // eslint-disable-line react-hooks/exhaustive-deps

  if (!error) return <div className="page-loading">…</div>

  // The web site shows the framework's 403 "Invalid signature." page for an expired or changed link
  return (
    <section className="bg-[#F7F1E8] py-32 px-6 text-center">
      <p className="font-inter text-xs font-semibold tracking-[0.2em] uppercase text-[#D87C2E] mb-4">{error.status}</p>
      <h1 className="font-serif text-5xl text-[#2C2520] mb-6">{error.message}</h1>
      <Link to="/my-courses/sign-in" className="btn-primary">Sign in</Link>
    </section>
  )
}
