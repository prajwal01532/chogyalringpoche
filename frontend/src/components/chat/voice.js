// partials/chat-voice.blade.php (script part): time format, waveform bars, microphone problems, the recorder.

export const fmt = (s) => { s = Math.max(0, Math.round(s || 0)); return Math.floor(s / 60) + ':' + String(s % 60).padStart(2, '0') }

// A fixed "waveform" per file (the same bars every time for the same URL)
export const bars = (seed, n) => {
  let h = 0; for (const c of String(seed)) h = (h * 31 + c.charCodeAt(0)) >>> 0
  return Array.from({ length: n }, (_, i) => { h = (h * 1103515245 + 12345) >>> 0; return 6 + ((h >>> 16) % 15) + (i % 7 === 3 ? 3 : 0) })
}

// Why the microphone can't be used: 'insecure' (http page), 'denied', 'missing', 'busy' or 'unsupported'
export function micProblem(err) {
  if (!window.isSecureContext) return 'insecure'
  if (!err) return (navigator.mediaDevices && navigator.mediaDevices.getUserMedia && window.MediaRecorder) ? null : 'unsupported'
  const name = err.name || ''
  if (name === 'NotAllowedError' || name === 'SecurityError' || name === 'PermissionDeniedError') return 'denied'
  if (name === 'NotFoundError' || name === 'OverconstrainedError' || name === 'DevicesNotFoundError') return 'missing'
  if (name === 'NotReadableError' || name === 'AbortError' || name === 'TrackStartError') return 'busy'
  return 'denied'
}

// The microphone: start() asks for permission, stop() gives back { file, duration }
export function voiceRecorder() {
  let rec = null, stream = null, chunks = [], started = 0, timer = null, mime = ''
  const cleanup = () => {
    clearInterval(timer); timer = null
    if (stream) stream.getTracks().forEach(t => t.stop())
    rec = null; stream = null
  }
  return {
    supported: !!(navigator.mediaDevices && navigator.mediaDevices.getUserMedia && window.MediaRecorder),
    async start(onTick) {
      stream = await navigator.mediaDevices.getUserMedia({ audio: true })
      mime = ['audio/webm;codecs=opus', 'audio/webm', 'audio/mp4', 'audio/ogg;codecs=opus'].find(t => MediaRecorder.isTypeSupported(t)) || ''
      rec = new MediaRecorder(stream, mime ? { mimeType: mime } : {})
      chunks = []
      rec.ondataavailable = (e) => { if (e.data && e.data.size) chunks.push(e.data) }
      rec.start(250)
      started = Date.now()
      timer = setInterval(() => onTick && onTick((Date.now() - started) / 1000), 200)
    },
    stop() {
      return new Promise((resolve) => {
        if (!rec) return resolve(null)
        const secs = (Date.now() - started) / 1000
        rec.onstop = () => {
          const type = (rec && rec.mimeType) || mime || 'audio/webm'
          const ext = type.includes('mp4') ? 'm4a' : (type.includes('ogg') ? 'ogg' : 'webm')
          const blob = new Blob(chunks, { type: type.split(';')[0] })
          cleanup()
          resolve({ file: new File([blob], 'voice-message.' + ext, { type: type.split(';')[0] }), duration: Math.max(1, Math.round(secs)) })
        }
        rec.stop()
      })
    },
    cancel() {
      if (rec && rec.state !== 'inactive') { rec.onstop = null; try { rec.stop() } catch { /* ignore */ } }
      cleanup()
    },
  }
}

// partials/chat-voice.blade.php (style part)
export const VOICE_CSS = `
    /* Voice / audio player (pill), like Messenger */
    .vp { display: inline-flex; align-items: center; gap: 10px; width: 230px; max-width: 100%; padding: 8px 12px 8px 8px; border-radius: 18px; background: #F1ECE5; color: #2C2520; }
    .is-mine .vp { background: #D87C2E; color: #fff; }
    .vp-btn { flex: none; display: inline-flex; align-items: center; justify-content: center; width: 32px; height: 32px; padding: 0; border: 0; border-radius: 9999px; background: #fff; color: #D87C2E; cursor: pointer; box-shadow: 0 1px 3px rgba(44,37,32,0.15); }
    .vp-btn:hover { transform: scale(1.06); }
    .vp-wave { flex: 1; min-width: 0; height: 28px; display: flex; align-items: center; gap: 2px; cursor: pointer; }
    .vp-wave i { flex: 1; min-width: 2px; max-width: 4px; border-radius: 2px; background: currentColor; opacity: 0.35; transition: opacity 0.15s ease; }
    .vp-wave i.on { opacity: 1; }
    .vp-time { flex: none; min-width: 32px; text-align: right; font-size: 12px; font-variant-numeric: tabular-nums; opacity: 0.9; }
    .vp-name { display: block; max-width: 230px; margin-top: 3px; padding: 0 6px; font-size: 11px; color: #8A7860; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .is-mine .vp-name { margin-left: auto; text-align: right; }
    .vp.is-failed { opacity: 0.7; }
    /* Recording bar */
    .vrec { display: flex; align-items: center; gap: 8px; flex: 1; min-width: 0; height: 38px; padding: 0 6px 0 4px; border-radius: 20px; background: #FDECEA; color: #2C2520; }
    .vrec-cancel { flex: none; display: inline-flex; align-items: center; justify-content: center; width: 30px; height: 30px; padding: 0; border: 0; border-radius: 9999px; background: transparent; color: #8A7860; cursor: pointer; }
    .vrec-cancel:hover { background: rgba(0,0,0,0.06); }
    .vrec-dot { flex: none; width: 10px; height: 10px; border-radius: 9999px; background: #D33A2C; animation: vrec-pulse 1.2s ease-in-out infinite; }
    @keyframes vrec-pulse { 0%, 100% { opacity: 1; transform: scale(1); } 50% { opacity: 0.35; transform: scale(0.8); } }
    .vrec-time { font-size: 13px; font-weight: 600; font-variant-numeric: tabular-nums; }
    .vrec-label { flex: 1; min-width: 0; font-size: 12px; color: #8A7860; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .vrec-mic { flex: none; display: inline-flex; align-items: center; justify-content: center; width: 38px; height: 38px; padding: 0; border: 0; border-radius: 9999px; background: transparent; color: #D87C2E; cursor: pointer; }
    .vrec-mic:hover { background: #FAF3EA; }
`
