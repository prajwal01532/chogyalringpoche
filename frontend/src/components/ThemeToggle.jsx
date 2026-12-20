import { useT } from '../lib/i18n'

// partials/theme-toggle.blade.php — the choice is kept in localStorage; index.html applies it before paint.
export default function ThemeToggle() {
  const t = useT()
  return (
    <button type="button" className="theme-toggle" onClick={() => window.toggleSiteTheme()}
      aria-label={t('site.nav.theme_toggle')} title={t('site.nav.theme_toggle')}>
      {/* moon: shown in light mode */}
      <svg className="theme-toggle-moon" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z" /></svg>
      {/* sun: shown in dark mode */}
      <svg className="theme-toggle-sun" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="4" /><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M4.93 19.07l1.41-1.41M17.66 6.34l1.41-1.41" /></svg>
    </button>
  )
}
