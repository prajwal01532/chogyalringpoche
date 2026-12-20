import { createContext, useCallback, useContext, useEffect, useState } from 'react'
import { api, getLocale, getToken, setToken } from './api'

// The signed-in website user (Student). Token from POST /auth/login etc., kept in localStorage.
const AuthContext = createContext(null)

export function AuthProvider({ children }) {
  const [student, setStudent] = useState(null)
  const [ready, setReady] = useState(!getToken())

  const refresh = useCallback(async () => {
    if (!getToken()) { setStudent(null); setReady(true); return null }
    try {
      const { student } = await api.get('/auth/me')
      setStudent(student)
      return student
    } catch {
      setStudent(null)
      return null
    } finally { setReady(true) }
  }, [])

  useEffect(() => {
    refresh()
    const out = () => setStudent(null)
    window.addEventListener('student-signed-out', out)
    return () => window.removeEventListener('student-signed-out', out)
  }, [refresh])

  /** Store the token from a sign-in response ({token, student}) */
  const signIn = useCallback((res) => {
    setToken(res.token)
    setStudent(res.student)
    setReady(true)
    navigator.serviceWorker?.controller?.postMessage({ type: 'token', token: res.token, api: import.meta.env.VITE_API_URL || '', locale: getLocale() })
  }, [])

  const signOut = useCallback(async () => {
    try { await api.post('/auth/logout') } catch { /* already gone */ }
    setToken(null)
    setStudent(null)
    navigator.serviceWorker?.controller?.postMessage({ type: 'token', token: null })
  }, [])

  return <AuthContext.Provider value={{ student, setStudent, ready, refresh, signIn, signOut }}>{children}</AuthContext.Provider>
}

export function useAuth() { return useContext(AuthContext) }
