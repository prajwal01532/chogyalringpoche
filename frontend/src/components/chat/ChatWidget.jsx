import { useCallback, useEffect, useLayoutEffect, useMemo, useRef, useState } from 'react'
import { useLocation, useNavigate } from 'react-router-dom'
import { api, ApiError, API_URL, getToken } from '../../lib/api'
import { useLocale, useT } from '../../lib/i18n'
import { useAuth } from '../../lib/auth'
import { useSite } from '../../lib/site'
import VoicePlayer from './VoicePlayer'
import { fmt, micProblem, voiceRecorder, VOICE_CSS } from './voice'
import { setSoundUrl, setVapidKey, siteSound, sitePush, supported as pushSupported, syncPush, postToken } from './push'

// student/partials/chat.blade.php — Chat with Chogyal Rinpoche: a Messenger-style box fixed at the bottom right.
// Messages come from StudentChatController (GET/POST /api/v1/chat …) as JSON; times are shown in the reader's
// own time zone. Any element can open it with:  window.dispatchEvent(new CustomEvent('open-chat'))

// The values the Blade partial embeds (App\Models\ChatMessage constants); GET /api/v1/chat/config confirms them
const DEFAULT_CFG = {
  reactions: ['👍', '❤️', '😂', '😮', '😢', '🙏'],
  max_file_kb: 25600,
  file_types: ['jpg', 'jpeg', 'png', 'gif', 'webp', 'heic', 'mp4', 'mov', 'webm', 'm4v', 'pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'txt', 'csv', 'zip', 'mp3', 'mpga', 'm4a', 'wav', 'ogg', 'oga', 'opus', 'weba', 'aac', 'adts'],
  voice_max: 300,
  max_length: 2000,
  rinpoche_name: 'Chogyal Rinpoche',
}
const RINPOCHE_AVATAR = '/images/chogyal-rinpoche-avatar.jpg'
const NOTIFY_URL = '/my-courses#messages'

const DAY = 86400000, GROUP_GAP = 10 * 60 * 1000
const dayStart = (d) => new Date(d.getFullYear(), d.getMonth(), d.getDate()).getTime()

/** useState whose latest value can also be read right away (like Alpine's `this.x`) from async code */
function useLive(initial) {
  const [value, setValue] = useState(initial)
  const ref = useRef(value)
  const set = useCallback((x) => {
    const next = typeof x === 'function' ? x(ref.current) : x
    ref.current = next
    setValue(next)
  }, [])
  return [value, set, ref]
}

/** Alpine x-transition with enter/leave classes: 'from' → 'active' → 'done'; 'leaving' → 'leave' → gone */
function usePresence(show, ms) {
  const [stage, setStage] = useState(show ? 'done' : 'gone')
  useEffect(() => {
    let r1, r2, tm
    if (show) {
      setStage((s) => (s === 'done' ? s : 'from'))
      r1 = requestAnimationFrame(() => { r2 = requestAnimationFrame(() => {
        setStage((s) => (s === 'done' ? s : 'active'))
        tm = setTimeout(() => setStage('done'), ms)
      }) })
    } else {
      setStage((s) => (s === 'gone' ? s : 'leaving'))
      r1 = requestAnimationFrame(() => { r2 = requestAnimationFrame(() => {
        setStage((s) => (s === 'gone' ? s : 'leave'))
        tm = setTimeout(() => setStage('gone'), ms)
      }) })
    }
    return () => { cancelAnimationFrame(r1); cancelAnimationFrame(r2); clearTimeout(tm) }
  }, [show, ms])
  // shown / hidden in the same render as the change (so refs exist right away)
  if (show && (stage === 'gone' || stage === 'leaving' || stage === 'leave')) return 'from'
  if (!show && (stage === 'done' || stage === 'active' || stage === 'from')) return 'leaving'
  return stage
}
/** class names for an x-transition:enter="T" x-transition:enter-start="F" x-transition:leave="T" x-transition:leave-end="F" */
const trCls = (stage, T, F) => (stage === 'from' || stage === 'leave' ? ' ' + T + ' ' + F : (stage === 'active' || stage === 'leaving' ? ' ' + T : ''))
/** inline style for x-transition.opacity.duration.Nms */
const trFade = (stage, ms) => (stage === 'done' ? undefined : { transitionProperty: 'opacity', transitionDuration: ms + 'ms', opacity: stage === 'from' || stage === 'leave' ? 0 : 1 })

// Web links in a message become clickable; everything else stays plain text
function linkify(text) {
  const esc = (s) => s.replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]))
  const re = /\b(?:https?:\/\/|www\.)[^\s<>"']+/gi
  let out = '', pos = 0, m
  text = text || ''
  while ((m = re.exec(text))) {
    let url = m[0].replace(/[.,;:!?)\]}'"]+$/, '')
    out += esc(text.slice(pos, m.index))
    const href = /^https?:\/\//i.test(url) ? url : 'https://' + url
    out += '<a href="' + esc(href) + '" target="_blank" rel="noopener noreferrer nofollow" class="chat-link">' + esc(url) + '</a>'
    pos = m.index + url.length; re.lastIndex = pos
  }
  return out + esc(text.slice(pos))
}
const humanSize = (b) => (b >= 1048576 ? (b / 1048576).toFixed(1) + ' MB' : (b >= 1024 ? Math.round(b / 1024) + ' KB' : b + ' B'))
const real = (m) => typeof m.id === 'number' && !m.pending && !m.failed
const hasText = (m) => m.unsent || !m.file || !!(m.body && m.body.trim()) || !!m.parts
const copyText = (m) => {
  if (!m || m.unsent) return ''
  return m.parts ? [m.parts.greeting, m.parts.subject, m.parts.text].filter(Boolean).join('\n\n') : (m.body || '')
}

