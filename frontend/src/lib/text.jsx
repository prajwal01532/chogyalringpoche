import { Fragment, useMemo } from 'react'
import { API_URL, backendUrl } from './api'

/**
 * Plain text from an admin Textarea, shown with its line breaks (PHP nl2br(e($text))).
 * React escapes the text, so this is safe for any input.
 */
export function nl2br(text) {
  if (text === null || text === undefined || text === '') return text
  if (Array.isArray(text)) text = text.join('\n')
  const lines = String(text).split(/\r\n|\n\r|\n|\r/)
  if (lines.length === 1) return lines[0]
  return lines.map((line, i) => (
    <Fragment key={i}>{i > 0 && <br />}{line}</Fragment>
  ))
}

// Hosts that only exist on the machine where the content was written (local admin → synced to the live site)
const LOCAL_HOST = /^(localhost|127\.0\.0\.1|0\.0\.0\.0|\[::1\])$/i

/** Address of a file the rich editor stored on the Laravel "public" disk. */
function storageUrl(src, dataId) {
  if (src) {
    try {
      const u = new URL(src, window.location.origin)
      const sameApp = u.origin === window.location.origin || (API_URL && u.origin === new URL(API_URL).origin)
      if (u.pathname.startsWith('/storage/') && (sameApp || LOCAL_HOST.test(u.hostname))) return backendUrl(u.pathname + u.search)
      if (!LOCAL_HOST.test(u.hostname)) return src
    } catch { /* not a URL: fall through */ }
  }
  if (dataId && !/^https?:/i.test(dataId)) return backendUrl('/storage/' + dataId.replace(/^\/+/, ''))
  return src
}

/** Keep runs of spaces the author typed (the editor shows them; plain HTML would collapse them to one). */
function keepSpaces(node) {
  const walker = node.ownerDocument.createTreeWalker(node, NodeFilter.SHOW_TEXT)
  const texts = []
  while (walker.nextNode()) texts.push(walker.currentNode)
  for (const t of texts) {
    const parent = t.parentNode
    if (!parent || parent.closest('pre, code')) continue
    if (/\t| {2}/.test(t.nodeValue)) {
      t.nodeValue = t.nodeValue
        .replace(/\t/g, '\u00a0\u00a0\u00a0\u00a0')
        .replace(/ {2,}/g, (run) => ' ' + '\u00a0'.repeat(run.length - 1))
    }
  }
}

/** Clean up HTML from the admin rich editor (Filament / TipTap) for display on the site. */
export function prepareRichHtml(html) {
  if (!html) return ''
  if (typeof DOMParser === 'undefined') return html
  const doc = new DOMParser().parseFromString(`<body>${html}</body>`, 'text/html')
  const body = doc.body

  // Defensive: content is written by admins, but never run scripts or inline handlers
  body.querySelectorAll('script, style, iframe:not([src*="youtube"]):not([src*="vimeo"]), object, embed').forEach((el) => el.remove())
  body.querySelectorAll('*').forEach((el) => {
    for (const attr of [...el.attributes]) {
      if (/^on/i.test(attr.name) || /^\s*javascript:/i.test(attr.value)) el.removeAttribute(attr.name)
    }
  })

  // Images attached in the editor: point them at the Laravel server that stores them
  body.querySelectorAll('img').forEach((img) => {
    const src = storageUrl(img.getAttribute('src'), img.getAttribute('data-id'))
    if (src) img.setAttribute('src', src)
    if (!img.hasAttribute('alt')) img.setAttribute('alt', '')
    img.setAttribute('loading', 'lazy')
    img.setAttribute('decoding', 'async')
    img.removeAttribute('width')
    img.removeAttribute('height')
  })

  // Attached files / links: storage links to the backend, other sites in a new tab
  body.querySelectorAll('a[href]').forEach((a) => {
    const href = a.getAttribute('href')
    const fixed = storageUrl(href, null)
    if (fixed !== href) a.setAttribute('href', fixed)
    try {
      const u = new URL(a.getAttribute('href'), window.location.origin)
      if (/^https?:$/.test(u.protocol) && u.origin !== window.location.origin) {
        a.setAttribute('target', '_blank')
        a.setAttribute('rel', 'noopener noreferrer')
      }
    } catch { /* mailto:, tel: … */ }
  })

  // Wide tables scroll sideways on phones instead of breaking the layout
  body.querySelectorAll('table').forEach((table) => {
    if (table.parentElement?.classList.contains('rc-table')) return
    const wrap = doc.createElement('div')
    wrap.className = 'rc-table'
    table.replaceWith(wrap)
    wrap.appendChild(table)
  })

  keepSpaces(body)
  return body.innerHTML
}

/**
 * HTML written in the admin rich editor (blog posts, course descriptions…), shown with the same
 * paragraphs, blank lines, bold, headings, lists, alignment, quotes, tables and images as in the editor.
 * Styles: src/styles/rich-content.css
 */
export function RichText({ html, className = '', dropCap = false, as: Tag = 'div', ...rest }) {
  const prepared = useMemo(() => prepareRichHtml(html), [html])
  if (!prepared) return null
  const cls = ['rich-content', dropCap && 'rich-content--dropcap', className].filter(Boolean).join(' ')
  return <Tag className={cls} dangerouslySetInnerHTML={{ __html: prepared }} {...rest} />
}
