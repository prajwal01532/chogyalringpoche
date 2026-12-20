import { useEffect, useRef, useState } from 'react'
import { Link, useLocation, useNavigate } from 'react-router-dom'
import { useT } from '../lib/i18n'
import { useAuth } from '../lib/auth'
import LanguageSwitcher from './LanguageSwitcher'
import ThemeToggle from './ThemeToggle'
import Avatar from './Avatar'

// livewire/components/navigation.blade.php + app/Livewire/Components/Navigation.php
const NAV_CSS = `
.nav-account { position: relative; }
.nav-account-btn { overflow: hidden; padding: 0; display: inline-flex; align-items: center; justify-content: center; width: 40px; height: 40px; border-radius: 9999px; border: 1.5px solid rgba(44,37,32,0.18); color: #2C2520; background: transparent; text-decoration: none; transition: all 0.2s ease; }
.nav-account:hover .nav-account-btn, .nav-account:focus-within .nav-account-btn { border-color: #D87C2E; color: #D87C2E; background: rgba(216,124,46,0.06); }
.nav-account-menu { position: absolute; right: 0; top: 100%; padding-top: 10px; min-width: 220px; opacity: 0; visibility: hidden; transform: translateY(4px); transition: all 0.2s ease; z-index: 60; }
.nav-account:hover .nav-account-menu, .nav-account:focus-within .nav-account-menu { opacity: 1; visibility: visible; transform: none; }
.nav-account-panel { background: #F8F2EA; border: 1px solid rgba(216,124,46,0.18); border-radius: 12px; padding: 6px 0; box-shadow: 0 12px 28px rgba(44,37,32,0.12); overflow: hidden; }
.nav-account-menu a, .nav-account-menu button { display: block; width: 100%; text-align: left; padding: 11px 20px; font-family: 'Inter', sans-serif; font-size: 12px; font-weight: 600; letter-spacing: 0.08em; text-transform: uppercase; color: #2C2520; text-decoration: none; background: transparent; border: 0; cursor: pointer; }
.nav-account-menu a:hover, .nav-account-menu button:hover { color: #D87C2E; background: #FFFBF7; }
.nav-account-who { padding: 12px 20px 10px; border-bottom: 1px solid rgba(216,124,46,0.15); margin-bottom: 4px; font-family: 'Inter', sans-serif; }
.nav-account-who strong { display: block; font-size: 14px; font-weight: 600; color: #2C2520; }
.nav-account-who span { display: block; font-size: 12px; color: #8A7860; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; max-width: 190px; }
#main-nav { background: #F8F2EA; backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px); }
#main-nav.is-scrolled { box-shadow: 0 2px 20px rgba(44,37,32,0.08); }
`

function NavHref({ to, children, ...rest }) {
  if (to === '#') return <a href="#" onClick={(e) => e.preventDefault()} {...rest}>{children}</a>
  return <Link to={to} {...rest}>{children}</Link>
}

function MobileGroup({ item, close }) {
  const [open, setOpen] = useState(false)
  return (
    <div className="flex flex-col gap-2">
      <button onClick={() => setOpen(!open)} className="nav-sub flex items-center justify-between w-full font-inter text-sm font-semibold tracking-wider text-[#2C2520] uppercase text-left py-1" style={{ background: 'none', border: 'none', outline: 'none', padding: 0, cursor: 'pointer' }}>
        <span>{item.label}</span>
        <svg className={'w-4 h-4 transform transition-transform duration-200' + (open ? ' rotate-180' : '')} fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M19 9l-7 7-7-7"></path></svg>
      </button>
      {open && (
        <div className="pl-4 flex flex-col gap-3 border-l border-[rgba(216,124,46,0.15)] mt-1 pb-2">
          {item.children.map((child) => (
            <Link key={child.url} to={child.url} onClick={close} className="nav-sub font-inter text-xs font-semibold tracking-wider text-[#5B524A] hover:text-[#D87C2E] uppercase text-decoration-none py-1">
              {child.label}
            </Link>
          ))}
        </div>
      )}
    </div>
  )
}

