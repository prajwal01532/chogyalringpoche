// React drops style values that contain "!important" (style.color = 'x !important' is ignored by the browser),
// so the Blade views' style="color: #ffffff !important;" is applied with setProperty(..., 'important') instead.
// Usage: <h3 ref={important({ color: '#ffffff' })}>
export function important(styles) {
  return (el) => {
    if (!el) return
    Object.entries(styles).forEach(([prop, value]) => el.style.setProperty(prop, value, 'important'))
  }
}
