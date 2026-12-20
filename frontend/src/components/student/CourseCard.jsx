import { Link } from 'react-router-dom'
import { useT } from '../../lib/i18n'

// student/partials/course-card.blade.php — one owned course on the dashboard: picture, category, progress,
// access left, continue + PDF. `c` is one entry of GET /me/dashboard "active".
export default function CourseCard({ c }) {
  const t = useT()
  const complete = c.total > 0 && c.done === c.total
  return (
    <article className="db-course">
      <Link to={'/courses/' + c.slug} className="db-course-img">
        {c.image_url && (
          <img src={c.image_url} alt="" loading="lazy" />
        )}
        <span className="db-chip">{c.category}</span>
        {complete && (
          <span className="db-done-badge" title={t('site.account.course_complete')}>
            <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" strokeWidth="3" strokeLinecap="round" strokeLinejoin="round"><polyline points="20 6 9 17 4 12" /></svg>
          </span>
        )}
      </Link>
      <div className="db-course-body">
        <h3><Link to={'/courses/' + c.slug}>{c.title}</Link></h3>
        <p className="db-course-meta">
          {c.lessons_count}{c.level && <> · {c.level_label}</>}
        </p>

        <div className="db-bar" role="progressbar" aria-valuenow={c.percent} aria-valuemin="0" aria-valuemax="100">
          <span style={{ width: c.percent + '%' }}></span>
        </div>
        <div className="db-course-progress">
          <span>{t('site.account.lessons_done', { done: c.done, total: c.total })}</span>
          <strong>{c.percent}%</strong>
        </div>
        <p className="db-course-sub">
          {complete
            ? t('site.account.course_complete')
            : (c.time_left ? t('site.account.time_left', { time: c.time_left }) : null)}
        </p>
        <p className={'db-course-access ' + (c.days_left !== null && c.days_left <= 7 ? 'is-warn' : '')}>
          <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" strokeWidth="2"><circle cx="12" cy="12" r="10" /><polyline points="12 6 12 12 16 14" /></svg>
          {' '}
          {c.lifetime
            ? t('site.account.access_lifetime')
            : <>{c.access_days_left}{' '}({c.access_until})</>}
        </p>
      </div>
      <div className="db-course-actions">
        <Link to={'/courses/' + c.slug + '#lessons'} className="db-btn db-btn-primary">
          <svg viewBox="0 0 24 24" width="14" height="14" fill="currentColor"><polygon points="6 4 20 12 6 20 6 4" /></svg>
          {' '}
          {c.done > 0 ? t('site.account.continue') : t('site.courses_page.start_watching')}
        </Link>
        {c.has_workbook && (
          <a href={c.workbook_url} className="db-btn db-btn-ghost" title={t('site.account.workbook_short')}>
            <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" strokeWidth="2.2" strokeLinecap="round"><path d="M12 3v12" /><polyline points="7 10 12 15 17 10" /><path d="M5 21h14" /></svg>
            <span>PDF</span>
          </a>
        )}
      </div>
    </article>
  )
}
