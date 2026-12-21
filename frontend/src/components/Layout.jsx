import { lazy, Suspense } from 'react'
import Navigation from './Navigation'
import Footer from './Footer'
import { useAuth } from '../lib/auth'
import { useSite } from '../lib/site'

const ChatWidget = lazy(() => import('./chat/ChatWidget'))

// Shown when the Laravel API does not answer (network error or 5xx), instead of pages that stay on "…"
function BackendDown() {
  return (
    <div role="alert" className="backend-down">
      <strong>Cannot reach the website server.</strong>{' '}
      {import.meta.env.DEV
        ? <>Laravel is not running on http://127.0.0.1:8000 — start everything with <code>npm run dev</code> in the <code>frontend</code> folder (or <code>./serve.sh</code> in the project folder).</>
        : <>Please try again in a moment.</>}
      {' '}<button type="button" onClick={() => window.location.reload()}>Retry</button>
    </div>
  )
}

// components/layouts/app.blade.php
export default function Layout({ children }) {
  const { student } = useAuth()
  const { error } = useSite()
  const backendDown = error && (!error.status || error.status >= 500)
  return (
    <>
      {backendDown && <BackendDown />}
      <Navigation />
      <main>{children}</main>
      <Footer />
      {/* Chat with Rinpoche: on every page for a signed-in user, so a new message is heard and seen anywhere */}
      {student && <Suspense fallback={null}><ChatWidget /></Suspense>}
    </>
  )
}
