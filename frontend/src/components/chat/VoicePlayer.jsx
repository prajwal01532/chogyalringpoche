import { useEffect, useMemo, useRef, useState } from 'react'
import { bars as makeBars, fmt } from './voice'

// partials/chat-voice-player.blade.php + window.chatVoicePlayer (partials/chat-voice.blade.php)
// A Messenger-style player: play / pause / replay, tap the wave to jump. Only one plays at a time.
export default function VoicePlayer({ url, duration, name }) {
  const audioRef = useRef(null)
  const [playing, setPlaying] = useState(false)
  const [cur, setCur] = useState(0)
  const [dur, setDur] = useState(Number(duration) || 0)
  const [failed, setFailed] = useState(false)
  // Seeded by the address without its query, so a signed URL keeps the same bars
  const bars = useMemo(() => makeBars(String(url || '').split('?')[0], 26), [url])

  useEffect(() => {
    const a = new Audio()
    audioRef.current = a
    let fixing = false
    a.preload = 'metadata'
    a.src = url
    const setD = () => { if (isFinite(a.duration) && a.duration > 0) setDur(a.duration) }
    a.addEventListener('loadedmetadata', () => {
      setD()
      // Recorded WebM has no length in it: ask the browser to work it out (then back to the start)
      if (!isFinite(a.duration)) { fixing = true; a.currentTime = 1e101 }
    })
    a.addEventListener('durationchange', setD)
    a.addEventListener('timeupdate', () => {
      if (fixing) { fixing = false; a.currentTime = 0; setD(); return }
      setCur(a.currentTime)
    })
    a.addEventListener('play', () => setPlaying(true))
    a.addEventListener('pause', () => setPlaying(false))
    a.addEventListener('ended', () => { setPlaying(false); setCur(0); a.currentTime = 0 }) // ready to replay
    a.addEventListener('error', () => { setFailed(true); setPlaying(false) })
    const onOther = (e) => { if (e.detail !== a && !a.paused) a.pause() }
    window.addEventListener('chat-audio-play', onOther) // only one plays at a time
    return () => { a.pause(); window.removeEventListener('chat-audio-play', onOther); a.src = '' }
  }, [url])

  const toggle = () => {
    const a = audioRef.current; if (!a) return
    if (a.paused) {
      window.dispatchEvent(new CustomEvent('chat-audio-play', { detail: a }))
      a.play().catch(() => setFailed(true))
    } else a.pause()
  }
  const seek = (e) => {
    const a = audioRef.current; if (!a) return
    const r = e.currentTarget.getBoundingClientRect()
    const f = Math.min(1, Math.max(0, (e.clientX - r.left) / r.width))
    if (!dur) return
    try { a.currentTime = f * dur; setCur(a.currentTime) } catch { /* ignore */ }
    if (a.paused) toggle()
  }
  const pct = dur ? Math.min(100, (cur / dur) * 100) : 0
  const label = (playing || cur > 0) ? fmt(cur) : (dur ? fmt(dur) : '0:00')

  return (
    <>
      <div className={'vp' + (failed ? ' is-failed' : '')}>
        <button type="button" className="vp-btn" onClick={(e) => { e.stopPropagation(); toggle() }} aria-label={playing ? 'Pause' : 'Play'}>
          {!playing && <svg viewBox="0 0 24 24" width="14" height="14" fill="currentColor"><path d="M8 5.5v13a1 1 0 001.5.86l10.4-6.5a1 1 0 000-1.72L9.5 4.64A1 1 0 008 5.5z"/></svg>}
          {playing && <svg viewBox="0 0 24 24" width="14" height="14" fill="currentColor"><rect x="6" y="5" width="4" height="14" rx="1"/><rect x="14" y="5" width="4" height="14" rx="1"/></svg>}
        </button>
        <div className="vp-wave" onClick={(e) => { e.stopPropagation(); seek(e) }}>{bars.map((h, i) => <i key={i} style={{ height: h + 'px' }} className={(i + 0.5) / bars.length * 100 <= pct ? 'on' : undefined}></i>)}</div>
        <span className="vp-time">{label}</span>
      </div>
      {!!name && <span className="vp-name" title={name}>🎵 {name}</span>}
    </>
  )
}
