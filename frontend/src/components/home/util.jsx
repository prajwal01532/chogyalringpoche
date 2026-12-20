import { Fragment, useEffect, useRef, useState } from 'react'

/** PHP nl2br(e($text)) */
export function nl2br(text) {
  const lines = String(text ?? '').split(/\r\n|\n\r|\n|\r/)
  return lines.map((line, i) => (
    <Fragment key={i}>{i > 0 && <><br />{'\n'}</>}{line}</Fragment>
  ))
}

/** onmouseover/onmouseout="this.style.x='…'" */
export function hoverStyle(over, out) {
  return {
    onMouseOver: (e) => { Object.assign(e.currentTarget.style, over) },
    onMouseOut: (e) => { Object.assign(e.currentTarget.style, out) },
  }
}

/**
 * Alpine `x-show` + default `x-transition`: opacity 0→1 and scale .95→1,
 * 150ms in / 75ms out, display:none when hidden. Returns a style object to merge.
 */
export function useXShow(show) {
  const [stage, setStage] = useState(show ? 'shown' : 'hidden')
  const first = useRef(true)
  useEffect(() => {
    if (first.current) { first.current = false; return }
    let raf1, raf2
    const timers = []
    if (show) {
      setStage('enter-start')
      raf1 = requestAnimationFrame(() => { raf2 = requestAnimationFrame(() => setStage('enter-end')) })
      timers.push(setTimeout(() => setStage('shown'), 170))
    } else {
      setStage('leave-start')
      raf1 = requestAnimationFrame(() => { raf2 = requestAnimationFrame(() => setStage('leave-end')) })
      timers.push(setTimeout(() => setStage('hidden'), 95))
    }
    return () => { cancelAnimationFrame(raf1); cancelAnimationFrame(raf2); timers.forEach(clearTimeout) }
  }, [show])

  const ease = 'cubic-bezier(0.4, 0, 0.2, 1)'
  switch (stage) {
    case 'hidden': return { display: 'none' }
    case 'enter-start': return { opacity: 0, transform: 'scale(0.95)', transition: `opacity 150ms ${ease}, transform 150ms ${ease}` }
    case 'enter-end': return { opacity: 1, transform: 'scale(1)', transition: `opacity 150ms ${ease}, transform 150ms ${ease}` }
    case 'leave-start': return { opacity: 1, transform: 'scale(1)', transition: `opacity 75ms ${ease}, transform 75ms ${ease}` }
    case 'leave-end': return { opacity: 0, transform: 'scale(0.95)', transition: `opacity 75ms ${ease}, transform 75ms ${ease}` }
    default: return {}
  }
}

export const ORANGE_FILTER = 'invert(56%) sepia(67%) saturate(638%) hue-rotate(346deg) brightness(97%) contrast(96%)'
