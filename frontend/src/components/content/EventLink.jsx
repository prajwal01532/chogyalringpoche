import { Link } from 'react-router-dom'

/** An event's link: the admin's own link (any URL) or the /events/{slug} page. */
export default function EventLink({ to, children, ...rest }) {
  if (/^([a-z][a-z0-9+.-]*:|\/\/|#)/i.test(to || '')) return <a href={to} {...rest}>{children}</a>
  return <Link to={to} {...rest}>{children}</Link>
}
