import { useState } from 'react'
import { api } from '../../lib/api'
import { useT } from '../../lib/i18n'
import { hoverStyle } from './util'
import { nl2br } from '../../lib/text'

// hero.blade.php — Stay Connected Section (Hero::subscribe())
export function Newsletter({ s }) {
  const t = useT()
  const [email, setEmail] = useState('')
  const [subscribed, setSubscribed] = useState(false)
  const [subscribeMessage, setSubscribeMessage] = useState('')
  const [error, setError] = useState(null)
  const [loading, setLoading] = useState(false)

  const subscribe = async (e) => {
    e.preventDefault()
    setLoading(true)
    try {
      const res = await api.post('/subscribe', { email })
      setError(null)
      setSubscribed(true)
      setSubscribeMessage(res.message)
      setEmail('')
    } catch (err) {
      setError(err.first ? (err.first('email') || err.message) : err.message)
    } finally {
      setLoading(false)
    }
  }

  return (
    <section className="relative overflow-hidden bg-[#FDFBF7] py-8 sm:py-12 lg:py-16 px-4 sm:px-6 md:px-12 lg:px-16">

      {/* Background people image on both sides (Full Screen Width) */}
      <div className="absolute inset-0 pointer-events-none select-none">
        {/* Left bleed */}
        <div className="absolute left-0 top-0 h-full" style={{ width: '42%', overflow: 'hidden' }}>
          <img src="/images/first.png" alt="" className="absolute h-full object-cover" style={{ right: 0, top: 0, width: '100%', objectPosition: 'right center', filter: 'saturate(0.85) blur(2px)', transform: 'scale(1.05)' }} />
          <div className="absolute inset-0" style={{ background: 'linear-gradient(to right, rgba(253,251,247,0) 0%, rgba(253,251,247,0.75) 65%, #FDFBF7 100%)' }}></div>
        </div>
        {/* Right bleed */}
        <div className="absolute right-0 top-0 h-full" style={{ width: '42%', overflow: 'hidden' }}>
          <img src="/images/first.png" alt="" className="absolute h-full object-cover" style={{ left: 0, top: 0, width: '100%', objectPosition: 'left center', filter: 'saturate(0.85) blur(2px)', transform: 'scale(1.05)' }} />
          <div className="absolute inset-0" style={{ background: 'linear-gradient(to left, rgba(253,251,247,0) 0%, rgba(253,251,247,0.75) 65%, #FDFBF7 100%)' }}></div>
        </div>
        {/* Top fade — hides hard top edge */}
        <div className="absolute top-0 left-0 w-full" style={{ height: '100px', background: 'linear-gradient(to bottom, #FDFBF7 0%, rgba(253,251,247,0) 100%)', zIndex: 2 }}></div>
        {/* Bottom fade — hides hard bottom edge */}
        <div className="absolute bottom-0 left-0 w-full" style={{ height: '100px', background: 'linear-gradient(to top, #FDFBF7 0%, rgba(253,251,247,0) 100%)', zIndex: 2 }}></div>
      </div>

      {/* Content */}
      <div className="relative z-10 max-w-lg mx-auto text-center" style={{ padding: '10px 0' }}>

        {/* Heading */}
        <h2 style={{ fontFamily: "'Cormorant Garamond', serif", fontSize: 'clamp(34px, 4.5vw, 44px)', fontWeight: 400, color: '#2C2520', lineHeight: 1.2, marginBottom: '12px', letterSpacing: '0.01em' }}>
          {s.newsletter_heading}
        </h2>

        {/* Subtext */}
        <p style={{ fontFamily: "'Inter', sans-serif", fontSize: '15px', fontWeight: 400, lineHeight: 1.6, color: '#5D534C', marginBottom: '32px', maxWidth: '320px', marginLeft: 'auto', marginRight: 'auto' }}>
          {nl2br(s.newsletter_subheading)}
        </p>

        {/* Email Input Form */}
        <form onSubmit={subscribe} style={{ display: 'flex', flexDirection: 'column', alignItems: 'center', gap: '14px', width: '100%', maxWidth: '380px', margin: '0 auto 12px' }}>
          <div style={{ width: '100%' }}>
            <input
              type="email"
              value={email}
              onChange={(e) => setEmail(e.target.value)}
              placeholder={t('site.newsletter.email_placeholder')}
              style={{ width: '100%', padding: '15px 20px', borderRadius: '14px', border: '1px solid rgba(44, 37, 32, 0.25)', background: '#fff', fontFamily: "'Inter', sans-serif", fontSize: '14px', color: '#2C2520', outline: 'none', transition: 'border-color 0.3s' }}
              onFocus={(e) => { e.currentTarget.style.borderColor = '#D87C2E' }}
              onBlur={(e) => { e.currentTarget.style.borderColor = 'rgba(44, 37, 32, 0.25)' }}
            />
            {error && (
              <p style={{ fontFamily: "'Inter', sans-serif", fontSize: '12px', color: '#DC2626', textAlign: 'left', marginTop: '6px', paddingLeft: '4px' }}>{error}</p>
            )}
          </div>

          {subscribed && (
            <div style={{ width: '100%', padding: '12px 16px', borderRadius: '12px', background: '#ECFDF5', border: '1px solid #10B981', color: '#065F46', fontFamily: "'Inter', sans-serif", fontSize: '13px', textAlign: 'center' }}>
              {subscribeMessage}
            </div>
          )}

          <button
            type="submit"
            style={{ width: '100%', padding: '15px 20px', borderRadius: '14px', border: 'none', background: '#D87C2E', fontFamily: "'Inter', sans-serif", fontSize: '11px', fontWeight: 700, letterSpacing: '0.1em', color: '#fff', textTransform: 'uppercase', cursor: 'pointer', transition: 'background 0.3s' }}
            {...hoverStyle({ background: '#A8672D' }, { background: '#D87C2E' })}
          >
            {!loading && (
              <span>
                {s.newsletter_button_text}
              </span>
            )}
            {loading && (
              <span>
                ...
              </span>
            )}
          </button>
        </form>

        {/* Disclaimer */}
        <p style={{ fontFamily: "'Inter', sans-serif", fontSize: '12px', fontWeight: 400, color: '#8E7E73', fontStyle: 'italic', marginTop: '14px', marginBottom: '32px' }}>
          {s.newsletter_disclaimer}
        </p>

        {/* Social Links */}
        <div style={{ display: 'flex', alignItems: 'center', justifyContent: 'center', gap: '12px', flexWrap: 'wrap', maxWidth: '360px', margin: '0 auto' }}>
          <a href={s.social_youtube} target="_blank" rel="noopener noreferrer" style={{ display: 'flex', alignItems: 'center', gap: '6px', fontFamily: "'Inter', sans-serif", fontSize: '13px', fontWeight: 500, color: '#3D3530', textDecoration: 'none', padding: '4px 0', transition: 'color 0.2s' }} {...hoverStyle({ color: '#D87C2E' }, { color: '#3D3530' })}>
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" style={{ flexShrink: 0 }}><path d="M22.54 6.42a2.78 2.78 0 0 0-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 0 0-1.94 2A29 29 0 0 0 1 11.75a29 29 0 0 0 .46 5.33A2.78 2.78 0 0 0 3.4 19c1.72.46 8.6.46 8.6.46s6.88 0 8.6-.46a2.78 2.78 0 0 0 1.94-2 29 29 0 0 0 .46-5.25 29 29 0 0 0-.46-5.33z" /><polygon points="9.75 15.02 15.5 11.75 9.75 8.48 9.75 15.02" /></svg>
            {t('site.newsletter.youtube')}
          </a>
          <div style={{ display: 'flex', alignItems: 'center', gap: '12px' }}>
            <span style={{ color: 'rgba(44, 37, 32, 0.15)', fontSize: '14px', userSelect: 'none' }}>|</span>
            <a href={s.social_facebook} target="_blank" rel="noopener noreferrer" style={{ display: 'flex', alignItems: 'center', gap: '6px', fontFamily: "'Inter', sans-serif", fontSize: '13px', fontWeight: 500, color: '#3D3530', textDecoration: 'none', padding: '4px 0', transition: 'color 0.2s' }} {...hoverStyle({ color: '#D87C2E' }, { color: '#3D3530' })}>
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" style={{ flexShrink: 0 }}><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z" /></svg>
              {t('site.newsletter.facebook')}
            </a>
          </div>
        </div>
      </div>
    </section>
  )
}

