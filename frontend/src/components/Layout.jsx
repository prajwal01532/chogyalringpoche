import { lazy, Suspense } from 'react'
import Navigation from './Navigation'
import Footer from './Footer'
import { useAuth } from '../lib/auth'

const ChatWidget = lazy(() => import('./chat/ChatWidget'))

// components/layouts/app.blade.php
export default function Layout({ children }) {
  const { student } = useAuth()
  return (
    <>
      <Navigation />
      <main>{children}</main>
      <Footer />
      {/* Chat with Rinpoche: on every page for a signed-in user, so a new message is heard and seen anywhere */}
      {student && <Suspense fallback={null}><ChatWidget /></Suspense>}
    </>
  )
}