export default function Navigation() {
  const t = useT()
  const { student: navStudentUser, signOut } = useAuth()
  const navigate = useNavigate()
  const location = useLocation()
  const [isMobileMenuOpen, setMobileMenuOpen] = useState(false)
  const navRef = useRef(null)

  useEffect(() => {
    const nav = navRef.current
    // A class, not an inline style: inline changes would undo the dark theme's header colours
    const onScroll = () => nav && nav.classList.toggle('is-scrolled', window.scrollY > 8)
    window.addEventListener('scroll', onScroll, { passive: true })
    return () => window.removeEventListener('scroll', onScroll)
  }, [])

  useEffect(() => { setMobileMenuOpen(false) }, [location.pathname])

  const navItems = [
    { label: t('site.nav.about'), url: '/about' },
    { label: t('site.nav.events'), url: '/events' },
    { label: t('site.nav.projects'), url: '/project' },
    { label: t('site.nav.help_bia'), url: '#', children: [
      { label: t('site.nav.donations'), url: '/support-bia/donations' },
      { label: t('site.nav.corporate'), url: '/support-bia/corporate' },
    ] },
    { label: t('site.nav.media'), url: '/media' },
    { label: t('site.nav.blogs'), url: '/blogs' },
    { label: t('site.nav.courses'), url: '/courses' },
  ]

  const closeMobileMenu = () => setMobileMenuOpen(false)
  const logOut = async (e) => { e.preventDefault(); closeMobileMenu(); await signOut(); navigate('/courses') }
  const mLink = { display: 'inline-flex', alignItems: 'center', gap: '8px', color: '#2C2520', fontFamily: "'Inter', sans-serif", fontSize: '12px', fontWeight: 600, letterSpacing: '0.1em', textTransform: 'uppercase', textDecoration: 'none', background: 'transparent', border: 0, padding: 0, cursor: 'pointer' }

  return (
    <nav id="main-nav" ref={navRef} className="sticky top-0 left-0 right-0 z-50 transition-shadow duration-300">
      <div className="max-w-[1400px] mx-auto px-4 sm:px-6 md:px-12 lg:px-16 py-4 flex items-center justify-between">
        {/* Logo */}
        <Link to="/" style={{ display: 'flex', alignItems: 'center', gap: '8px', textDecoration: 'none' }}>
          <img src="/images/Vector.svg" alt="Chogyal Rinpoche" width="183.5" height="28.19" style={{ display: 'block' }} />
        </Link>

        {/* Desktop Menu */}
        <div className="hidden md:flex items-center gap-8" style={{ margin: '0 auto' }}>
          {navItems.map((item) => item.children ? (
            <div key={item.label} className="relative group py-2">
              <button className="nav-link flex items-center gap-1 font-inter font-medium uppercase cursor-pointer" style={{ fontSize: '16px', fontWeight: 500, lineHeight: '100%', letterSpacing: '1%', border: 'none', background: 'transparent', padding: 0, outline: 'none' }}>
                {item.label}
                <svg className="w-4 h-4 transition-transform duration-300 group-hover:rotate-180 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M19 9l-7 7-7-7"></path></svg>
              </button>
              {/* Dropdown Menu */}
              <div className="absolute left-1/2 -translate-x-1/2 mt-3 w-64 rounded-xl shadow-xl bg-[#F8F2EA] border border-primary-100 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-50 py-2">
                <div className="absolute -top-1.5 left-1/2 -translate-x-1/2 w-3 h-3 rotate-45 bg-[#F8F2EA] border-t border-l border-primary-100"></div>
                {item.children.map((child) => (
                  <Link key={child.url} to={child.url} className="nav-sub block px-6 py-3 font-inter text-xs font-semibold tracking-wider text-[#2C2520] hover:text-[#D87C2E] hover:bg-[#FFFBF7] transition-all duration-200 uppercase text-decoration-none">
                    {child.label}
                  </Link>
                ))}
              </div>
            </div>
          ) : (
            <NavHref key={item.url} to={item.url} className="nav-link" style={{ fontFamily: "'Inter', sans-serif", fontSize: '16px', fontWeight: 500, lineHeight: '100%', letterSpacing: '1%', textDecoration: 'none', textTransform: 'uppercase' }}>
              {item.label}
            </NavHref>
          ))}
        </div>

        {/* Right Side (Contact, Lang, Account) */}
        <div className="hidden md:flex items-center gap-4">
          <Link to="/contact" style={{ display: 'inline-flex', alignItems: 'center', justifyContent: 'center', padding: '10px 24px', border: '1.5px solid #D87C2E', color: '#D87C2E', background: 'transparent', borderRadius: '12px', fontFamily: "'Inter', sans-serif", fontSize: '14px', fontWeight: 500, lineHeight: '100%', letterSpacing: '2%', textAlign: 'center', textTransform: 'uppercase', textDecoration: 'none', transition: 'all 0.3s ease' }}
            onMouseOver={(e) => { e.currentTarget.style.background = 'rgba(216, 124, 46, 0.05)' }} onMouseOut={(e) => { e.currentTarget.style.background = 'transparent' }}>
            {t('site.nav.contact')}
          </Link>
          <LanguageSwitcher />
          <ThemeToggle />

          {/* Account: round icon, menu on hover (or keyboard focus) */}
          <div className="nav-account">
            <Link to={navStudentUser ? '/my-courses' : '/my-courses/sign-in'} className="nav-account-btn"
              aria-haspopup="true" aria-label={navStudentUser ? t('site.account.nav_account') : t('site.account.nav_sign_in')}>
              {navStudentUser?.avatar_url ? (
                <img src={navStudentUser.avatar_url} alt="" style={{ width: '100%', height: '100%', borderRadius: '9999px', objectFit: 'cover' }} />
              ) : navStudentUser ? (
                <span style={{ fontFamily: "'Inter', sans-serif", fontWeight: 700, fontSize: '15px' }}>{navStudentUser.initial}</span>
              ) : (
                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" strokeWidth="2"><circle cx="12" cy="8" r="4" /><path d="M4 21c0-4 3.6-7 8-7s8 3 8 7" /></svg>
              )}
            </Link>
            <div className="nav-account-menu"><div className="nav-account-panel" role="menu">
              {navStudentUser ? (
                <>
                  <div className="nav-account-who" style={{ display: 'flex', alignItems: 'center', gap: '10px' }}>
                    <Avatar student={navStudentUser} size={36} />
                    <div style={{ minWidth: 0 }}>
                      <strong>{navStudentUser.display_name}</strong>
                      <span>{navStudentUser.email}</span>
                    </div>
                  </div>
                  <Link to="/my-courses" role="menuitem">{t('site.account.nav_view_profile')}</Link>
                  <form onSubmit={logOut}>
                    <button type="submit" role="menuitem">{t('site.account.nav_log_out')}</button>
                  </form>
                </>
              ) : (
                <>
                  <Link to="/my-courses/sign-in" role="menuitem">{t('site.account.nav_log_in')}</Link>
                  <Link to="/my-courses/register" role="menuitem">{t('site.account.nav_sign_up')}</Link>
                </>
              )}
            </div></div>
          </div>
          <style>{NAV_CSS}</style>
        </div>

        {/* Mobile: theme switch + menu button */}
        <div className="md:hidden flex items-center gap-3">
          <ThemeToggle />
          <button onClick={() => setMobileMenuOpen(!isMobileMenuOpen)} className="text-[#2C2520] hover:text-[#D87C2E] focus:outline-none">
            <svg className="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              {isMobileMenuOpen
                ? <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M6 18L18 6M6 6l12 12"></path>
                : <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M4 6h16M4 12h16M4 18h16"></path>}
            </svg>
          </button>
        </div>
      </div>

      {/* Mobile Menu */}
      {isMobileMenuOpen && (
        <div className="absolute top-full left-0 w-full bg-[#F8F2EA] shadow-xl py-6 px-8 flex flex-col gap-4 md:hidden border-t border-[rgba(216,124,46,0.15)] max-h-[80vh] overflow-y-auto">
          {navItems.map((item) => item.children ? (
            <MobileGroup key={item.label} item={item} close={closeMobileMenu} />
          ) : (
            <NavHref key={item.url} to={item.url} onClick={closeMobileMenu} className="nav-sub" style={{ fontFamily: "'Inter', sans-serif", fontSize: '14px', fontWeight: 600, letterSpacing: '0.08em', color: '#2C2520', textTransform: 'uppercase', textDecoration: 'none' }}>
              {item.label}
            </NavHref>
          ))}
          <hr style={{ borderColor: 'rgba(216, 124, 46, 0.15)', margin: '16px 0' }} />
          <div style={{ display: 'flex', alignItems: 'center', justifyContent: 'center', gap: '20px', marginBottom: '14px' }}>
            <span style={{ display: 'inline-flex', alignItems: 'center', justifyContent: 'center', width: '34px', height: '34px', borderRadius: '9999px', border: '1.5px solid rgba(44,37,32,0.18)', color: '#2C2520' }}><svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" strokeWidth="2"><circle cx="12" cy="8" r="4" /><path d="M4 21c0-4 3.6-7 8-7s8 3 8 7" /></svg></span>
            {navStudentUser ? (
              <>
                <Link to="/my-courses" onClick={closeMobileMenu} style={mLink}>{t('site.account.nav_view_profile')}</Link>
                <form onSubmit={logOut} style={{ margin: 0 }}>
                  <button type="submit" style={{ ...mLink, color: '#C36720' }}>{t('site.account.nav_log_out')}</button>
                </form>
              </>
            ) : (
              <>
                <Link to="/my-courses/sign-in" onClick={closeMobileMenu} style={mLink}>{t('site.account.nav_log_in')}</Link>
                <Link to="/my-courses/register" onClick={closeMobileMenu} style={{ ...mLink, color: '#C36720' }}>{t('site.account.nav_sign_up')}</Link>
              </>
            )}
          </div>
          <Link to="/contact" onClick={closeMobileMenu} style={{ display: 'inline-flex', alignItems: 'center', justifyContent: 'center', padding: '10px 24px', border: '1.5px solid #D87C2E', color: '#D87C2E', background: 'transparent', borderRadius: '12px', fontFamily: "'Inter', sans-serif", fontSize: '11px', fontWeight: 600, letterSpacing: '0.1em', textTransform: 'uppercase', textDecoration: 'none' }}>
            {t('site.nav.contact')}
          </Link>
          <div className="mt-4 flex justify-center">
            <LanguageSwitcher />
          </div>
        </div>
      )}
    </nav>
  )
}
