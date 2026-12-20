import { useEffect, useRef, useState } from 'react'
import { useLocale } from '../lib/i18n'

// livewire/components/language-switcher.blade.php
export default function LanguageSwitcher() {
  const { locale: currentLocale, setLocale } = useLocale()
  const [open, setOpen] = useState(false)
  const ref = useRef(null)

  useEffect(() => {
    if (!open) return
    const onDoc = (e) => { if (ref.current && !ref.current.contains(e.target)) setOpen(false) }
    document.addEventListener('mousedown', onDoc)
    return () => document.removeEventListener('mousedown', onDoc)
  }, [open])

  const switchLocale = (l) => { setLocale(l); setOpen(false) }
  const check = (
    <svg className="w-3.5 h-3.5 text-[#D87C2E]" fill="none" stroke="currentColor" strokeWidth="2.5" viewBox="0 0 24 24">
      <path strokeLinecap="round" strokeLinejoin="round" d="M4.5 12.75l6 6 9-13.5" />
    </svg>
  )

  return (
    <div>
      {/* Mobile View: Side-by-side language selector (English | 中文) */}
      <div className="md:hidden flex items-center gap-1.5 px-3 py-1.5 rounded-full border border-[rgba(44,37,32,0.15)] bg-[#FFFBF7]/90 shadow-xs text-xs font-semibold tracking-wider text-[#2C2520]" style={{ fontFamily: "'Inter', sans-serif" }}>
        <button onClick={() => switchLocale('en')} type="button"
          className={'transition-colors border-none bg-transparent cursor-pointer px-1 py-0.5 rounded ' + (currentLocale === 'en' ? 'text-[#D87C2E] font-bold' : 'text-[#7E7367] hover:text-[#D87C2E]')}>
          English
        </button>
        <span className="text-[#2C2520]/25 font-normal select-none">|</span>
        <button onClick={() => switchLocale('zh')} type="button"
          className={'transition-colors border-none bg-transparent cursor-pointer px-1 py-0.5 rounded ' + (currentLocale === 'zh' ? 'text-[#D87C2E] font-bold' : 'text-[#7E7367] hover:text-[#D87C2E]')}>
          中文
        </button>
      </div>

      {/* Desktop View: Dropdown Menu */}
      <div ref={ref} className="hidden md:inline-block relative text-left">
        <button onClick={() => setOpen(!open)} type="button"
          className="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-[rgba(44,37,32,0.12)] bg-[#FFFBF7]/60 text-xs font-semibold uppercase tracking-wider text-[#2C2520] hover:text-[#D87C2E] hover:border-[#D87C2E]/30 transition-all duration-200 cursor-pointer"
          style={{ fontFamily: "'Inter', sans-serif" }}>
          <span>{currentLocale === 'en' ? 'EN' : 'CH'}</span>
          <svg className={'w-3 h-3 text-[#7E7367] transition-transform duration-200' + (open ? ' rotate-180 text-[#D87C2E]' : '')} fill="none" stroke="currentColor" strokeWidth="2.5" viewBox="0 0 24 24">
            <path strokeLinecap="round" strokeLinejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
          </svg>
        </button>

        {open && (
          <div className="absolute right-0 mt-2 w-36 origin-top-right rounded-xl bg-[#F8F2EA] shadow-xl border border-[rgba(216,124,46,0.15)] focus:outline-none z-50 overflow-hidden py-1">
            <button onClick={() => switchLocale('en')}
              className="w-full text-left px-4 py-2.5 text-xs font-semibold uppercase tracking-wider text-[#2c2520] hover:text-[#D87C2E] hover:bg-[#FFFBF7] transition-all duration-150 border-none bg-transparent cursor-pointer flex items-center justify-between"
              style={{ fontFamily: "'Inter', sans-serif" }}>
              <span>English</span>
              {currentLocale === 'en' && check}
            </button>
            <button onClick={() => switchLocale('zh')}
              className="w-full text-left px-4 py-2.5 text-xs font-semibold tracking-wider text-[#2c2520] hover:text-[#D87C2E] hover:bg-[#FFFBF7] transition-all duration-150 border-none bg-transparent cursor-pointer flex items-center justify-between"
              style={{ fontFamily: "'Inter', sans-serif" }}>
              <span>中文 (繁體)</span>
              {currentLocale === 'zh' && check}
            </button>
          </div>
        )}
      </div>
    </div>
  )
}