export default function ChatWidget() {
  const t = useT()
  const { locale } = useLocale()
  const { student } = useAuth()
  const { vapidKey } = useSite()
  const location = useLocation()
  const navigate = useNavigate()
  const cfgLocale = locale === 'zh' ? 'zh-CN' : 'en-US'

  const [cfg, setCfg] = useState(DEFAULT_CFG)
  const NAME = cfg.rinpoche_name
  const maxLength = cfg.max_length

  const [open, setOpen, openR] = useLive(false)
  const [loading, setLoading] = useState(true)
  const [loaded, setLoaded, loadedR] = useLive(false)
  const [messages, setMsgs, msgsR] = useLive([])
  const [draft, setDraft, draftR] = useLive('')
  const [unread, setUnread, unreadR] = useLive(student?.unread || 0)
  const [theyTyping, setTheyTyping] = useState(false)
  const [preview, setPreview] = useState(null)
  const [bump, setBump] = useState(false)
  const [hello, setHello] = useState('')
  const [replyTo, setReplyTo, replyToR] = useLive(null)
  const [active, setActive] = useState(null)
  const [pop, setPop, popR] = useLive(null)
  const [dialog, setDialog, dialogR] = useLive(null)
  const [files, setFiles, filesR] = useLive([])
  const [fileError, setFileError] = useState('')
  const [recording, setRecording, recordingR] = useLive(false)
  const [recSecs, setRecSecs] = useState(0)
  const [pushState, setPushState] = useState(() => sitePush.state())
  const [pushLater, setPushLater] = useState(() => localStorage.getItem('chatNotifyLater') === '1')
  const [soundOn, setSoundOn] = useState(() => localStorage.getItem('chatSound') !== 'off')
  const soundOnR = useRef(soundOn); soundOnR.current = soundOn

  const lastIdR = useRef(0)
  const cursorR = useRef(null)
  const clearedR = useRef(null)
  const timerR = useRef(null)
  const tempIdR = useRef(0)
  const lastPingR = useRef(0)
  const previewTimerR = useRef(null)
  const recorderR = useRef(null)
  const aliveR = useRef(true)
  const popAnchorR = useRef(null)

  const winRef = useRef(null)
  const bodyRef = useRef(null)
  const inputRef = useRef(null)
  const fileRef = useRef(null)
  const popRef = useRef(null)

  const accept = cfg.file_types.map((e) => '.' + e).join(',')
  const tr = (k) => t('site.chat.' + k)

  // Every function below is rebuilt on each render; timers and listeners call the latest one through F
  const F = useRef({}).current

  const focusInput = () => setTimeout(() => inputRef.current && inputRef.current.focus(), 0)

  // ---- loading -------------------------------------------------------------
  const userMessage = (e) => {
    if (!(e instanceof ApiError)) return ''
    if (e.status === 413) return tr('file_too_big')
    const errs = e.data && e.data.errors
    return (errs && Object.values(errs)[0] && Object.values(errs)[0][0]) || (e.data && e.data.message) || ''
  }

  F.scrollDown = () => setTimeout(() => { const b = bodyRef.current; if (b) b.scrollTop = b.scrollHeight }, 0)

  F.load = async (quiet = false) => {
    if (!quiet) setLoading(true)
    try {
      const data = await api.get('/chat')
      setMsgs(data.messages)
      cursorR.current = data.cursor
      clearedR.current = data.cleared || null
      setUnread(data.unread)
      lastIdR.current = data.messages.length ? data.messages[data.messages.length - 1].id : 0
      setLoaded(true)
    } catch { /* ignore */ } finally { setLoading(false) }
    F.scrollDown()
  }

  F.poll = async () => {
    if (!loadedR.current) { await F.load(!openR.current); return }
    try {
      const data = await api.get('/chat', { params: { after: lastIdR.current, since: cursorR.current || undefined } })
      if (!aliveR.current) return
      // Rinpoche's team cleared this chat: start fresh, like a new conversation
      if ((data.cleared || null) !== clearedR.current) {
        setReplyTo(null); setPop(null); setDialog(null); setActive(null)
        F.closePreview()
        await F.load(true)
        return
      }
      cursorR.current = data.cursor
      // Older messages that changed elsewhere: a reaction, an unsend, a removal, "Seen"
      let list = msgsR.current
      ;(data.changed || []).forEach((c) => {
        const i = list.findIndex((m) => m.id === c.id)
        if (i === -1) return
        list = [...list]
        if (c.removed) list.splice(i, 1)
        else list.splice(i, 1, c)
      })
      const known = new Set(list.map((m) => m.id))
      const fresh = data.messages.filter((m) => !known.has(m.id))
      if (fresh.length) list = [...list, ...fresh]
      if (list !== msgsR.current) setMsgs(list)
      if (fresh.length) {
        lastIdR.current = fresh[fresh.length - 1].id
        F.scrollDown()
        const incoming = fresh.filter((m) => !m.mine)
        if (incoming.length) F.notify(incoming[incoming.length - 1]) // sound every time; pop-up when closed
      }
      setUnread(data.unread)
      setTheyTyping(!!data.typing)
      if (openR.current && unreadR.current) F.markRead()
    } catch { /* ignore */ }
  }

  F.schedule = () => {
    clearTimeout(timerR.current)
    if (!aliveR.current) return
    timerR.current = setTimeout(async () => { await F.poll(); F.schedule() }, document.hidden ? 15000 : (openR.current ? 1500 : 4000))
  }

  // ---- open / close ----------------------------------------------------------
  F.show = async () => {
    setOpen(true)
    F.closePreview()
    if (!loadedR.current) await F.load(); else F.scrollDown()
    F.markRead()
    F.schedule()
    focusInput()
  }
  F.hide = () => { setOpen(false); F.stopTyping(); F.cancelVoice(); F.schedule() }

  // ---- new message from Rinpoche: Messenger-style pop-up + sound ----------------------
  F.notify = (m) => {
    if (!openR.current) {
      setPreview({ body: m.unsent ? tr('they_unsent') : F.snippet(m) })
      clearTimeout(previewTimerR.current)
      previewTimerR.current = setTimeout(() => F.closePreview(), 9000)
    }
    if (soundOnR.current) siteSound.play(!openR.current || document.hidden)
    // Tab in the background and no push set up: a system notification from here
    if (document.hidden) sitePush.show(tr('notify_title'), m.unsent ? tr('they_unsent') : F.snippet(m), NOTIFY_URL, 'chat-user')
  }
  F.closePreview = () => { setPreview(null); clearTimeout(previewTimerR.current) }

  // ---- typing indicator (Rinpoche's team sees "Typing…") -------------------------------
  F.typingPing = (value) => {
    if (!value.trim()) return F.stopTyping()
    if (Date.now() - lastPingR.current < 2500) return
    lastPingR.current = Date.now()
    api.post('/chat/typing', { typing: true }).catch(() => {})
  }
  F.stopTyping = (leaving = false) => {
    if (!lastPingR.current) return
    lastPingR.current = 0
    if (leaving) {
      // sendBeacon cannot carry the token: a keepalive fetch outlives the page the same way
      const token = getToken()
      try {
        fetch(API_URL + '/api/v1/chat/typing', {
          method: 'POST', keepalive: true,
          headers: { Accept: 'application/json', 'Content-Type': 'application/json', ...(token ? { Authorization: 'Bearer ' + token } : {}) },
          body: JSON.stringify({ typing: false }),
        }).catch(() => {})
      } catch { /* ignore */ }
    } else api.post('/chat/typing', { typing: false }).catch(() => {})
  }
  F.markRead = async () => {
    if (!unreadR.current) return
    setUnread(0)
    try { await api.post('/chat/read') } catch { /* ignore */ }
  }

  // ---- sending --------------------------------------------------------------
  const updateMsg = (id, patch) => setMsgs((list) => list.map((m) => (m.id === id ? { ...m, ...patch } : m)))

  // Text, files, or both: each file goes as its own message (the text rides along with the first one)
  F.send = async (retry = null) => {
    if (retry) return F.deliver(retry.id)
    const text = draftR.current.trim()
    const picked = filesR.current
    if ((!text && !picked.length) || text.length > maxLength) return
    setFiles([])
    const r = replyToR.current
    setReplyTo(null); setFileError('')
    setDraft('')
    lastPingR.current = 0 // sending clears "Typing…" on the server
    setTimeout(() => F.resize(), 0)
    const items = picked.length
      ? picked.map((f, i) => ({ body: i === 0 ? text : '', upload: f.file, file: { kind: f.kind, name: f.name, size: f.size, url: f.url } }))
      : [{ body: text }]
    const temps = items.map((it, i) => ({
      id: 'tmp' + (++tempIdR.current), mine: true, body: it.body, file: it.file || null, upload: it.upload || null,
      at: new Date().toISOString(), read: false, pending: true,
      replyToId: i === 0 && r ? r.id : null, reply: i === 0 && r ? { id: r.id, mine: r.mine, unsent: false, text: F.snippet(r) } : null,
    }))
    setMsgs((list) => [...list, ...temps])
    F.scrollDown()
    for (const temp of temps) await F.deliver(temp.id) // one after another, so they keep their order
  }
  F.deliver = async (id) => {
    updateMsg(id, { pending: true, failed: false, error: '' })
    const temp = msgsR.current.find((m) => m.id === id)
    if (!temp) return
    try {
      let body
      if (temp.upload) {
        const fd = new FormData()
        fd.append('body', temp.body || '')
        fd.append('file', temp.upload)
        if (temp.voice) { fd.append('voice', '1'); fd.append('duration', String(temp.duration || 0)) }
        if (temp.replyToId) fd.append('reply_to', temp.replyToId)
        body = fd
      } else {
        body = { body: temp.body, reply_to: temp.replyToId || null }
      }
      const data = await api.post('/chat', body)
      setMsgs((list) => {
        const i = list.findIndex((m) => m.id === id)
        if (i === -1) return list
        const next = [...list]
        // a poll may already have brought it in
        if (list.some((m) => m.id === data.message.id)) next.splice(i, 1)
        else next.splice(i, 1, data.message)
        return next
      })
      lastIdR.current = Math.max(lastIdR.current, data.message.id)
    } catch (e) {
      updateMsg(id, { pending: false, failed: true, error: userMessage(e) })
    }
  }

  // ---- files: paperclip, paste --------------------------------------------------
  F.addFiles = (list) => {
    setFileError('')
    const next = [...filesR.current]
    ;[...(list || [])].forEach((file) => {
      const ext = (file.name.split('.').pop() || '').toLowerCase()
      if (!cfg.file_types.includes(ext)) { setFileError(tr('file_type') + ' (' + file.name + ')'); return }
      if (file.size > cfg.max_file_kb * 1024) { setFileError(tr('file_too_big')); return }
      if (next.length >= 10) return
      const kind = /^image\/(jpeg|png|gif|webp)$/.test(file.type) ? 'image'
        : (/^audio\//.test(file.type) ? 'audio' : (/^video\/(mp4|webm|quicktime)$/.test(file.type) ? 'video' : 'file'))
      next.push({ file, name: file.name, size: humanSize(file.size), kind, url: URL.createObjectURL(file) })
    })
    setFiles(next)
    focusInput()
  }
  const removeFile = (i) => {
    const list = [...filesR.current]
    const f = list.splice(i, 1)[0]
    setFiles(list)
    if (f) URL.revokeObjectURL(f.url)
  }
  const paste = (e) => {
    const list = [...(e.clipboardData ? e.clipboardData.files : [])]
    if (list.length) { e.preventDefault(); F.addFiles(list) }
  }
  const settle = () => { const b = bodyRef.current; if (b && b.scrollHeight - b.scrollTop - b.clientHeight < 400) b.scrollTop = b.scrollHeight }
  const fileLabel = (f) => ({ image: '📷 ' + tr('photo'), video: '🎬 ' + tr('video'), voice: '🎤 ' + tr('voice_message'), audio: '🎵 ' + f.name })[f.kind] || '📎 ' + f.name

  // ---- voice messages: tap the mic, talk, send (or ✕ to throw it away) -----------
  F.startVoice = async () => {
    setFileError('')
    const rec = voiceRecorder()
    const why = (p) => { const k = 'site.chat.mic_' + p; const v = t(k); return v !== k ? v : tr('mic_denied') }
    const before = micProblem(null)
    if (before) { setFileError(why(before)); return }
    try {
      await rec.start((s) => { setRecSecs(s); if (s >= cfg.voice_max) F.sendVoice() })
    } catch (e) { rec.cancel(); setFileError(why(micProblem(e))); return }
    recorderR.current = rec
    setRecording(true)
    setRecSecs(0)
  }
  F.cancelVoice = () => {
    if (recorderR.current) recorderR.current.cancel()
    recorderR.current = null; setRecording(false); setRecSecs(0)
  }
  F.sendVoice = async () => {
    if (!recordingR.current || !recorderR.current) return
    setRecording(false)
    const rec = recorderR.current; recorderR.current = null
    const r = await rec.stop()
    setRecSecs(0)
    if (!r || !r.file.size) return
    const r2 = replyToR.current; setReplyTo(null)
    const temp = {
      id: 'tmp' + (++tempIdR.current), mine: true, body: '', at: new Date().toISOString(), read: false, pending: true,
      file: { kind: 'voice', name: r.file.name, size: humanSize(r.file.size), url: URL.createObjectURL(r.file), duration: r.duration },
      upload: r.file, voice: true, duration: r.duration,
      replyToId: r2 ? r2.id : null, reply: r2 ? { id: r2.id, mine: r2.mine, unsent: false, text: F.snippet(r2) } : null,
    }
    setMsgs((list) => [...list, temp])
    F.scrollDown()
    await F.deliver(temp.id)
  }

  // ---- reply, react, remove for you, unsend for everyone ----------------------------
  F.snippet = (m) => {
    const text = (m.parts ? m.parts.subject : m.body) || ''
    if (!text.trim() && m.file) return fileLabel(m.file)
    const flat = text.replace(/\s+/g, ' ').trim()
    return flat.length > 110 ? flat.slice(0, 109) + '…' : flat
  }
  F.closeTools = () => { setActive(null); setPop(null) }
  const toggleActive = (m) => {
    if (!real(m)) return
    const same = active === m.id
    F.closeTools()
    if (!same) setActive(m.id)
  }
  // Messenger-style pop-ups (emoji bar, "More" menu): they float above the chat (position: fixed),
  // above the message or below it when there is no room, and always stay inside the chat window.
  const openPop = (type, m, anchor) => {
    if (!real(m)) return
    if (pop && pop.type === type && pop.id === m.id) return F.closeTools()
    setActive(m.id)
    popAnchorR.current = anchor
    setPop({ type, id: m.id, x: -9999, y: -9999, ready: false })
  }
  F.placePop = (anchor) => {
    const p = popRef.current, win = winRef.current
    if (!popR.current || !p || !win || !anchor || !anchor.isConnected) return F.closeTools()
    const r = anchor.getBoundingClientRect(), box = win.getBoundingClientRect(), body = bodyRef.current.getBoundingClientRect()
    const w = p.offsetWidth, h = p.offsetHeight, gap = 6
    const minTop = body.top + 4, maxBottom = box.bottom - 8
    let top = r.top - h - gap                                    // above the message, like Messenger
    if (top < minTop) top = r.bottom + gap                       // no room above: below it
    if (top + h > maxBottom) top = Math.max(minTop, maxBottom - h) // still keep it inside the window
    let left = r.left + r.width / 2 - w / 2
    left = Math.max(box.left + 8, Math.min(left, box.right - w - 8))
    setPop({ ...popR.current, x: Math.round(left), y: Math.round(top), ready: true })
  }
  useLayoutEffect(() => {
    if (!pop || pop.ready) return
    const raf = requestAnimationFrame(() => F.placePop(popAnchorR.current))
    return () => cancelAnimationFrame(raf)
  }, [pop, F])
  const popMsg = () => (pop ? messages.find((m) => m.id === pop.id) : null)
  const myReaction = (e) => { const m = popMsg(); return !!(m && m.reactions && m.reactions.mine === e) }
  const copy = async (m) => {
    F.closeTools()
    try { await navigator.clipboard.writeText(copyText(m)) } catch { /* ignore */ }
  }
  // "Remove" asks first, like Messenger: unsend for everyone (own messages) or remove for you
  const askRemove = (m) => {
    F.closeTools()
    if (!m) return
    setDialog({ msg: m, choice: m.mine && !m.unsent ? 'unsend' : 'remove' })
  }
  const confirmRemove = () => {
    const d = dialogR.current; setDialog(null)
    if (!d) return
    d.choice === 'unsend' ? unsend(d.msg) : removeForMe(d.msg)
  }
  F.escape = () => {
    if (dialogR.current) setDialog(null)
    else if (recordingR.current) F.cancelVoice()
    else if (popR.current) F.closeTools()
    else if (openR.current) F.hide()
  }
  const startReply = (m) => {
    F.closeTools()
    setReplyTo(m)
    focusInput()
  }
  const replace = (updated) => setMsgs((list) => {
    const i = list.findIndex((m) => m.id === updated.id)
    if (i === -1) return list
    const next = [...list]; next.splice(i, 1, updated); return next
  })
  const react = async (m, emoji) => {
    F.closeTools()
    if (!m) return
    const before = m.reactions
    const mine = m.reactions && m.reactions.mine === emoji ? null : emoji
    const next = { ...(m.reactions || {}) }
    if (mine) next.mine = mine; else delete next.mine
    replace({ ...m, reactions: Object.keys(next).length ? next : null })
    try {
      const data = await api.post('/chat/' + m.id + '/react', { emoji })
      replace(data.message)
    } catch { replace({ ...m, reactions: before }) }
  }
  const removeForMe = async (m) => {
    F.closeTools()
    if (replyToR.current && replyToR.current.id === m.id) setReplyTo(null)
    setMsgs((list) => list.filter((x) => x.id !== m.id))
    try { await api.post('/chat/' + m.id + '/remove') } catch { F.load(true) }
  }
  const unsend = async (m) => {
    F.closeTools()
    if (replyToR.current && replyToR.current.id === m.id) setReplyTo(null)
    replace({ ...m, unsent: true, body: '', parts: null, file: null, reply: null, reactions: null })
    try { const data = await api.post('/chat/' + m.id + '/unsend'); replace(data.message) } catch { replace(m) }
  }
  const quoteLabel = (m) => {
    if (m.mine) return m.reply.mine ? tr('you_replied_self') : tr('you_replied')
    return m.reply.mine ? tr('they_replied') : tr('they_replied_self')
  }
  const jumpTo = (id) => {
    const el = document.getElementById('rcm-' + id); if (!el) return
    el.scrollIntoView({ behavior: 'smooth', block: 'center' })
    el.classList.remove('is-flash'); void el.offsetWidth; el.classList.add('is-flash')
  }
  const keydown = (e) => {
    if (e.key === 'Escape' && replyToR.current) { e.stopPropagation(); setReplyTo(null); return }
    if (e.key === 'Enter' && !e.shiftKey && !e.nativeEvent.isComposing) { e.preventDefault(); F.send() }
  }
  F.resize = () => {
    const el = inputRef.current; if (!el) return
    el.style.height = 'auto'
    el.style.height = Math.min(el.scrollHeight, 120) + 'px'
  }

  // ---- "turn on notifications" (phone/computer notifications, even when the site is closed) --------
  const askPush = pushState === 'default' && !pushLater
  const enablePush = async () => { setPushState(await sitePush.enable()) }
  const pushNotNow = () => { setPushLater(true); localStorage.setItem('chatNotifyLater', '1') }
  const toggleSound = () => {
    const on = !soundOn
    setSoundOn(on)
    localStorage.setItem('chatSound', on ? 'on' : 'off')
    if (on) siteSound.play(false) // a sample, so they know what it sounds like
  }

  // ---- display ------------------------------------------------------------------
  const dayLabel = (d) => {
    const diff = Math.round((dayStart(new Date()) - dayStart(d)) / DAY)
    if (diff === 0) return tr('today')
    if (diff === 1) return tr('yesterday')
    if (diff > 1 && diff < 7) return d.toLocaleDateString(cfgLocale, { weekday: 'long' })
    return d.toLocaleDateString(cfgLocale, { weekday: 'short', month: 'short', day: 'numeric', year: d.getFullYear() === new Date().getFullYear() ? undefined : 'numeric' })
  }
  const time = (d) => d.toLocaleTimeString(cfgLocale, { hour: 'numeric', minute: '2-digit' })
  const full = (d) => d.toLocaleString(cfgLocale, { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric', hour: 'numeric', minute: '2-digit' })
  const status = (m) => {
    if (m.failed) return tr('failed')
    if (m.pending) return tr('sending')
    return m.read ? tr('seen') : tr('sent')
  }
  // Rows for the list: a day separator before the first message of each day, then the messages,
  // grouped like Messenger (same sender, less than 10 minutes apart).
  const rows = useMemo(() => {
    const out = []; let prev = null
    const lastMine = [...messages].reverse().find((m) => m.mine)
    messages.forEach((m, i) => {
      const d = new Date(m.at), next = messages[i + 1]
      const newDay = !prev || dayStart(new Date(prev.at)) !== dayStart(d)
      if (newDay) out.push({ key: 'd' + m.id, sep: true, label: dayLabel(d) })
      const startsGroup = newDay || prev.mine !== m.mine || d - new Date(prev.at) > GROUP_GAP
      const endsGroup = !next || next.mine !== m.mine || new Date(next.at) - d > GROUP_GAP
        || dayStart(new Date(next.at)) !== dayStart(d)
      out.push({ key: 'm' + m.id, msg: m, startsGroup, endsGroup, isLastMine: m === lastMine, time: time(d), full: full(d) })
      prev = m
    })
    return out
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, [messages, cfgLocale, t])

  // ---- init -------------------------------------------------------------------------
  useEffect(() => {
    aliveR.current = true
    F.load(true).then(() => F.schedule())
    const onOpen = () => F.show()
    const onVisible = () => { if (!document.hidden) { F.poll(); F.schedule() } }
    const onHide = () => F.stopTyping(true)
    const onPush = () => setPushState(sitePush.state())
    const onKey = (e) => { if (e.key === 'Escape') F.escape() }
    const onResize = () => { if (popR.current) F.closeTools() }
    window.addEventListener('open-chat', onOpen)
    document.addEventListener('visibilitychange', onVisible)
    window.addEventListener('pagehide', onHide)
    window.addEventListener('site-push-changed', onPush)
    window.addEventListener('keydown', onKey)
    window.addEventListener('resize', onResize)
    // A click on a notification while this tab is open: open the chat here
    const onSw = (e) => {
      if (e.data && e.data.type === 'open-chat') {
        if (e.data.url && e.data.url.split('#')[0] !== window.location.href.split('#')[0]) {
          const u = new URL(e.data.url, window.location.origin)
          if (u.origin === window.location.origin) navigate(u.pathname + u.search + u.hash)
          else window.location.href = e.data.url
          return
        }
        window.dispatchEvent(new CustomEvent('open-chat'))
      }
    }
    const swOk = pushSupported && window.isSecureContext
    if (swOk) navigator.serviceWorker.addEventListener('message', onSw)
    return () => {
      aliveR.current = false
      clearTimeout(timerR.current)
      clearTimeout(previewTimerR.current)
      window.removeEventListener('open-chat', onOpen)
      document.removeEventListener('visibilitychange', onVisible)
      window.removeEventListener('pagehide', onHide)
      window.removeEventListener('site-push-changed', onPush)
      window.removeEventListener('keydown', onKey)
      window.removeEventListener('resize', onResize)
      if (swOk) navigator.serviceWorker.removeEventListener('message', onSw)
      F.stopTyping(true)
      if (recorderR.current) recorderR.current.cancel()
    }
  // eslint-disable-next-line react-hooks/exhaustive-deps
  }, [])

  // Settings from the server (sound file, VAPID key), then keep this browser registered for notifications
  useEffect(() => {
    let gone = false
    api.get('/chat/config').then((c) => {
      if (gone || !c) return
      setCfg({ ...DEFAULT_CFG, ...c })
      setSoundUrl(c.sound_url)
      setVapidKey(c.vapid_public_key || vapidKey)
      syncPush('s' + (student?.id ?? '') + 'a')
    }).catch(() => {
      if (gone) return
      setVapidKey(vapidKey)
      syncPush('s' + (student?.id ?? '') + 'a')
    })
    return () => { gone = true }
  // eslint-disable-next-line react-hooks/exhaustive-deps
  }, [student?.id])
  // the service worker asks the API in the chosen language
  useEffect(() => { if (pushSupported && window.isSecureContext) postToken() }, [locale])

  // "#messages" in the address opens the chat (links from notifications and the dashboard)
  useEffect(() => { if (location.hash === '#messages') F.show() }, [location.pathname, location.hash, F])

  // The page title shows the unread count; the launcher bumps when a new one arrives
  const prevUnread = useRef(unread)
  useEffect(() => {
    const apply = () => {
      const base = document.title.replace(/^\(\d+\) /, '')
      const want = (unread > 0 ? '(' + unread + ') ' : '') + base
      if (document.title !== want) document.title = want
    }
    apply()
    let tm
    if (unread > prevUnread.current) { setBump(false); tm = setTimeout(() => { setBump(true); setTimeout(() => setBump(false), 700) }, 0) }
    prevUnread.current = unread
    // pages set their own titles (useHead): keep the count in front
    const titleEl = document.querySelector('title')
    const mo = titleEl ? new MutationObserver(apply) : null
    if (mo) mo.observe(titleEl, { childList: true, characterData: true, subtree: true })
    return () => { clearTimeout(tm); if (mo) mo.disconnect() }
  }, [unread])
  useEffect(() => () => { document.title = document.title.replace(/^\(\d+\) /, '') }, [])

  useEffect(() => { if (theyTyping) F.scrollDown() }, [theyTyping, F])

  // "Let's talk" above the button: types itself out, waits, erases, again — forever
  const helloText = tr('lets_talk')
  useEffect(() => {
    const text = helloText
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) { setHello(text); return }
    let i = 0, dir = 1, tm
    setHello('')
    const step = () => {
      i += dir
      setHello(text.slice(0, i))
      let wait = dir > 0 ? 90 + Math.random() * 70 : 45
      if (i === text.length) { dir = -1; wait = 2600 }
      else if (i === 0) { dir = 1; wait = 900 }
      tm = setTimeout(step, wait)
    }
    tm = setTimeout(step, 1200)
    return () => clearTimeout(tm)
  }, [helloText])

  // @click.outside of the floating pop-up
  useEffect(() => {
    if (!pop) return
    const onClick = (e) => {
      if (popRef.current && popRef.current.contains(e.target)) return
      if (!e.target.closest || !e.target.closest('.rc-chat-tools, .rc-chat-reacts')) F.closeTools()
    }
    const tm = setTimeout(() => document.addEventListener('click', onClick), 0)
    return () => { clearTimeout(tm); document.removeEventListener('click', onClick) }
  }, [pop, F])

  const helloStage = usePresence(!open && !preview, 250)
  const previewStage = usePresence(!!preview && !open, 250)
  const winStage = usePresence(open, 150)
  const dialogStage = usePresence(!!dialog, 120)
  const lastPreview = useRef(null)
  if (preview) lastPreview.current = preview
  const lastDialog = useRef(null)
  if (dialog) lastDialog.current = dialog
  const shownDialog = dialog || lastDialog.current
  const pm = popMsg()

  return (
    <div className="rc-chat">
      {/* Launcher: Rinpoche's photo with the unread count */}
      {/* "Let's talk" bubble pointing at the chat button */}
      {helloStage !== 'gone' && (
        <button type="button" className={'rc-chat-hello' + trCls(helloStage, 'rc-pop-enter', 'rc-hello-from')} onClick={() => F.show()}>
          <span className="rc-chat-hello-dot" aria-hidden="true"></span>
          <span className="rc-chat-hello-text">
            <span className="rc-chat-hello-sizer" aria-hidden="true">{tr('lets_talk')}</span>
            <span className="rc-chat-hello-typed" aria-hidden="true"><span>{hello}</span><i className="rc-chat-caret"></i></span>
            <span className="rc-sr-only">{tr('lets_talk')}</span>
          </span>
        </button>
      )}
      {/* New message preview, like a Messenger chat head */}
      {previewStage !== 'gone' && (
        <div className={'rc-chat-preview' + trCls(previewStage, 'rc-pop-enter', 'rc-pop-from')} role="status" aria-live="polite">
          <button type="button" className="rc-chat-preview-close" onClick={(e) => { e.stopPropagation(); F.closePreview() }} aria-label={tr('close')}>
            <svg viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" strokeWidth="2.6" strokeLinecap="round"><path d="M6 6l12 12M18 6L6 18" /></svg>
          </button>
          <button type="button" className="rc-chat-preview-body" onClick={() => F.show()}>
            <strong>{NAME}</strong>
            <span>{(preview || lastPreview.current)?.body}</span>
          </button>
        </div>
      )}

      {!open && (
        <button type="button" className={'rc-chat-launcher' + (bump ? ' is-bump' : '')} onClick={() => F.show()} aria-label={t('site.chat.open', { name: NAME })}>
          <img src={RINPOCHE_AVATAR} alt="" />
          {unread > 0 && <span className="rc-chat-badge">{unread > 9 ? '9+' : unread}</span>}
        </button>
      )}

      {/* Chat window */}
      {winStage !== 'gone' && (
      <section className="rc-chat-window" ref={winRef} style={trFade(winStage, 150)} role="dialog" aria-label={NAME}>
        <header className="rc-chat-head">
          <img src={RINPOCHE_AVATAR} alt="" className="rc-chat-avatar" />
          <div className="rc-chat-who">
            <strong>{NAME}</strong>
            {!theyTyping && <span>{tr('subtitle')}</span>}
            {theyTyping && <span className="rc-chat-typing-text">{tr('typing')}</span>}
          </div>
          <button type="button" className="rc-chat-icon" onClick={toggleSound} aria-pressed={soundOn.toString()}
            title={soundOn ? tr('sound_off') : tr('sound_on')}
            aria-label={soundOn ? tr('sound_off') : tr('sound_on')}>
            {soundOn && <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round"><path d="M11 5L6 9H3v6h3l5 4V5z" /><path d="M15.5 8.5a5 5 0 010 7" /><path d="M18.5 5.5a9 9 0 010 13" /></svg>}
            {!soundOn && <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round"><path d="M11 5L6 9H3v6h3l5 4V5z" /><path d="M22 9l-6 6M16 9l6 6" /></svg>}
          </button>
          <button type="button" className="rc-chat-icon" onClick={() => F.hide()} aria-label={tr('close')}>
            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" strokeWidth="2.2" strokeLinecap="round"><path d="M6 6l12 12M18 6L6 18" /></svg>
          </button>
        </header>

        {askPush && (
          <div className="rc-chat-notify">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9" /><path d="M13.73 21a2 2 0 0 1-3.46 0" /></svg>
            <span>{tr('notify_ask')}</span>
            <button type="button" className="rc-chat-notify-on" onClick={enablePush}>{tr('notify_on')}</button>
            <button type="button" className="rc-chat-notify-later" onClick={pushNotNow}>{tr('notify_later')}</button>
          </div>
        )}

        <div className="rc-chat-body" ref={bodyRef} onScroll={() => { if (popR.current) F.closeTools() }} onClick={(e) => { if (!e.target.closest('.rc-chat-line')) F.closeTools() }}>
          {/* Profile intro, like the top of a Messenger conversation */}
          <div className="rc-chat-intro">
            <img src={RINPOCHE_AVATAR} alt="" />
            <strong>{NAME}</strong>
            <span>{tr('intro')}</span>
          </div>

          {loading && !loaded && <p className="rc-chat-empty">{tr('loading')}</p>}

          {rows.map((row) => (
            <div key={row.key}>
              {row.sep && <div className="rc-chat-sep">{row.label}</div>}
              {!row.sep && (
                <div className={'rc-chat-row' + (row.msg.mine ? ' is-mine' : '') + (row.startsGroup ? ' starts' : '') + (row.endsGroup ? ' ends' : '') + (active === row.msg.id ? ' is-active' : '') + (row.msg.reactions ? ' has-reaction' : '')} id={'rcm-' + row.msg.id}>
                  {!row.msg.mine && <img style={row.endsGroup ? undefined : { visibility: 'hidden' }} src={RINPOCHE_AVATAR} alt="" className="rc-chat-mini" />}
                  <div className="rc-chat-col">
                    {/* the message this one replies to */}
                    {row.msg.reply && (
                      <button type="button" className="rc-chat-quote" onClick={() => jumpTo(row.msg.reply.id)}>
                        <span className="rc-chat-quote-label"><svg viewBox="0 0 24 24" width="11" height="11" fill="none" stroke="currentColor" strokeWidth="2.4" strokeLinecap="round" strokeLinejoin="round"><path d="M9 14L4 9l5-5"/><path d="M4 9h10.5a5.5 5.5 0 010 11H11"/></svg><span>{quoteLabel(row.msg)}</span></span>
                        <span className={'rc-chat-quote-text' + (row.msg.reply.unsent ? ' is-unsent' : '')}>{row.msg.reply.unsent ? tr('original_unsent') : row.msg.reply.text}</span>
                      </button>
                    )}
                    <div className="rc-chat-line">
                      <div className="rc-chat-bubble-wrap">
                        {/* photo / video / document */}
                        {row.msg.file && !row.msg.unsent && (
                          <div className={'rc-chat-att' + (row.msg.pending ? ' is-pending' : '') + (row.msg.failed ? ' is-failed' : '')} onContextMenu={(e) => { e.preventDefault(); toggleActive(row.msg) }} title={row.full}>
                            {row.msg.file.kind === 'image' && (
                              <a href={row.msg.pending ? undefined : row.msg.file.url} target="_blank" rel="noopener"><img src={row.msg.file.url} alt={row.msg.file.name} loading="lazy" onLoad={settle} /></a>
                            )}
                            {(row.msg.file.kind === 'voice' || row.msg.file.kind === 'audio') && (
                              <div>
                                <VoicePlayer url={row.msg.file.url} duration={row.msg.file.duration} />
                                {row.msg.file.kind === 'audio' && <span className="vp-name" title={row.msg.file.name}>{'🎵 ' + row.msg.file.name}</span>}
                              </div>
                            )}
                            {row.msg.file.kind === 'video' && (
                              <video src={row.msg.file.url} controls preload="metadata" playsInline onLoadedMetadata={settle}></video>
                            )}
                            {row.msg.file.kind === 'file' && (
                              <a className="rc-chat-filecard" href={row.msg.pending ? undefined : row.msg.file.url} target="_blank" rel="noopener">
                                <span className="rc-chat-fileicon"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" strokeWidth="1.8" strokeLinecap="round" strokeLinejoin="round"><path d="M14 3H7a2 2 0 00-2 2v14a2 2 0 002 2h10a2 2 0 002-2V8z"/><path d="M14 3v5h5"/></svg></span>
                                <span className="rc-chat-filemeta"><strong>{row.msg.file.name}</strong><small>{row.msg.file.size}</small></span>
                              </a>
                            )}
                          </div>
                        )}
                        {hasText(row.msg) && (
                          <div className={'rc-chat-bubble' + (row.msg.failed ? ' is-failed' : '') + (row.msg.pending ? ' is-pending' : '') + (row.msg.unsent ? ' is-unsent' : '') + (row.msg.file && !row.msg.unsent ? ' has-file' : '')} title={row.full} onClick={(e) => { if (!e.target.closest('a')) toggleActive(row.msg) }}>
                            {row.msg.unsent && <span>{row.msg.mine ? tr('you_unsent') : tr('they_unsent')}</span>}
                            {!row.msg.unsent && !row.msg.parts && <span dangerouslySetInnerHTML={{ __html: linkify(row.msg.body) }}></span>}
                            {!row.msg.unsent && row.msg.parts && (
                              <span>
                                {!!row.msg.parts.greeting && <span>{row.msg.parts.greeting + '\n\n'}</span>}
                                <strong className="rc-chat-subject" dangerouslySetInnerHTML={{ __html: linkify(row.msg.parts.subject) }}></strong>
                                {!!row.msg.parts.text && <span dangerouslySetInnerHTML={{ __html: '\n\n' + linkify(row.msg.parts.text) }}></span>}
                              </span>
                            )}
                          </div>
                        )}
                        {/* reactions: yours and Rinpoche's */}
                        {!!row.msg.reactions && (
                          <button type="button" className="rc-chat-reacts" onClick={(e) => { e.stopPropagation(); if (real(row.msg)) openPop('react', row.msg, e.currentTarget) }} aria-label={tr('react')}>
                            {!!row.msg.reactions.theirs && <span>{row.msg.reactions.theirs}</span>}{!!row.msg.reactions.mine && <span>{row.msg.reactions.mine}</span>}
                          </button>
                        )}
                      </div>
                      {/* hover (or tap) tools */}
                      {real(row.msg) && (
                        <div className="rc-chat-tools">
                          {!row.msg.unsent && (
                            <button type="button" onClick={(e) => { e.stopPropagation(); openPop('react', row.msg, e.currentTarget) }} className={pop && pop.type === 'react' && pop.id === row.msg.id ? 'is-on' : undefined} title={tr('react')} aria-label={tr('react')}>
                              <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round"><circle cx="12" cy="12" r="9"/><path d="M8.5 14.5s1.3 2 3.5 2 3.5-2 3.5-2"/><path d="M9 9.5h.01M15 9.5h.01" strokeWidth="3"/></svg>
                            </button>
                          )}
                          {!row.msg.unsent && (
                            <button type="button" onClick={(e) => { e.stopPropagation(); startReply(row.msg) }} title={tr('reply')} aria-label={tr('reply')}>
                              <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round"><path d="M9 14L4 9l5-5"/><path d="M4 9h10.5a5.5 5.5 0 010 11H11"/></svg>
                            </button>
                          )}
                          <button type="button" onClick={(e) => { e.stopPropagation(); openPop('menu', row.msg, e.currentTarget) }} className={pop && pop.type === 'menu' && pop.id === row.msg.id ? 'is-on' : undefined} title={tr('more')} aria-label={tr('more')}>
                            <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor"><circle cx="5" cy="12" r="1.8"/><circle cx="12" cy="12" r="1.8"/><circle cx="19" cy="12" r="1.8"/></svg>
                          </button>
                        </div>
                      )}
                    </div>
                    {row.endsGroup && (
                      <div className="rc-chat-meta">
                        <span title={row.full}>{row.time}</span>
                        {row.msg.mine && (row.isLastMine || row.msg.failed || row.msg.pending) && (
                          <span>
                            {' · '}<span>{status(row.msg)}</span>
                            {' '}{row.msg.failed && !row.msg.error && <button type="button" onClick={() => F.send(row.msg)} className="rc-chat-retry">{tr('retry')}</button>}
                            {' '}{!!row.msg.error && <span className="rc-chat-error">{row.msg.error}</span>}
                          </span>
                        )}
                      </div>
                    )}
                  </div>
                </div>
              )}
            </div>
          ))}

          {/* Rinpoche's team is typing */}
          {theyTyping && (
            <div className="rc-chat-row starts ends">
              <img src={RINPOCHE_AVATAR} alt="" className="rc-chat-mini" style={{ marginBottom: '0' }} />
              <div className="rc-chat-col">
                <div className="rc-chat-bubble rc-chat-dots" aria-label={tr('typing')}><i></i><i></i><i></i></div>
              </div>
            </div>
          )}
        </div>

        {/* "Remove" asks first, like Messenger */}
        {dialogStage !== 'gone' && (
          <div className="rc-dialog-backdrop" style={trFade(dialogStage, 120)} onClick={(e) => { if (e.target === e.currentTarget) setDialog(null) }}>
            {dialog && (
              <div className="rc-dialog" role="alertdialog" aria-modal="true" aria-labelledby="rc-dialog-title">
                <h3 id="rc-dialog-title">{tr('remove_title')}</h3>
                {shownDialog.msg.mine && !shownDialog.msg.unsent && (
                  <label className="rc-dialog-opt">
                    <input type="radio" value="unsend" checked={dialog.choice === 'unsend'} onChange={() => setDialog({ ...dialog, choice: 'unsend' })} />
                    <span><strong>{tr('unsend')}</strong><small>{tr('unsend_desc')}</small></span>
                  </label>
                )}
                <label className="rc-dialog-opt">
                  <input type="radio" value="remove" checked={dialog.choice === 'remove'} onChange={() => setDialog({ ...dialog, choice: 'remove' })} />
                  <span><strong>{tr('remove_for_you')}</strong><small>{tr('remove_desc')}</small></span>
                </label>
                <div className="rc-dialog-actions">
                  <button type="button" onClick={() => setDialog(null)}>{tr('cancel')}</button>
                  <button type="button" className="is-primary" onClick={confirmRemove}>{tr('remove')}</button>
                </div>
              </div>
            )}
          </div>
        )}

        <div className="rc-chat-foot">
          {/* Replying to … */}
          {!!replyTo && (
            <div className="rc-chat-replybar">
              <div>
                <strong>{replyTo.mine ? tr('replying_to_self') : tr('replying_to_them')}</strong>
                <span>{F.snippet(replyTo)}</span>
              </div>
              <button type="button" onClick={() => { setReplyTo(null); inputRef.current && inputRef.current.focus() }} aria-label={tr('cancel_reply')}>
                <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" strokeWidth="2.4" strokeLinecap="round"><path d="M6 6l12 12M18 6L6 18" /></svg>
              </button>
            </div>
          )}
          {/* files picked, waiting to be sent */}
          {(files.length > 0 || !!fileError) && (
            <div className="rc-chat-tray">
              {files.map((f, i) => (
                <div className="rc-chat-chip" key={f.url}>
                  {f.kind === 'image' && <img src={f.url} alt="" />}
                  {f.kind !== 'image' && <span className="rc-chat-chip-icon">{f.kind === 'video' ? '🎬' : '📎'}</span>}
                  <span className="rc-chat-chip-name" title={f.name}>{f.name}</span>
                  <button type="button" onClick={() => removeFile(i)} aria-label={tr('remove_file')}>
                    <svg viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" strokeWidth="2.6" strokeLinecap="round"><path d="M6 6l12 12M18 6L6 18" /></svg>
                  </button>
                </div>
              ))}
              {!!fileError && <p className="rc-chat-error">{fileError}</p>}
            </div>
          )}
          <form className="rc-chat-compose" onSubmit={(e) => { e.preventDefault(); F.send() }}>
            <input type="file" ref={fileRef} multiple accept={accept} className="rc-sr-only" tabIndex={-1} onChange={(e) => { F.addFiles(e.target.files); e.target.value = '' }} />
            {recording && (
              <div className="vrec" role="status">
                <button type="button" className="vrec-cancel" onClick={() => F.cancelVoice()} aria-label={tr('cancel_recording')} title={tr('cancel_recording')}>
                  <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" strokeWidth="2.4" strokeLinecap="round"><path d="M6 6l12 12M18 6L6 18" /></svg>
                </button>
                <span className="vrec-dot" aria-hidden="true"></span>
                <span className="vrec-time">{fmt(recSecs)}</span>
                <span className="vrec-label">{tr('recording')}</span>
              </div>
            )}
            {!recording && (
              <button type="button" className="rc-chat-attach" onClick={() => fileRef.current && fileRef.current.click()} title={tr('attach')} aria-label={tr('attach')}>
                <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round"><path d="M21.4 11.1l-8.6 8.6a5.5 5.5 0 01-7.8-7.8l8.6-8.6a3.7 3.7 0 015.2 5.2l-8.6 8.6a1.8 1.8 0 01-2.6-2.6l7.9-7.9"/></svg>
              </button>
            )}
            {!recording && (
              <button type="button" className="vrec-mic" onClick={() => F.startVoice()} title={tr('record')} aria-label={tr('record')}>
                <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round"><rect x="9" y="3" width="6" height="11" rx="3"/><path d="M5 11a7 7 0 0014 0M12 18v3"/></svg>
              </button>
            )}
            <textarea ref={inputRef} style={recording ? { display: 'none' } : undefined} value={draft} rows={1} maxLength={maxLength} onPaste={paste}
              onKeyDown={keydown} onChange={(e) => { setDraft(e.target.value); F.resize(); F.typingPing(e.target.value) }} onBlur={() => F.stopTyping()}
              placeholder={tr('placeholder')} aria-label={tr('placeholder')}></textarea>
            {recording && (
              <button type="button" className="rc-chat-send" onClick={() => F.sendVoice()} aria-label={tr('send_voice')} title={tr('send_voice')}>
                <svg viewBox="0 0 24 24" width="20" height="20" fill="currentColor"><path d="M3.4 20.4l17.45-7.48a1 1 0 000-1.84L3.4 3.6a.99.99 0 00-1.39.91L2 9.12c0 .5.37.93.87.99L17 12 2.87 13.88c-.5.07-.87.5-.87 1l.01 4.61c0 .71.73 1.2 1.39.91z"/></svg>
              </button>
            )}
            {!recording && (
              <button type="submit" className="rc-chat-send" disabled={!draft.trim() && !files.length} aria-label={tr('send')}>
                <svg viewBox="0 0 24 24" width="20" height="20" fill="currentColor"><path d="M3.4 20.4l17.45-7.48a1 1 0 000-1.84L3.4 3.6a.99.99 0 00-1.39.91L2 9.12c0 .5.37.93.87.99L17 12 2.87 13.88c-.5.07-.87.5-.87 1l.01 4.61c0 .71.73 1.2 1.39.91z"/></svg>
              </button>
            )}
          </form>
        </div>
      </section>
      )}

      {/* Floating emoji bar / "More" menu (fixed, so the chat's scrolling never cuts it off) */}
      <div className="rc-pop" ref={popRef}
        style={pop ? { left: pop.x + 'px', top: pop.y + 'px', opacity: pop.ready ? 1 : 0 } : { display: 'none' }}>
        {pop && pop.type === 'react' && (
          <div className="rc-pop-react" role="menu" aria-label={tr('react')}>
            {cfg.reactions.map((e) => (
              <button type="button" role="menuitem" key={e} onClick={() => react(pm, e)} className={myReaction(e) ? 'is-on' : undefined}>{e}</button>
            ))}
          </div>
        )}
        {pop && pop.type === 'menu' && (
          <div className="rc-pop-menu" role="menu">
            {pm && !pm.unsent && (
              <button type="button" role="menuitem" onClick={() => startReply(pm)}>
                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round"><path d="M9 14L4 9l5-5"/><path d="M4 9h10.5a5.5 5.5 0 010 11H11"/></svg>{tr('reply')}
              </button>
            )}
            {!!copyText(pm) && (
              <button type="button" role="menuitem" onClick={() => copy(pm)}>
                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round"><rect x="9" y="9" width="12" height="12" rx="2"/><path d="M5 15V5a2 2 0 012-2h10"/></svg>{tr('copy')}
              </button>
            )}
            <button type="button" role="menuitem" className="is-danger" onClick={() => askRemove(pm)}>
              <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round"><path d="M4 7h16M10 11v6M14 11v6M6 7l1 12a2 2 0 002 2h6a2 2 0 002-2l1-12M9 7V4h6v3"/></svg>{tr('remove')}
            </button>
          </div>
        )}
      </div>

      <style>{VOICE_CSS}</style>
      <style>{CHAT_CSS}</style>
    </div>
  )
}

const CHAT_CSS = `
    [x-cloak] { display: none !important; }
    .rc-chat-typing-text { color: #D87C2E !important; font-style: italic; }
    .rc-chat-dots { display: inline-flex; align-items: center; gap: 4px; padding: 12px 14px !important; }
    .rc-chat-dots i { width: 7px; height: 7px; border-radius: 9999px; background: #A09080; animation: rc-chat-bounce 1.2s infinite ease-in-out; }
    .rc-chat-dots i:nth-child(2) { animation-delay: 0.15s; }
    .rc-chat-dots i:nth-child(3) { animation-delay: 0.3s; }
    @keyframes rc-chat-bounce { 0%, 60%, 100% { transform: translateY(0); opacity: 0.45; } 30% { transform: translateY(-4px); opacity: 1; } }
    .rc-chat { font-family: 'Inter', sans-serif; }
    .rc-chat-hello { position: fixed; right: 24px; bottom: 98px; z-index: 70; display: inline-flex; align-items: center; gap: 8px; padding: 9px 14px 9px 12px; border: 0; border-radius: 14px; background: #fff; color: #2C2520; font: 600 14px/1.2 'Inter', sans-serif; letter-spacing: 0.01em; cursor: pointer; white-space: nowrap; box-shadow: 0 10px 30px rgba(44,37,32,0.16), 0 0 0 1px rgba(44,37,32,0.06); animation: rc-hello-float 3.2s ease-in-out infinite; }
    .rc-chat-hello:hover { color: #C36720; }
    /* the arrow, pointing down at the button */
    .rc-chat-hello::after { content: ''; position: absolute; right: 23px; bottom: -6px; width: 14px; height: 14px; background: #fff; transform: rotate(45deg); border-radius: 0 0 3px 0; box-shadow: 3px 3px 4px rgba(44,37,32,0.06); }
    .rc-chat-hello-dot { position: relative; flex: none; width: 8px; height: 8px; border-radius: 9999px; background: #2F9E5B; }
    .rc-chat-hello-dot::before { content: ''; position: absolute; inset: -4px; border-radius: 9999px; background: rgba(47,158,91,0.35); animation: rc-hello-ping 2s ease-out infinite; }
    .rc-chat-hello-text { display: inline-grid; }
    .rc-chat-hello-sizer, .rc-chat-hello-typed { grid-area: 1 / 1; }
    .rc-chat-hello-sizer { visibility: hidden; padding-right: 3px; }
    .rc-chat-hello-typed { display: inline-flex; align-items: center; }
    .rc-chat-caret { display: inline-block; width: 2px; height: 1.05em; margin-left: 2px; background: #D87C2E; border-radius: 1px; animation: rc-caret 0.9s steps(1) infinite; }
    .rc-sr-only { position: absolute; width: 1px; height: 1px; overflow: hidden; clip: rect(0 0 0 0); white-space: nowrap; }
    .rc-hello-from { opacity: 0; transform: translateY(8px) scale(0.92); }
    @keyframes rc-hello-float { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-4px); } }
    @keyframes rc-hello-ping { 0% { transform: scale(0.6); opacity: 1; } 80%, 100% { transform: scale(1.8); opacity: 0; } }
    @keyframes rc-caret { 0%, 100% { opacity: 1; } 50% { opacity: 0; } }
    @media (prefers-reduced-motion: reduce) { .rc-chat-hello, .rc-chat-hello-dot::before, .rc-chat-caret { animation: none; } }
    .rc-chat-launcher { position: fixed; right: 24px; bottom: 24px; z-index: 70; width: 60px; height: 60px; padding: 0; border: 3px solid #fff; border-radius: 9999px; background: #F8F2EA; box-shadow: 0 8px 24px rgba(44,37,32,0.22); cursor: pointer; transition: transform 0.2s ease; }
    .rc-chat-launcher:hover { transform: scale(1.06); }
    .rc-chat-launcher.is-bump { animation: rc-bump 0.6s ease; }
    @keyframes rc-bump { 0% { transform: scale(1); } 30% { transform: scale(1.18); } 55% { transform: scale(0.94); } 80% { transform: scale(1.05); } 100% { transform: scale(1); } }
    .rc-chat-badge { animation: rc-badge-in 0.3s ease; }
    @keyframes rc-badge-in { from { transform: scale(0); } }
    .rc-chat-preview { position: fixed; right: 96px; bottom: 30px; z-index: 70; width: min(280px, calc(100vw - 120px)); }
    .rc-chat-preview-body { display: block; width: 100%; text-align: left; border: 0; cursor: pointer; font-family: inherit; background: #fff; color: #2C2520; padding: 10px 14px; border-radius: 18px 18px 4px 18px; box-shadow: 0 8px 28px rgba(44,37,32,0.20), 0 0 0 1px rgba(44,37,32,0.06); }
    .rc-chat-preview-body strong { display: block; font-size: 13px; font-weight: 700; margin-bottom: 2px; }
    .rc-chat-preview-body span { display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; font-size: 14px; line-height: 1.35; white-space: pre-wrap; overflow-wrap: anywhere; }
    .rc-chat-preview-close { position: absolute; top: -8px; left: -8px; width: 22px; height: 22px; padding: 0; border: 0; border-radius: 9999px; background: #fff; color: #6B5F56; display: inline-flex; align-items: center; justify-content: center; cursor: pointer; box-shadow: 0 2px 8px rgba(44,37,32,0.25); }
    .rc-pop-enter, .rc-pop-leave { transition: opacity 0.2s ease, transform 0.25s cubic-bezier(0.2, 0.9, 0.3, 1.3); }
    .rc-pop-from { opacity: 0; transform: translateX(16px) scale(0.9); }
    .rc-chat-launcher img { width: 100%; height: 100%; border-radius: 9999px; object-fit: cover; display: block; }
    .rc-chat-badge { position: absolute; top: -4px; right: -4px; min-width: 22px; height: 22px; padding: 0 6px; border-radius: 9999px; background: #D33A2C; color: #fff; font-size: 12px; font-weight: 700; line-height: 22px; text-align: center; border: 2px solid #fff; }

    .rc-chat-window { position: fixed; right: 24px; bottom: 24px; z-index: 70; width: 360px; height: min(540px, calc(100vh - 120px)); display: flex; flex-direction: column; background: #fff; border-radius: 16px; overflow: hidden; box-shadow: 0 16px 48px rgba(44,37,32,0.22), 0 0 0 1px rgba(44,37,32,0.06); }
    @media (max-width: 480px) { .rc-chat-window { right: 0; bottom: 0; width: 100%; height: 100%; border-radius: 0; } .rc-chat-launcher { right: 16px; bottom: 16px; } .rc-chat-preview { right: 86px; bottom: 22px; } .rc-chat-hello { right: 16px; bottom: 88px; font-size: 13px; } }

    .rc-chat-head { display: flex; align-items: center; gap: 10px; padding: 10px 10px 10px 14px; border-bottom: 1px solid rgba(44,37,32,0.08); box-shadow: 0 1px 2px rgba(44,37,32,0.04); }
    .rc-chat-avatar { width: 38px; height: 38px; border-radius: 9999px; object-fit: cover; flex: none; }
    .rc-chat-who { min-width: 0; flex: 1; line-height: 1.2; }
    .rc-chat-who strong { display: block; font-size: 15px; font-weight: 600; color: #2C2520; }
    .rc-chat-who span { display: block; font-size: 12px; color: #8A7860; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .rc-chat-icon { flex: none; display: inline-flex; align-items: center; justify-content: center; width: 34px; height: 34px; border: 0; border-radius: 9999px; background: transparent; color: #D87C2E; cursor: pointer; }
    .rc-chat-icon:hover { background: #FAF3EA; }

    .rc-chat-notify { flex: none; display: flex; align-items: center; flex-wrap: wrap; gap: 6px 10px; padding: 9px 12px; background: #FBF6EE; border-bottom: 1px solid rgba(44,37,32,0.08); font-size: 12.5px; line-height: 1.35; color: #5A4E44; }
    .rc-chat-notify svg { flex: none; color: #C36720; }
    .rc-chat-notify span { flex: 1 1 150px; }
    .rc-chat-notify button { font: inherit; font-weight: 600; border-radius: 9999px; padding: 4px 11px; cursor: pointer; }
    .rc-chat-notify-on { background: #C36720; color: #fff; border: 0; }
    .rc-chat-notify-on:hover { background: #A9561A; }
    .rc-chat-notify-later { background: transparent; color: #7A6D62; border: 1px solid rgba(44,37,32,0.15); }
    .rc-chat-body { flex: 1; overflow-y: auto; overflow-x: hidden; padding: 8px 12px 12px; overscroll-behavior: contain; }
    .rc-chat-intro { display: flex; flex-direction: column; align-items: center; text-align: center; padding: 20px 12px 16px; }
    .rc-chat-intro img { width: 72px; height: 72px; border-radius: 9999px; object-fit: cover; margin-bottom: 8px; }
    .rc-chat-intro strong { font-size: 16px; font-weight: 600; color: #2C2520; }
    .rc-chat-intro span { font-size: 12px; color: #8A7860; margin-top: 2px; max-width: 240px; }
    .rc-chat-empty { text-align: center; font-size: 12px; color: #8A7860; }

    .rc-chat-sep { text-align: center; font-size: 11px; font-weight: 600; color: #8A7860; margin: 16px 0 8px; letter-spacing: 0.02em; }

    .rc-chat-row { display: flex; align-items: flex-end; gap: 8px; margin-top: 2px; }
    .rc-chat-row.starts { margin-top: 10px; }
    .rc-chat-row.is-mine { justify-content: flex-end; }
    .rc-chat-mini { width: 28px; height: 28px; border-radius: 9999px; object-fit: cover; flex: none; margin-bottom: 18px; }
    .rc-chat-row.ends .rc-chat-mini { margin-bottom: 18px; }
    .rc-chat-col { display: flex; flex-direction: column; max-width: 86%; }
    .rc-chat-row.is-mine .rc-chat-col { align-items: flex-end; }
    .rc-chat-subject { font-weight: 700; }
    .rc-chat-bubble { padding: 8px 12px; border-radius: 18px; font-size: 14px; line-height: 1.4; white-space: pre-wrap; word-wrap: break-word; overflow-wrap: anywhere; background: #F1ECE5; color: #2C2520; }
    .rc-chat-row:not(.is-mine):not(.starts) .rc-chat-bubble { border-top-left-radius: 6px; }
    .rc-chat-row:not(.is-mine):not(.ends) .rc-chat-bubble { border-bottom-left-radius: 6px; }
    .rc-chat-row.is-mine .rc-chat-bubble { background: #D87C2E; color: #fff; }
    .rc-chat-row.is-mine:not(.starts) .rc-chat-bubble { border-top-right-radius: 6px; }
    .rc-chat-row.is-mine:not(.ends) .rc-chat-bubble { border-bottom-right-radius: 6px; }
    .rc-chat-bubble.is-pending { opacity: 0.7; }
    /* links, photos, videos, documents */
    .rc-chat-bubble .chat-link { color: #B45F1C; text-decoration: underline; text-underline-offset: 2px; overflow-wrap: anywhere; }
    .rc-chat-row.is-mine .rc-chat-bubble .chat-link { color: #fff; }
    .rc-chat-att { display: block; max-width: 230px; }
    .rc-chat-att + .rc-chat-bubble { margin-top: 3px; }
    .rc-chat-row.is-mine .rc-chat-att { margin-left: auto; }
    .rc-chat-att.is-pending { opacity: 0.6; }
    .rc-chat-att.is-failed { outline: 2px solid #F6D7D3; border-radius: 16px; }
    .rc-chat-att img { display: block; max-width: 100%; max-height: 280px; width: auto; height: auto; border-radius: 16px; object-fit: cover; background: #F1ECE5; }
    .rc-chat-att video { display: block; width: 230px; max-width: 100%; max-height: 300px; border-radius: 16px; background: #000; }
    .rc-chat-filecard { display: flex; align-items: center; gap: 10px; padding: 10px 12px; border-radius: 16px; background: #F1ECE5; color: #2C2520; text-decoration: none; min-width: 0; max-width: 230px; }
    .rc-chat-row.is-mine .rc-chat-filecard { background: #FBE9D8; }
    .rc-chat-filecard:hover { filter: brightness(0.97); }
    .rc-chat-fileicon { flex: none; display: inline-flex; align-items: center; justify-content: center; width: 36px; height: 36px; border-radius: 10px; background: #fff; color: #D87C2E; }
    .rc-chat-filemeta { min-width: 0; line-height: 1.25; }
    .rc-chat-filemeta strong { display: block; font-size: 13px; font-weight: 600; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .rc-chat-filemeta small { font-size: 11px; color: #8A7860; }
    .rc-chat-error { color: #B42318; font-size: 11px; }
    .rc-chat-attach { flex: none; display: inline-flex; align-items: center; justify-content: center; width: 38px; height: 38px; padding: 0; border: 0; border-radius: 9999px; background: transparent; color: #D87C2E; cursor: pointer; }
    .rc-chat-attach:hover { background: #FAF3EA; }
    .rc-chat-tray { display: flex; flex-wrap: wrap; gap: 6px; padding: 8px 12px 0; max-height: 120px; overflow-y: auto; }
    .rc-chat-tray .rc-chat-error { flex-basis: 100%; margin: 0; }
    .rc-chat-chip { display: inline-flex; align-items: center; gap: 6px; max-width: 100%; padding: 4px 4px 4px 4px; border-radius: 10px; background: #F4F0EA; font-size: 12px; color: #2C2520; }
    .rc-chat-chip img { width: 32px; height: 32px; border-radius: 7px; object-fit: cover; }
    .rc-chat-chip-icon { width: 32px; text-align: center; font-size: 16px; }
    .rc-chat-chip-name { max-width: 150px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .rc-chat-chip button { display: inline-flex; align-items: center; justify-content: center; width: 22px; height: 22px; padding: 0; border: 0; border-radius: 9999px; background: transparent; color: #8A7860; cursor: pointer; }
    .rc-chat-chip button:hover { background: #E9E2D8; }
    /* reply, react, remove/unsend */
    .rc-chat-line { display: flex; align-items: center; gap: 4px; max-width: 100%; }
    .rc-chat-row.is-mine .rc-chat-line { flex-direction: row-reverse; }
    .rc-chat-bubble-wrap { position: relative; min-width: 0; }
    .rc-chat-row.has-reaction .rc-chat-bubble-wrap { margin-bottom: 14px; }
    .rc-chat-bubble { cursor: default; }
    .rc-chat-bubble.is-unsent { background: transparent !important; color: #8A7860 !important; font-style: italic; box-shadow: inset 0 0 0 1px rgba(44,37,32,0.14); }
    .rc-chat-tools { display: inline-flex; flex: none; gap: 0; opacity: 0; pointer-events: none; transition: opacity 0.12s ease; }
    .rc-chat-row:hover .rc-chat-tools, .rc-chat-row.is-active .rc-chat-tools { opacity: 1; pointer-events: auto; }
    @media (hover: none) { .rc-chat-row:hover:not(.is-active) .rc-chat-tools { opacity: 0; pointer-events: none; } }
    .rc-chat-tools button { display: inline-flex; align-items: center; justify-content: center; width: 28px; height: 28px; padding: 0; border: 0; border-radius: 9999px; background: transparent; color: #A09080; cursor: pointer; }
    .rc-chat-tools button:hover, .rc-chat-tools button.is-on { background: #F1ECE5; color: #4A4038; }
    .rc-chat-reacts { position: absolute; bottom: -14px; display: inline-flex; gap: 1px; padding: 1px 5px; border: 0; border-radius: 9999px; background: #fff; font-size: 13px; line-height: 20px; cursor: pointer; box-shadow: 0 1px 4px rgba(44,37,32,0.18); }
    .rc-chat-row:not(.is-mine) .rc-chat-reacts { right: 6px; }
    .rc-chat-row.is-mine .rc-chat-reacts { left: 6px; }
    .rc-pop { position: fixed; z-index: 90; transition: opacity 0.1s ease; }
    .rc-pop-react { display: flex; gap: 2px; padding: 5px 6px; border-radius: 9999px; background: #fff; box-shadow: 0 6px 24px rgba(44,37,32,0.18), 0 0 0 1px rgba(44,37,32,0.06); }
    .rc-pop-react button { width: 36px; height: 36px; padding: 0; border: 0; border-radius: 9999px; background: transparent; font-size: 22px; line-height: 1; cursor: pointer; transition: transform 0.12s ease, background 0.12s ease; }
    .rc-pop-react button:hover { transform: scale(1.22); }
    .rc-pop-react button.is-on { background: #FAEBDD; }
    .rc-pop-menu { display: flex; flex-direction: column; min-width: 170px; padding: 6px; border-radius: 12px; background: #fff; box-shadow: 0 6px 24px rgba(44,37,32,0.18), 0 0 0 1px rgba(44,37,32,0.06); }
    .rc-pop-menu button { display: flex; align-items: center; gap: 10px; width: 100%; text-align: left; padding: 8px 10px; border: 0; border-radius: 8px; background: transparent; font: 500 14px/1.2 'Inter', sans-serif; color: #2C2520; cursor: pointer; }
    .rc-pop-menu button svg { flex: none; color: #6B5F56; }
    .rc-pop-menu button:hover { background: #F6F1EA; }
    .rc-pop-menu button.is-danger, .rc-pop-menu button.is-danger svg { color: #B42318; }
    .rc-dialog-backdrop { position: absolute; inset: 0; z-index: 5; display: flex; align-items: center; justify-content: center; padding: 16px; background: rgba(44,37,32,0.35); }
    .rc-dialog { width: 100%; max-width: 320px; padding: 18px 16px 14px; border-radius: 14px; background: #fff; box-shadow: 0 16px 40px rgba(44,37,32,0.28); }
    .rc-dialog h3 { margin: 0 0 12px; font-family: 'Inter', sans-serif; font-size: 15px; font-weight: 700; color: #2C2520; text-align: center; }
    .rc-dialog-opt { display: flex; gap: 10px; align-items: flex-start; padding: 10px; border-radius: 10px; cursor: pointer; }
    .rc-dialog-opt:hover { background: #F8F4EE; }
    .rc-dialog-opt input { margin-top: 3px; accent-color: #D87C2E; flex: none; }
    .rc-dialog-opt strong { display: block; font-size: 14px; font-weight: 600; color: #2C2520; }
    .rc-dialog-opt small { display: block; margin-top: 2px; font-size: 12px; line-height: 1.4; color: #8A7860; }
    .rc-dialog-actions { display: flex; justify-content: flex-end; gap: 8px; margin-top: 12px; }
    .rc-dialog-actions button { padding: 8px 16px; border: 0; border-radius: 8px; background: transparent; font: 600 14px/1.2 'Inter', sans-serif; color: #C36720; cursor: pointer; }
    .rc-dialog-actions button:hover { background: #FAF3EA; }
    .rc-dialog-actions button.is-primary { background: #D87C2E; color: #fff; }
    .rc-dialog-actions button.is-primary:hover { background: #C36720; }
    .rc-chat-quote { display: flex; flex-direction: column; gap: 2px; max-width: 100%; margin: 0 0 -10px; padding: 0 0 12px; border: 0; background: none; text-align: left; cursor: pointer; font-family: inherit; }
    .rc-chat-row.is-mine .rc-chat-quote { align-items: flex-end; text-align: right; }
    .rc-chat-quote-label { display: inline-flex; align-items: center; gap: 4px; font-size: 11px; color: #8A7860; padding: 0 4px; }
    .rc-chat-quote-text { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; max-width: 100%; padding: 7px 12px 16px; border-radius: 16px; background: #F8F5F1; color: #9A8B7C; font-size: 13px; box-shadow: inset 0 0 0 1px rgba(44,37,32,0.06); line-height: 1.35; }
    .rc-chat-quote-text.is-unsent { font-style: italic; }
    .rc-chat-row.is-flash .rc-chat-bubble { animation: rc-flash 1.2s ease; }
    @keyframes rc-flash { 0%, 40% { box-shadow: 0 0 0 3px rgba(216,124,46,0.45); } 100% { box-shadow: 0 0 0 3px rgba(216,124,46,0); } }
    .rc-chat-replybar { display: flex; align-items: center; gap: 8px; padding: 8px 12px 0 16px; }
    .rc-chat-replybar div { flex: 1; min-width: 0; line-height: 1.3; }
    .rc-chat-replybar strong { display: block; font-size: 12px; font-weight: 600; color: #2C2520; }
    .rc-chat-replybar span { display: block; font-size: 12px; color: #8A7860; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .rc-chat-replybar button { flex: none; display: inline-flex; align-items: center; justify-content: center; width: 26px; height: 26px; padding: 0; border: 0; border-radius: 9999px; background: transparent; color: #8A7860; cursor: pointer; }
    .rc-chat-replybar button:hover { background: #F1ECE5; }
    .rc-chat-bubble.is-failed { background: #F6D7D3 !important; color: #8B2A1F !important; }
    .rc-chat-meta { font-size: 11px; color: #A09080; margin-top: 3px; padding: 0 4px; }
    .rc-chat-retry { border: 0; background: none; padding: 0; margin-left: 4px; color: #C36720; font-size: 11px; font-weight: 600; text-decoration: underline; cursor: pointer; }

    .rc-chat-foot { border-top: 1px solid rgba(44,37,32,0.08); }
    .rc-chat-compose { display: flex; align-items: flex-end; gap: 4px; padding: 10px 12px 10px 6px; }
    .rc-chat-compose textarea { flex: 1; resize: none; border: 0; outline: none; background: #F4F0EA; border-radius: 20px; padding: 9px 14px; font: inherit; font-size: 14px; line-height: 1.4; color: #2C2520; max-height: 120px; }
    .rc-chat-compose textarea:focus { box-shadow: 0 0 0 2px rgba(216,124,46,0.25); }
    .rc-chat-send { flex: none; display: inline-flex; align-items: center; justify-content: center; width: 38px; height: 38px; border: 0; border-radius: 9999px; background: transparent; color: #D87C2E; cursor: pointer; }
    .rc-chat-send:hover:not(:disabled) { background: #FAF3EA; }
    .rc-chat-send:disabled { color: #D8CFC4; cursor: default; }
`
