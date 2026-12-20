// Talks to the Laravel backend (routes/api.php, prefix /api/v1).
// Sends the chosen language (X-Locale) and, for signed-in users, the Sanctum token.

export const API_URL = (import.meta.env.VITE_API_URL || '').replace(/\/$/, '')
const TOKEN_KEY = 'student-token'

export function getToken() {
  try { return localStorage.getItem(TOKEN_KEY) } catch { return null }
}
export function setToken(token) {
  try { token ? localStorage.setItem(TOKEN_KEY, token) : localStorage.removeItem(TOKEN_KEY) } catch { /* private mode */ }
}
export function getLocale() {
  try { return localStorage.getItem('site-locale') === 'zh' ? 'zh' : 'en' } catch { return 'en' }
}

export class ApiError extends Error {
  constructor(status, data) {
    super((data && data.message) || `Request failed (${status})`)
    this.status = status
    this.data = data || {}
    this.errors = (data && data.errors) || {}
  }
  /** First validation message for a field, like Blade's @error('field') */
  first(field) {
    const e = this.errors[field]
    return Array.isArray(e) ? e[0] : e
  }
}

/** Absolute URL of a backend path (storage files, downloads). Frontend /images stay relative. */
export function backendUrl(path) {
  if (!path) return path
  if (/^(https?:|data:|blob:)/.test(path)) return path
  return API_URL + (path.startsWith('/') ? path : '/' + path)
}

export async function request(method, path, body, { params, signal } = {}) {
  let url = API_URL + '/api/v1' + path
  if (params) {
    const q = new URLSearchParams()
    Object.entries(params).forEach(([k, v]) => { if (v !== undefined && v !== null && v !== '') q.append(k, v) })
    const s = q.toString()
    if (s) url += (url.includes('?') ? '&' : '?') + s
  }
  const headers = { Accept: 'application/json', 'X-Locale': getLocale() }
  try { headers['X-Timezone'] = Intl.DateTimeFormat().resolvedOptions().timeZone } catch { /* ignore */ }
  const token = getToken()
  if (token) headers.Authorization = 'Bearer ' + token
  let payload
  if (body instanceof FormData) payload = body
  else if (body !== undefined) { headers['Content-Type'] = 'application/json'; payload = JSON.stringify(body) }

  const res = await fetch(url, { method, headers, body: payload, signal })
  let data = null
  const text = await res.text()
  if (text) { try { data = JSON.parse(text) } catch { data = { message: text } } }
  if (res.status === 401 && token) {
    setToken(null)
    window.dispatchEvent(new Event('student-signed-out'))
  }
  if (!res.ok) throw new ApiError(res.status, data)
  return data
}

export const api = {
  get: (path, opts) => request('GET', path, undefined, opts),
  post: (path, body, opts) => request('POST', path, body, opts),
  patch: (path, body, opts) => request('PATCH', path, body, opts),
  delete: (path, body, opts) => request('DELETE', path, body, opts),
}
