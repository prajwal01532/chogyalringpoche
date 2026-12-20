import { Link } from 'react-router-dom'
import { useT } from '../../lib/i18n'

// courses/partials/card-action.blade.php — the single button on a catalogue card.
// owned → continue watching · view → course page (Enroll Now is only on the course page)
const btn = { display: 'inline-flex', alignItems: 'center', justifyContent: 'center', gap: '6px', fontSize: '11px', fontWeight: 700, letterSpacing: '0.12em', textTransform: 'uppercase', textDecoration: 'none', padding: '11px 18px', borderRadius: '10px', whiteSpace: 'nowrap' }

export default function CardAction({ course, state }) {
  const t = useT()
  if (state === 'owned') {
    return (
      <Link to={`/courses/${course.slug}`} style={{ ...btn, background: '#2C2520', color: '#fff' }}>
        {t('site.courses_page.continue_course')}
      </Link>
    )
  }
  return (
    <Link to={`/courses/${course.slug}`} style={{ ...btn, background: '#D87C2E', color: '#fff' }}>
      {t('site.courses_page.view_course')}
      <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" strokeWidth="2.4"><path d="M5 12h14" /><polyline points="13 6 19 12 13 18" /></svg>
    </Link>
  )
}
