// partials/site-push.blade.php: the new-message sound + phone/computer notifications (Web Push, public/sw.js).
//   siteSound.play(loud)   a short two-note "pop"
//   sitePush.state()       'unsupported' | 'insecure' | 'denied' | 'default' | 'granted'
//   sitePush.enable()      asks permission, then registers this browser for Web Push
//   sitePush.show(...)     a system notification from an open (hidden) tab, when push is not set up
// The service worker asks the API what is new with the user's token: postToken() hands it over.
import { api, API_URL, getLocale, getToken } from '../../lib/api'

// ---- sound ------------------------------------------------------------------------------------------
// Built once as a small WAV and played with a plain <audio>: that is what browsers allow most readily.
// They still keep a page silent until the person has clicked, tapped or typed on the site once.
// A gentle two-note chime (soft attack, slow fade). A sound file saved as public/sounds/new-message.mp3
// on the backend is used instead when it exists (setSoundUrl, from GET /chat/config).
const wav = (() => {
  const rate = 44100, len = Math.floor(rate * 1.1), data = new Float32Array(len);
  [[880, 0, 0.9], [1318.5, 0.14, 0.95]].forEach(([f, at, dur]) => {
    const s0 = Math.floor(at * rate), n = Math.floor(dur * rate)
    for (let i = 0; i < n && s0 + i < len; i++) {
      const t = i / rate
      const env = Math.min(1, t / 0.012) * Math.exp(-t * 5.5)          // soft start, long gentle fade
      const tone = Math.sin(2 * Math.PI * f * t)
        + 0.18 * Math.sin(2 * Math.PI * f * 2 * t) * Math.exp(-t * 14) // a touch of "glass" that fades fast
        + 0.06 * Math.sin(2 * Math.PI * f * 3 * t) * Math.exp(-t * 20)
      data[s0 + i] += tone * env * 0.32
    }
  })
  const pcm = Int16Array.from(data, v => Math.max(-32767, Math.min(32767, v * 32767)))
  const buf = new ArrayBuffer(44 + len * 2), dv = new DataView(buf)
  const str = (o, s) => [...s].forEach((c, i) => dv.setUint8(o + i, c.charCodeAt(0)))
  str(0, 'RIFF'); dv.setUint32(4, 36 + len * 2, true); str(8, 'WAVEfmt ')
  dv.setUint32(16, 16, true); dv.setUint16(20, 1, true); dv.setUint16(22, 1, true)
  dv.setUint32(24, rate, true); dv.setUint32(28, rate * 2, true); dv.setUint16(32, 2, true); dv.setUint16(34, 16, true)
  str(36, 'data'); dv.setUint32(40, len * 2, true)
  new Int16Array(buf, 44).set(pcm)
  return URL.createObjectURL(new Blob([buf], { type: 'audio/wav' }))
})()
const player = new Audio(wav)
player.addEventListener('error', () => { if (player.src !== wav) player.src = wav }) // file missing or unplayable
player.preload = 'auto'
let unlocked = false
const unlock = () => {
  if (unlocked) return
  // iOS/Safari: an element that has played once (even muted) may play later without a tap
  player.muted = true
  const p = player.play()
  const done = () => { player.pause(); player.currentTime = 0; player.muted = false }
  if (p && p.then) p.then(() => { unlocked = true; done() }).catch(done); else { unlocked = true; done() }
};
['pointerdown', 'keydown', 'touchend'].forEach(ev => window.addEventListener(ev, unlock, { capture: true, passive: true }))

let soundUrlSet = false
export function setSoundUrl(url) {
  if (!url || soundUrlSet) return
  soundUrlSet = true
  player.src = url
}

export const siteSound = {
  play(loud = true) {
    try {
      player.pause()
      player.currentTime = 0
      player.muted = false
      player.volume = loud ? 0.8 : 0.45
      const p = player.play()
      if (p && p.catch) p.catch(() => {})
    } catch { /* ignore */ }
  },
  get ready() { return unlocked },
}

// ---- notifications ----------------------------------------------------------------------------------
export const supported = typeof navigator !== 'undefined' && 'serviceWorker' in navigator && 'PushManager' in window && 'Notification' in window
const b64 = (s) => { const p = '='.repeat((4 - s.length % 4) % 4), raw = atob((s + p).replace(/-/g, '+').replace(/_/g, '/')); return Uint8Array.from(raw, c => c.charCodeAt(0)) }
let reg = null
let vapidKey = null
export function setVapidKey(key) { if (key) vapidKey = key }

/** Gives the service worker the signed-in user's token (and the API address + language), for /push/inbox. */
export async function postToken(r = null) {
  try {
    const target = r || (await navigator.serviceWorker.getRegistration('/'))
    const sw = target && (target.active || target.waiting || target.installing)
    if (sw) sw.postMessage({ type: 'token', token: getToken(), api: API_URL, locale: getLocale() })
  } catch { /* ignore */ }
}

export const registration = async () => {
  if (reg) return reg
  reg = await navigator.serviceWorker.register('/sw.js')
  postToken(reg)
  navigator.serviceWorker.ready.then((r) => postToken(r)).catch(() => {})
  return reg
}

const subscribe = async () => {
  if (!vapidKey) throw new Error('no key')
  const r = await registration()
  let sub = await r.pushManager.getSubscription()
  if (!sub) sub = await r.pushManager.subscribe({ userVisibleOnly: true, applicationServerKey: b64(vapidKey) })
  await api.post('/push/subscribe', sub.toJSON())
  localStorage.setItem('sitePushOn', '1')
  return true
}

export const sitePush = {
  state() {
    if (!window.isSecureContext) return 'insecure'
    if (!supported) return 'unsupported'
    return Notification.permission // default | granted | denied
  },
  get on() { return this.state() === 'granted' && localStorage.getItem('sitePushOn') === '1' },
  async enable() {
    if (this.state() === 'insecure' || this.state() === 'unsupported') return this.state()
    const answer = await Notification.requestPermission()
    if (answer !== 'granted') return answer
    // The browser's push service sometimes fails the very first time: try again once
    try { await subscribe() } catch {
      await new Promise(r => setTimeout(r, 1500))
      try { await subscribe() } catch (e2) { console.warn('Notifications: could not subscribe: ' + (e2 && e2.message || e2)); localStorage.removeItem('sitePushOn') }
    }
    window.dispatchEvent(new CustomEvent('site-push-changed'))
    return 'granted'
  },
  // A notification from this (hidden) tab — for browsers where push could not be set up
  async show(title, body, url, tag) {
    if (this.state() !== 'granted' || this.on) return
    try {
      const r = await registration()
      await r.showNotification(title, { body, icon: '/images/notification-icon.png', tag, renotify: true, data: { url } })
    } catch {
      try { const n = new Notification(title, { body, icon: '/images/notification-icon.png', tag }); n.onclick = () => { window.focus(); location.href = url } } catch { /* ignore */ }
    }
  },
}

/**
 * Once per visit (per signed-in user): keep this browser registered when notifications are already allowed.
 * `who` is like the Blade 's{student}a{admin}' key.
 */
export function syncPush(who) {
  if (!(supported && window.isSecureContext)) return
  if (Notification.permission === 'granted' && sessionStorage.getItem('sitePushSynced') !== who) {
    subscribe().then(() => sessionStorage.setItem('sitePushSynced', who)).catch(() => localStorage.removeItem('sitePushOn'))
  } else if (Notification.permission !== 'granted') {
    localStorage.removeItem('sitePushOn')
  } else {
    // Already synced this visit: still hand the service worker the current token
    postToken()
  }
}
