import { createContext, useCallback, useContext, useMemo, useState } from 'react'
import en from '../i18n/en.json'
import zh from '../i18n/zh.json'

// Same files as Laravel's lang/en/site.php and lang/zh/site.php
// (exported by scripts/export-translations.sh). t('site.nav.about') works like __('site.nav.about').
const DICTS = { en, zh }
const LocaleContext = createContext(null)

function lookup(dict, key) {
  return key.split('.').reduce((o, k) => (o && typeof o === 'object' ? o[k] : undefined), dict)
}

export function translate(locale, key, replace) {
  let v = lookup(DICTS[locale], key)
  if (v === undefined && locale !== 'en') v = lookup(DICTS.en, key)
  if (v === undefined) return key
  if (typeof v === 'string' && replace) {
    Object.entries(replace).forEach(([k, val]) => {
      v = v.split(':' + k).join(val)
    })
  }
  return v
}

export function LocaleProvider({ children }) {
  const [locale, setLocaleState] = useState(() => {
    try { return localStorage.getItem('site-locale') === 'zh' ? 'zh' : 'en' } catch { return 'en' }
  })
  const setLocale = useCallback((l) => {
    const next = l === 'zh' ? 'zh' : 'en'
    try { localStorage.setItem('site-locale', next) } catch { /* ignore */ }
    document.documentElement.lang = next
    setLocaleState(next)
  }, [])
  const value = useMemo(() => ({
    locale,
    setLocale,
    t: (key, replace) => translate(locale, key, replace),
    /** like Lang::has() */
    has: (key) => lookup(DICTS[locale], key) !== undefined,
  }), [locale, setLocale])
  return <LocaleContext.Provider value={value}>{children}</LocaleContext.Provider>
}

export function useLocale() { return useContext(LocaleContext) }
export function useT() { return useContext(LocaleContext).t }
