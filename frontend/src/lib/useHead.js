import { useEffect } from 'react'

// Same rules as resources/views/components/layouts/app.blade.php: pad the title to
// 50–60 characters and the description to 120–150 for search engines.
const TITLES = [
  [/^\/$/, 'Home'],
  [/^\/about/, 'About Chogyal Rinpoche'],
  [/^\/project/, 'BIA Projects & Initiatives'],
  [/^\/events/, 'Teachings & Events Calendar'],
  [/^\/support/, 'Support BIA Foundation'],
  [/^\/contact/, 'Contact & Global Bases'],
  [/^\/media$/, 'Media, Videos & Albums'],
  [/^\/blog/, 'Spiritual Blogs & Articles'],
]
const DESCS = [
  [/^\/$/, 'Welcome to the official website of Chogyal Rinpoche. Explore spiritual teachings, public talk events, and compassion-led community programs.'],
  [/^\/about/, 'Learn about Chogyal Rinpoche’s life journey, the East-West legacy, and the humanitarian work of the BIA Foundation and Sertshang Home.'],
  [/^\/project/, 'Discover BIA Foundation’s initiatives including the BIA Institute, Sertshang Home, Bodhisattva School, and Rural Education Support program.'],
  [/^\/events/, 'Join upcoming retreats, seminars, workshops, and meditation teachings with Chogyal Rinpoche. Keep track of global spiritual events.'],
  [/^\/support/, 'Support BIA Foundation’s mission of active compassion through donations, corporate sponsorships, and volunteer opportunities.'],
  [/^\/contact/, 'Get in touch with the team and discover our global bases in Kathmandu, Zurich, and Kalimpong. Send a message to our support hubs.'],
  [/^\/media$/, 'Watch filmed retreats, listen to sacred chants albums, and access audio-visual teachings by Chogyal Rinpoche online.'],
  [/^\/blog/, 'Read inspiring blogs, essays, and spiritual articles on Buddhist philosophy, mind training, and compassion by Chogyal Rinpoche.'],
]

export function buildTitle(title, path) {
  let t = title || (TITLES.find(([re]) => re.test(path)) || [null, 'Spiritual Teachings'])[1]
  if (t.length < 50 && !/Chogyal Rinpoche/i.test(t)) t += ' — Chogyal Rinpoche'
  if (t.length < 50 && !/Wisdom/i.test(t) && !/Compassion/i.test(t)) t += ' — Wisdom & Compassion'
  if (t.length < 50) t += ' in Action'
  if (t.length < 50) t += ' | Official Site'
  if (t.length > 60) t = t.slice(0, 57) + '...'
  return t
}

export function buildDescription(desc, path) {
  let d = desc || (DESCS.find(([re]) => re.test(path)) || [null, 'Discover the spiritual teachings, humanitarian initiatives, and community projects of Chogyal Rinpoche, dedicated to active compassion.'])[1]
  if (d.length < 120) d += ' Discover the official platform to connect, support, and practice active compassion today.'
  if (d.length > 150) d = d.slice(0, 147) + '...'
  return d
}

function meta(name, content) {
  let el = document.querySelector(`meta[name="${name}"]`)
  if (!el) { el = document.createElement('meta'); el.setAttribute('name', name); document.head.appendChild(el) }
  el.setAttribute('content', content)
}

/** Sets <title>, description and canonical, like the Blade layout's $title / $description props. */
export function useHead({ title, description } = {}) {
  useEffect(() => {
    const path = window.location.pathname
    document.title = buildTitle(title, path)
    meta('description', buildDescription(description, path))
    let link = document.querySelector('link[rel="canonical"]')
    if (!link) { link = document.createElement('link'); link.rel = 'canonical'; document.head.appendChild(link) }
    link.href = window.location.origin + path
  }, [title, description])
}
