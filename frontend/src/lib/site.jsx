import { createContext, useContext } from 'react'
import { useApi } from './useApi'

// Site-wide settings from the admin panel (SiteContent), image paths already resolved to URLs.
const SiteContext = createContext({ settings: {}, loading: true })

export function SiteProvider({ children }) {
  const { data, loading, error, reload } = useApi('/site')
  return (
    <SiteContext.Provider value={{ settings: data?.settings || {}, vapidKey: data?.vapid_public_key, loading, error, reload }}>
      {children}
    </SiteContext.Provider>
  )
}

export function useSite() { return useContext(SiteContext) }
/** like SiteContent::getValue($key, $default) */
export function useSetting() {
  const { settings } = useSite()
  return (key, fallback = null) => (settings[key] !== undefined && settings[key] !== null && settings[key] !== '' ? settings[key] : fallback)
}