// hero.blade.php — Question Everything Quote Section
export function QuestionEverything({ s }) {
  return (
    <section className="relative overflow-hidden" style={{ minHeight: '55vh', display: 'flex', alignItems: 'center', justifyContent: 'center' }}>

      {/* Background Image */}
      <div className="absolute inset-0">
        <img
          src={s.quote_question_everything_image}
          alt="Temple at golden sunset"
          className="w-full h-full object-cover"
          style={{ objectPosition: 'center 40%' }}
        />
        {/* Warm cream overlay: strong top fade + radial center + bottom fade */}
        <div className="absolute inset-0" style={{ background: 'linear-gradient(to bottom, #FDFBF7 0%, rgba(253,251,247,0.55) 18%, rgba(253,251,247,0) 35%, rgba(253,251,247,0) 70%, rgba(253,251,247,0.65) 100%)' }}></div>
        <div className="absolute inset-0" style={{ background: 'radial-gradient(55% 80% at 50% 55%, rgba(253,251,247,0.85) 0%, rgba(253,251,247,0.4) 55%, rgba(253,251,247,0) 100%)' }}></div>
      </div>

      {/* Content */}
      <div className="relative z-10 text-center px-4 py-8 sm:py-16" style={{ maxWidth: '680px', margin: '0 auto' }}>

        {/* Main quote */}
        <h2 style={{ fontFamily: "'Cormorant Garamond', serif", fontSize: 'clamp(36px, 5.5vw, 58px)', fontWeight: 500, fontStyle: 'italic', color: '#2C2520', lineHeight: 1.25, marginBottom: 0, letterSpacing: '0.01em' }}>
          {s.quote_question_everything_title}
        </h2>
        <p style={{ fontFamily: "'Cormorant Garamond', serif", fontSize: 'clamp(28px, 4vw, 46px)', fontWeight: 400, fontStyle: 'italic', color: '#2C2520', lineHeight: 1.3, marginBottom: 0, letterSpacing: '0.01em' }} dangerouslySetInnerHTML={{ __html: s.quote_question_everything_line2_html }} />
        <p style={{ fontFamily: "'Cormorant Garamond', serif", fontSize: 'clamp(26px, 3.8vw, 44px)', fontWeight: 400, fontStyle: 'italic', color: '#2C2520', lineHeight: 1.3, marginBottom: '32px', letterSpacing: '0.01em' }}>
          {s.quote_question_everything_line3}
        </p>

        {/* Decorative divider */}
        <div style={{ display: 'flex', alignItems: 'center', justifyContent: 'center', gap: '8px', marginBottom: '18px' }}>
          <div style={{ width: '36px', height: '1px', background: 'linear-gradient(to right, transparent, #D87C2E)' }}></div>
          <div style={{ width: '20px', height: '1px', background: '#D87C2E', opacity: 0.6 }}></div>
          <div style={{ width: '36px', height: '1px', background: 'linear-gradient(to left, transparent, #D87C2E)' }}></div>
        </div>

        {/* Attribution */}
        <p style={{ fontFamily: "'Cormorant Garamond', serif", fontSize: '18px', fontWeight: 400, fontStyle: 'italic', color: '#D87C2E', letterSpacing: '0.04em' }}>
          {s.quote_question_everything_author}
        </p>
      </div>
    </section>
  )
}
