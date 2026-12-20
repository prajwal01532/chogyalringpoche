// Replaces Laravel's session()->flash(): a message shown once on the next page.
// setFlash({ account_notice: '...' }) or setFlash({ sign_in_sent: 'email' }) / ({ purchase_success: true }) etc.
const KEY = 'site-flash'

export function setFlash(values) {
  try {
    const cur = JSON.parse(sessionStorage.getItem(KEY) || '{}')
    sessionStorage.setItem(KEY, JSON.stringify({ ...cur, ...values }))
  } catch { /* ignore */ }
}

/** Read and clear all flashed values (call once per page, e.g. in useState(() => takeFlash())). */
export function takeFlash() {
  try {
    const v = JSON.parse(sessionStorage.getItem(KEY) || '{}')
    sessionStorage.removeItem(KEY)
    return v
  } catch { return {} }
}
