// student/partials/field.blade.php — one labelled input.
// Needs name, label; optional type, value/onChange, autoComplete, required (default true), help, formId, error (like @error).
export default function Field({ name, label, type = 'text', value = '', onChange, autoComplete, required = true, help, formId = 'x', error }) {
  const id = 'f-' + name + '-' + formId
  return (
    <div style={{ display: 'flex', flexDirection: 'column', gap: '6px' }}>
      <label htmlFor={id} style={{ fontSize: '11px', fontWeight: 600, letterSpacing: '0.08em', textTransform: 'uppercase', color: '#8A7860' }}>{label}</label>
      <input id={id} name={name} type={type} value={value ?? ''}
        onChange={onChange ? (e) => onChange(e.target.value) : undefined}
        readOnly={!onChange}
        required={required}
        autoComplete={autoComplete || undefined}
        style={{ width: '100%', padding: '12px 14px', border: '1px solid ' + (error ? '#B42318' : 'rgba(44,37,32,0.15)'), borderRadius: '10px', background: '#fff', fontSize: '14px', color: '#2C2520' }} />
      {help && (
        <p style={{ fontSize: '12px', color: '#8A7860', margin: 0 }}>{help}</p>
      )}
      {error && (
        <p style={{ fontSize: '12px', color: '#B42318', margin: 0 }}>{error}</p>
      )}
    </div>
  )
}

/**
 * Turns a failed API call into { field: message } like Laravel's $errors bag. Errors that are not about a
 * field (too many attempts, server error) are shown under `fallbackField`.
 */
export function errorsFrom(err, fallbackField) {
  const out = {}
  if (err && err.errors && Object.keys(err.errors).length) {
    Object.entries(err.errors).forEach(([k, v]) => { out[k] = Array.isArray(v) ? v[0] : v })
  } else if (fallbackField) {
    out[fallbackField] = (err && err.message) || 'Something went wrong. Please try again.'
  }
  return out
}

/** Where to go after a password sign-in without a course: the page a guest was sent away from (like redirect()->intended()). */
export function rememberIntended(path) {
  try { sessionStorage.setItem('student-intended', path) } catch { /* ignore */ }
}
export function takeIntended() {
  try {
    const v = sessionStorage.getItem('student-intended')
    sessionStorage.removeItem('student-intended')
    return v
  } catch { return null }
}
