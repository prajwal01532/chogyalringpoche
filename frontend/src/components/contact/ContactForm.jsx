import { useRef, useState } from 'react'
import { api, ApiError } from '../../lib/api'

// livewire/contact-form.blade.php + app/Livewire/ContactForm.php
// wire:model.blur → POST /api/v1/contact/validate (validateOnly, same rules/messages on the server);
// submitForm → POST /api/v1/contact.
const EMPTY = { name: '', email: '', subject: '', message: '' }
const INPUT = 'w-full px-3.5 sm:px-4 py-2 sm:py-3 rounded-xl bg-[#FFFBF7] border border-gray-200 focus:border-[#D87C2E] focus:bg-white text-xs sm:text-sm text-[#2C2520] outline-none transition-all duration-200'

export default function ContactForm() {
  const [form, setForm] = useState(EMPTY)
  const [errors, setErrors] = useState({})
  const [successMessage, setSuccessMessage] = useState(null)
  const [submitting, setSubmitting] = useState(false)
  const [pending, setPending] = useState(0) // any Livewire request in flight (wire:loading without target)
  const synced = useRef({ ...EMPTY })

  const set = (field) => (e) => setForm((f) => ({ ...f, [field]: e.target.value }))

  const blur = (field) => async () => {
    const value = form[field]
    if (value === synced.current[field]) return // Livewire only sends changed properties
    synced.current[field] = value
    setPending((n) => n + 1)
    try {
      await api.post('/contact/validate', { field, value })
      setErrors((er) => { const next = { ...er }; delete next[field]; return next })
    } catch (e) {
      if (e instanceof ApiError && e.status === 422 && e.first(field)) {
        setErrors((er) => ({ ...er, [field]: e.first(field) }))
      }
    } finally {
      setPending((n) => n - 1)
    }
  }

  const submitForm = async (e) => {
    e.preventDefault()
    synced.current = { ...form }
    setSubmitting(true)
    setPending((n) => n + 1)
    try {
      const res = await api.post('/contact', form)
      setErrors({})
      setSuccessMessage(res.success_message)
      setForm(EMPTY)
      synced.current = { ...EMPTY }
    } catch (err) {
      if (err instanceof ApiError && err.status === 422) {
        const all = {}
        Object.keys(err.errors).forEach((k) => { all[k] = err.first(k) })
        setErrors(all)
      }
    } finally {
      setSubmitting(false)
      setPending((n) => n - 1)
    }
  }

  const error = (field) => errors[field] ? (
    <span className="block font-inter text-xs font-medium text-red-500 mt-1">{errors[field]}</span>
  ) : null

  return (
    <div className="w-full">
      {successMessage ? (
        <>
          {/* Success State */}
          <div className="bg-[#FFFBF7] rounded-3xl p-8 text-center border border-[rgba(216,124,46,0.15)] shadow-md transition-all duration-300">
            <div className="w-16 h-16 bg-[rgba(216,124,46,0.1)] rounded-full flex items-center justify-center mx-auto mb-6">
              <svg className="w-8 h-8 text-[#D87C2E]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2.5" d="M5 13l4 4L19 7"></path>
              </svg>
            </div>
            <h3 className="font-cormorant text-2xl font-bold text-[#2C2520] mb-4">Message Sent!</h3>
            <p className="font-inter text-sm text-[#5B524A] leading-relaxed mb-8">
              {successMessage}
            </p>
            <button onClick={() => setSuccessMessage(null)} className="px-8 py-3 bg-[#D87C2E] hover:bg-[#b86c28] text-white rounded-xl transition-all duration-300 font-inter font-medium tracking-wide uppercase text-xs shadow-md">
              Send Another Message
            </button>
          </div>
        </>
      ) : (
        <>
          {/* Contact Form */}
          <form onSubmit={submitForm} className="bg-white rounded-2xl sm:rounded-3xl p-4 sm:p-10 border border-[rgba(216,124,46,0.12)] shadow-sm space-y-3.5 sm:space-y-6">

            <div className="grid grid-cols-1 md:grid-cols-2 gap-3.5 sm:gap-6">
              {/* Name */}
              <div className="space-y-1">
                <label htmlFor="name" className="block font-inter text-[10px] sm:text-xs font-semibold text-[#8A7860] uppercase tracking-wider">Your Name</label>
                <input type="text" id="name" value={form.name} onChange={set('name')} onBlur={blur('name')} className={INPUT} placeholder="John Doe" />
                {error('name')}
              </div>

              {/* Email */}
              <div className="space-y-1">
                <label htmlFor="email" className="block font-inter text-[10px] sm:text-xs font-semibold text-[#8A7860] uppercase tracking-wider">Your Email</label>
                <input type="email" id="email" value={form.email} onChange={set('email')} onBlur={blur('email')} className={INPUT} placeholder="john@example.com" />
                {error('email')}
              </div>
            </div>

            {/* Subject */}
            <div className="space-y-1">
              <label htmlFor="subject" className="block font-inter text-[10px] sm:text-xs font-semibold text-[#8A7860] uppercase tracking-wider">Subject</label>
              <input type="text" id="subject" value={form.subject} onChange={set('subject')} onBlur={blur('subject')} className={INPUT} placeholder="How can we cooperate?" />
              {error('subject')}
            </div>

            {/* Message */}
            <div className="space-y-1">
              <label htmlFor="message" className="block font-inter text-[10px] sm:text-xs font-semibold text-[#8A7860] uppercase tracking-wider">Message</label>
              <textarea id="message" value={form.message} onChange={set('message')} onBlur={blur('message')} rows="3" className={INPUT + ' resize-none'} placeholder="Describe your request..."></textarea>
              {error('message')}
            </div>

            {/* Submit Button */}
            <div className="pt-1 sm:pt-2">
              <button type="submit" disabled={pending > 0} className="w-full inline-flex items-center justify-center gap-2 px-6 sm:px-8 py-2.5 sm:py-3.5 bg-[#D87C2E] hover:bg-[#b86c28] disabled:bg-gray-400 text-white rounded-xl transition-all duration-300 font-inter font-semibold tracking-wider uppercase text-xs shadow-md hover:shadow-lg cursor-pointer">
                <span style={submitting ? { display: 'none' } : undefined}>Send Message</span>
                <span className="flex items-center gap-2" style={submitting ? { display: 'inline-block' } : { display: 'none' }}>
                  <svg className="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                    <circle className="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" strokeWidth="4"></circle>
                    <path className="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                  </svg>
                  Sending...
                </span>
              </button>
            </div>

          </form>
        </>
      )}
    </div>
  )
}
