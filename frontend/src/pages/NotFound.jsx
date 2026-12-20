import { Link } from 'react-router-dom'
import { useHead } from '../lib/useHead'

// The Laravel site uses the framework's default 404 page; this keeps the site's look instead.
export default function NotFound() {
  useHead({ title: 'Page Not Found' })
  return (
    <section className="bg-[#F7F1E8] py-32 px-6 text-center">
      <p className="font-inter text-xs font-semibold tracking-[0.2em] uppercase text-[#D87C2E] mb-4">404</p>
      <h1 className="font-serif text-5xl text-[#2C2520] mb-6">Page not found</h1>
      <p className="font-inter text-[#5B524A] mb-10">The page you are looking for does not exist or has moved.</p>
      <Link to="/" className="btn-primary">Home</Link>
    </section>
  )
}
