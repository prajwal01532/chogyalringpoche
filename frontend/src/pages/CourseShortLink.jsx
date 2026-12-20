import { useEffect } from 'react'
import { useNavigate, useParams } from 'react-router-dom'
import { api } from '../lib/api'

// GET /c/{keyword} (CourseWorkbookController::short) — short link for bios and "comment TUMMO" DMs.
// Unknown keywords go to the catalogue.
export default function CourseShortLink() {
  const { keyword } = useParams()
  const navigate = useNavigate()

  useEffect(() => {
    let live = true
    const go = (slug) => { if (live) navigate(slug ? `/courses/${slug}` : '/courses', { replace: true }) }
    if (!/^[A-Za-z0-9-]{1,40}$/.test(keyword || '')) { go(null); return }
    api.get(`/c/${encodeURIComponent(keyword)}`).then((res) => go(res.slug)).catch(() => go(null))
    return () => { live = false }
  }, [keyword, navigate])

  return <div className="page-loading">…</div>
}
