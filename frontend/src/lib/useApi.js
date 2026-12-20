import { useCallback, useEffect, useState } from 'react'
import { api } from './api'
import { useLocale } from './i18n'

/** Load JSON from the API; reloads when the path, params or language change. */
export function useApi(path, params) {
  const { locale } = useLocale()
  const key = path ? path + JSON.stringify(params || {}) : null
  const [state, setState] = useState({ data: null, loading: !!path, error: null })
  const [tick, setTick] = useState(0)
  const reload = useCallback(() => setTick((t) => t + 1), [])

  useEffect(() => {
    if (!path) return
    const ctrl = new AbortController()
    setState((s) => ({ ...s, loading: true, error: null }))
    api.get(path, { params, signal: ctrl.signal })
      .then((data) => setState({ data, loading: false, error: null }))
      .catch((error) => { if (error.name !== 'AbortError') setState({ data: null, loading: false, error }) })
    return () => ctrl.abort()
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, [key, locale, tick])

  return { ...state, reload, setData: (data) => setState((s) => ({ ...s, data: typeof data === 'function' ? data(s.data) : data })) }
}
