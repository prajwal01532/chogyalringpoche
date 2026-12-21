import { lazy, Suspense, useEffect } from 'react'
import { Navigate, Route, Routes, useLocation } from 'react-router-dom'
import Layout from './components/Layout'

// Same URLs as routes/web.php on the Laravel site
const Home = lazy(() => import('./pages/Home'))
const About = lazy(() => import('./pages/About'))
const Projects = lazy(() => import('./pages/Projects'))
const ProjectDetail = lazy(() => import('./pages/ProjectDetail'))
const Events = lazy(() => import('./pages/Events'))
const EventDetail = lazy(() => import('./pages/EventDetail'))
const Media = lazy(() => import('./pages/Media'))
const MediaDetail = lazy(() => import('./pages/MediaDetail'))
const Donations = lazy(() => import('./pages/Donations'))
const Corporate = lazy(() => import('./pages/Corporate'))
const Contact = lazy(() => import('./pages/Contact'))
const Blog = lazy(() => import('./pages/Blog'))
const BlogDetail = lazy(() => import('./pages/BlogDetail'))
const Courses = lazy(() => import('./pages/Courses'))
const CourseDetail = lazy(() => import('./pages/CourseDetail'))
const CoursePurchased = lazy(() => import('./pages/CoursePurchased'))
const CourseShortLink = lazy(() => import('./pages/CourseShortLink'))
const SignIn = lazy(() => import('./pages/student/SignIn'))
const Register = lazy(() => import('./pages/student/Register'))
const ForgotPassword = lazy(() => import('./pages/student/ForgotPassword'))
const ResetPassword = lazy(() => import('./pages/student/ResetPassword'))
const AuthLink = lazy(() => import('./pages/student/AuthLink'))
const Dashboard = lazy(() => import('./pages/student/Dashboard'))
const Message = lazy(() => import('./pages/student/Message'))
const NotFound = lazy(() => import('./pages/NotFound'))

// The admin panel (Filament) lives on the Laravel backend, not in this React app:
// send /admin/* there (VITE_API_URL in production, the local Laravel server in dev).
const BACKEND_URL = (import.meta.env.VITE_API_URL || import.meta.env.VITE_DEV_BACKEND || 'http://127.0.0.1:8000').replace(/\/$/, '')

function AdminRedirect() {
  const { pathname, search, hash } = useLocation()
  useEffect(() => { window.location.replace(BACKEND_URL + pathname + search + hash) }, [pathname, search, hash])
  return <div className="page-loading">…</div>
}

function ScrollToTop() {
  const { pathname, hash } = useLocation()
  useEffect(() => {
    if (hash) {
      const el = document.getElementById(hash.slice(1))
      if (el) { el.scrollIntoView(); return }
    }
    window.scrollTo(0, 0)
  }, [pathname, hash])
  return null
}

export default function App() {
  return (
    <Layout>
      <ScrollToTop />
      <Suspense fallback={<div className="page-loading">…</div>}>
        <Routes>
          <Route path="/" element={<Home />} />
          <Route path="/about" element={<About />} />
          <Route path="/project" element={<Projects />} />
          <Route path="/projects" element={<Navigate to="/project" replace />} />
          <Route path="/project/:slug" element={<ProjectDetail />} />
          <Route path="/events" element={<Events />} />
          <Route path="/events/:slug" element={<EventDetail />} />
          <Route path="/support-bia/donations" element={<Donations />} />
          <Route path="/support-bia/corporate" element={<Corporate />} />
          <Route path="/contact" element={<Contact />} />
          <Route path="/media" element={<Media />} />
          <Route path="/media/:type/:index" element={<MediaDetail />} />
          <Route path="/blogs" element={<Blog />} />
          <Route path="/blog" element={<Navigate to="/blogs" replace />} />
          <Route path="/blogs/:slug" element={<BlogDetail />} />
          <Route path="/courses" element={<Courses />} />
          <Route path="/courses/:slug" element={<CourseDetail />} />
          <Route path="/courses/:slug/purchased" element={<CoursePurchased />} />
          <Route path="/c/:keyword" element={<CourseShortLink />} />
          <Route path="/my-courses" element={<Dashboard />} />
          <Route path="/my-courses/sign-in" element={<SignIn />} />
          <Route path="/my-courses/register" element={<Register />} />
          <Route path="/my-courses/forgot-password" element={<ForgotPassword />} />
          <Route path="/my-courses/reset-password/:token" element={<ResetPassword />} />
          <Route path="/my-courses/messages/:id" element={<Message />} />
          <Route path="/auth/link" element={<AuthLink />} />
          <Route path="/admin/*" element={<AdminRedirect />} />
          <Route path="*" element={<NotFound />} />
        </Routes>
      </Suspense>
    </Layout>
  )
}
