#!/usr/bin/env python3
"""
Builds public/css/theme-dark.css: the site's dark theme.

The site is designed in light colours that are written straight into the markup
(Tailwind classes such as bg-[#FDFBF7], inline style="color: #2C2520", and small
<style> blocks in some views). Rather than rewriting every page, this script reads
those colours and writes a matching rule for each one that only applies when
<html data-theme="dark"> is set (the header toggle sets it).

Light backgrounds become dark surfaces, dark text becomes light text, hairline
borders become light hairlines. Brand colours (orange, red, green), white text and
photos are left alone.

Run it again after a design change, and after `npm run build`:

    python3 scripts/build-dark-theme.py
"""
import glob
import json
import os
import re

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
OUT = os.path.join(ROOT, 'public', 'css', 'theme-dark.css')
DARK = 'html[data-theme="dark"]'

# ── Dark palette ──────────────────────────────────────────────
PAGE = '#14110E'      # page background
ALT = '#1A1613'       # alternate section background, header
SURFACE = '#201B17'   # cards (were white)
SURFACE2 = '#29231E'  # soft fills inside cards
TINT = '#33261B'      # warm orange tints
TEXT = '#EFE8DF'
TEXT2 = '#C8BDB1'
TEXT3 = '#9D9185'
LINE = 'rgba(255,255,255,0.10)'

PAGE_BGS = {'fdfbf7', 'f7f1e8', 'f7f3ee', 'f5f1ea'}
ALT_BGS = {'faf8f5', 'f8f2ea', 'f4f0ea'}
WHITE_BGS = {'ffffff', 'fffbf7', 'fffdf9', 'fffcf8'}

NAMED = {
    'var(--color-white)': 'ffffff', 'white': 'ffffff', '#fff': 'ffffff',
    'var(--color-black)': '000000', 'black': '000000',
    'var(--color-primary-50)': 'fdfbf7', 'var(--color-primary-100)': 'f5f1ea',
    'var(--color-primary-200)': 'e8dfd1', 'var(--color-primary-300)': 'dccda8',
    'var(--color-primary-700)': '54473d', 'var(--color-primary-800)': '423933',
    'var(--color-primary-900)': '2c2520', 'var(--color-cream)': 'fdfbf7',
    'var(--color-gray-200)': 'e5e7eb', 'var(--color-gray-400)': '9ca3af',
}

COLOR_RE = re.compile(
    r'#[0-9a-fA-F]{8}\b|#[0-9a-fA-F]{6}\b|#[0-9a-fA-F]{3}\b'
    r'|rgba?\(\s*\d+\s*,\s*\d+\s*,\s*\d+\s*(?:,\s*[\d.]+\s*)?\)'
    r'|rgb\(\s*\d+\s+\d+\s+\d+\s*(?:/\s*[\d.%]+\s*)?\)'
    r'|okl(?:ab|ch)\([^)]*\)'
    r'|var\(--color-[a-z0-9-]+\)|\bwhite\b|\bblack\b'
)


def oklab_to_rgb(L, a, b):
    l_ = (L + 0.3963377774 * a + 0.2158037573 * b) ** 3
    m_ = (L - 0.1055613458 * a - 0.0638541728 * b) ** 3
    s_ = (L - 0.0894841775 * a - 1.2914855480 * b) ** 3
    lin = (4.0767416621 * l_ - 3.3077115913 * m_ + 0.2309699292 * s_,
           -1.2684380046 * l_ + 2.6097574011 * m_ - 0.3413193965 * s_,
           -0.0041960863 * l_ - 0.7034186147 * m_ + 1.7076147010 * s_)
    def enc(c):
        c = max(0.0, min(1.0, c))
        return round(255 * (12.92 * c if c <= 0.0031308 else 1.055 * c ** (1 / 2.4) - 0.055))
    return tuple(enc(c) for c in lin)


def parse(tok):
    """→ (r, g, b, alpha) or None."""
    t = tok.strip()
    low = t.lower()
    if low in NAMED:
        h = NAMED[low]
        return int(h[0:2], 16), int(h[2:4], 16), int(h[4:6], 16), 1.0
    if low.startswith('var('):
        return None
    if low.startswith('okl'):
        inner = t[t.index('(') + 1:-1]
        alpha = 1.0
        if '/' in inner:
            inner, al = inner.split('/')
            alpha = float(al.strip().rstrip('%')) / (100 if al.strip().endswith('%') else 1)
        v = inner.split()
        L = float(v[0].rstrip('%')) / (100 if v[0].endswith('%') else 1)
        if low.startswith('oklch'):
            import math
            C, H = float(v[1]), float(v[2])
            A, B = C * math.cos(math.radians(H)), C * math.sin(math.radians(H))
        else:
            A, B = float(v[1]), float(v[2])
        r, g, b = oklab_to_rgb(L, A, B)
        return r, g, b, alpha
    if t.startswith('#'):
        h = t[1:]
        if len(h) == 3:
            h = ''.join(c * 2 for c in h)
        a = int(h[6:8], 16) / 255 if len(h) == 8 else 1.0
        return int(h[0:2], 16), int(h[2:4], 16), int(h[4:6], 16), a
    nums = re.findall(r'[\d.]+%?', t)
    r, g, b = (int(float(n)) for n in nums[:3])
    a = 1.0
    if len(nums) > 3:
        a = float(nums[3].rstrip('%')) / (100 if nums[3].endswith('%') else 1)
    return r, g, b, a


def lum(r, g, b):
    def ch(c):
        c /= 255
        return c / 12.92 if c <= 0.03928 else ((c + 0.055) / 1.055) ** 2.4
    return 0.2126 * ch(r) + 0.7152 * ch(g) + 0.0722 * ch(b)


def with_alpha(hexcol, a):
    if a >= 0.999:
        return hexcol
    h = hexcol.lstrip('#')
    return 'rgba(%d,%d,%d,%.3g)' % (int(h[0:2], 16), int(h[2:4], 16), int(h[4:6], 16), a)


def map_color(tok, kind):
    """Dark equivalent of one colour, or None to leave it alone."""
    p = parse(tok)
    if not p:
        return None
    r, g, b, a = p
    hx = '%02x%02x%02x' % (r, g, b)
    chroma = (max(r, g, b) - min(r, g, b)) / 255
    L = lum(r, g, b)
    ink = (r, g, b) in {(44, 37, 32), (47, 42, 38), (90, 75, 58), (0, 0, 0), (12, 12, 12)}

    if kind == 'bg':
        if a < 0.999 and ink:          # faint dark wash on a light page
            return 'rgba(255,255,255,%.3g)' % min(a * 0.9, 0.2)
        if L < 0.6:
            return None                # dark or brand-coloured backgrounds stay
        if hx in PAGE_BGS:
            return with_alpha(PAGE, a)
        if hx in ALT_BGS:
            return with_alpha(ALT, a)
        if hx in WHITE_BGS:
            return with_alpha(SURFACE, a)
        if chroma > 0.075:
            return with_alpha(TINT, a)
        return with_alpha(SURFACE2, a)

    if kind == 'text':
        if chroma > 0.3:
            return None                # orange, red, green… keep
        if a < 0.999 and ink:
            return 'rgba(239,232,223,%.3g)' % max(a, 0.35)
        if L > 0.6:
            return None                # already light (white text on photos/buttons)
        if L < 0.05:
            return with_alpha(TEXT, a)
        if L < 0.15:
            return with_alpha(TEXT2, a)
        return with_alpha(TEXT3, a)

    if kind == 'line':
        if chroma > 0.3:
            return None
        if ink or L < 0.05:
            if a < 0.999:
                return 'rgba(255,255,255,%.3g)' % min(a + 0.03, 0.22)
            return 'rgba(255,255,255,0.55)'   # solid dark outline (outline buttons)
        if L > 0.6:
            if hx == 'ffffff' and a < 0.999:
                return None                   # white hairlines on photos
            return LINE
        return None
    return None


def kind_of(prop):
    prop = prop.strip().lower()
    if prop in ('background', 'background-color', 'background-image') or prop.startswith('--tw-gradient-'):
        return 'bg'
    if prop in ('color', 'fill', '-webkit-text-fill-color', 'caret-color', 'text-decoration-color'):
        return 'text'
    if prop.startswith('border') or prop.startswith('outline') or prop in ('box-shadow', '--tw-ring-color', '--tw-shadow-color', 'stroke', 'column-rule-color', 'scrollbar-color'):
        return 'line'
    return None


def map_shadow(value):
    """Hairline rings (0 0 0 1px …) turn light; soft drop shadows turn black."""
    segs, depth, cur = [], 0, ''
    for ch in value:
        depth += ch == '('
        depth -= ch == ')'
        if ch == ',' and depth == 0:
            segs.append(cur)
            cur = ''
        else:
            cur += ch
    segs.append(cur)
    changed = False
    out = []
    for seg in segs:
        ring = re.match(r'\s*(inset\s+)?0(px)?\s+0(px)?\s+0(px)?\s+[\d.]+px', seg)
        def sub(m):
            nonlocal changed
            p = parse(m.group(0))
            if not p:
                return m.group(0)
            r, g, b, a = p
            if (max(r, g, b) - min(r, g, b)) / 255 > 0.3 or lum(r, g, b) > 0.6:
                return m.group(0)
            changed = True
            if ring:
                return 'rgba(255,255,255,%.3g)' % min(a + 0.03, 0.22)
            return 'rgba(0,0,0,%.3g)' % min(a * 3, 0.6)
        out.append(COLOR_RE.sub(sub, seg))
    return ','.join(out) if changed else None


def map_value(prop, value):
    if prop.strip().lower() in ('box-shadow', '--tw-shadow', '--tw-ring-shadow'):
        return map_shadow(value)
    k = kind_of(prop)
    if not k:
        return None
    changed = False

    def sub(m):
        nonlocal changed
        new = map_color(m.group(0), k)
        if new is None:
            return m.group(0)
        changed = True
        return new

    out = COLOR_RE.sub(sub, value)
    return out if changed else None


def split_decls(body):
    decls, depth, cur = [], 0, ''
    for ch in body:
        if ch == '(':
            depth += 1
        elif ch == ')':
            depth -= 1
        if ch == ';' and depth == 0:
            decls.append(cur)
            cur = ''
        else:
            cur += ch
    if cur.strip():
        decls.append(cur)
    return decls


def blocks(css):
    """Yield (prelude, body) for each top-level block, with nesting intact in body."""
    i, n = 0, len(css)
    while i < n:
        j = css.find('{', i)
        if j < 0:
            return
        prelude = css[i:j].strip()
        depth, k = 1, j + 1
        while k < n and depth:
            if css[k] == '{':
                depth += 1
            elif css[k] == '}':
                depth -= 1
            k += 1
        yield prelude, css[j + 1:k - 1]
        i = k


def strip_comments(css):
    return re.sub(r'/\*.*?\*/', '', css, flags=re.S)


def prefix_selector(sel):
    parts = [s.strip() for s in sel.split(',') if s.strip()]
    out = []
    for s in parts:
        if s.startswith(':root') or s.startswith('html'):
            out.append(DARK + s[4:] if s.startswith('html') else DARK)
        else:
            out.append(DARK + ' ' + s)
    return ', '.join(out)


def convert(css, nest=0):
    """Dark-mode copy of the rules in css that set mappable colours."""
    out = []
    for prelude, body in blocks(strip_comments(css)):
        if not prelude or prelude.startswith('@keyframes') or prelude.startswith('@font-face') or prelude.startswith('@property') or prelude.startswith('@-webkit-keyframes'):
            continue
        if prelude.startswith('@'):
            inner = convert(body, nest + 1)
            if inner.strip():
                out.append('%s {\n%s}\n' % (prelude, inner))
            continue
        if 'data-theme' in prelude or 'theme-toggle' in prelude:
            continue              # already written for a specific theme
        nested = ''
        if '{' in body:           # nested CSS: selector { @media … { … } } or { &:hover { … } }
            flat = ''
            for np, nb in blocks(body):
                if np.startswith('@'):
                    nested += '%s { %s { %s } }\n' % (np, prelude, nb)
                else:
                    nested += '%s { %s }\n' % (np.replace('&', prelude), nb)
            body = re.sub(r'[^;{}]*\{[^{}]*(\{[^{}]*\}[^{}]*)*\}', '', body)
            nested = convert(nested, nest + 1)
        new = []
        for d in split_decls(body):
            if ':' not in d:
                continue
            prop, val = d.split(':', 1)
            imp = '!important' in val
            val = val.replace('!important', '').strip()
            mv = map_value(prop, val)
            if mv:
                new.append('%s: %s%s' % (prop.strip(), mv, ' !important' if imp else ''))
        if new:
            out.append('%s { %s; }\n' % (prefix_selector(prelude), '; '.join(new)))
        out.append(nested)
    return ''.join(out)


# ── 1. Tailwind build (keeps each rule in its own cascade layer) ──
def tailwind_css():
    manifest = json.load(open(os.path.join(ROOT, 'public', 'build', 'manifest.json')))
    css_file = manifest['resources/css/app.css']['file']
    return open(os.path.join(ROOT, 'public', 'build', css_file)).read()


def load_theme_colors(css):
    """Resolve var(--color-…) from Tailwind's theme layer so every palette colour is understood."""
    for name, val in re.findall(r'(--color-[a-z0-9-]+)\s*:\s*([^;}]+)', css):
        val = val.strip()
        key = 'var(%s)' % name
        if key in NAMED:
            continue
        if re.fullmatch(r'#[0-9a-fA-F]{3,8}|okl(?:ab|ch)\([^)]*\)|rgba?\([^)]*\)', val):
            p = parse(val)
            if p:
                NAMED[key] = '%02x%02x%02x' % p[:3]


def layered(css):
    out = []
    for prelude, body in blocks(strip_comments(css)):
        m = re.match(r'@layer\s+(base|components|utilities)$', prelude)
        if m:
            conv = convert(body)
            if conv.strip():
                out.append('@layer %s {\n%s}\n' % (m.group(1), conv))
    return ''.join(out)


# ── 2. <style> blocks inside Blade views ──
def view_styles():
    out = []
    for path in sorted(glob.glob(os.path.join(ROOT, 'resources', 'views', '**', '*.blade.php'), recursive=True)):
        if '/filament/' in path or '/vendor/' in path:
            continue
        src = open(path, encoding='utf-8').read()
        for css in re.findall(r'<style[^>]*>(.*?)</style>', src, flags=re.S):
            css = re.sub(r'\{\{.*?\}\}|@(?:if|endif|else|foreach|endforeach)\b[^\n]*', '', css)
            conv = convert(css)
            if conv.strip():
                out.append('/* %s */\n%s' % (os.path.relpath(path, ROOT), conv))
    return ''.join(out)


# ── 3. style="…" attributes and SVG fill/stroke attributes ──
def inline_styles():
    pairs = set()
    attrs = set()
    for path in glob.glob(os.path.join(ROOT, 'resources', 'views', '**', '*.blade.php'), recursive=True):
        if '/filament/' in path:
            continue
        src = open(path, encoding='utf-8').read()
        for m in re.finditer(r'([a-z-]+)(\s*:\s*)(#[0-9A-Fa-f]{3,8}\b|rgba?\([^)]*\)|white\b)', src):
            prop = m.group(1)
            if prop.endswith('background') or prop.endswith('color') or prop.startswith('border') or prop in ('fill', 'stroke', 'outline'):
                if kind_of(prop):
                    pairs.add((prop, m.group(2), m.group(3)))
        for m in re.finditer(r'(background(?:-image)?)(\s*:\s*)((?:linear|radial)-gradient\((?:[^()]|\([^()]*\))*\))', src):
            if '{{' not in m.group(3) and '"' not in m.group(3):
                pairs.add((m.group(1), m.group(2), m.group(3)))
        for m in re.finditer(r'\b(fill|stroke)="(#[0-9A-Fa-f]{3,8})"', src):
            attrs.add((m.group(1), m.group(2)))

    rules = []
    for prop, sep, col in sorted(pairs):
        mv = map_value(prop, col)
        if not mv:
            continue
        # The colour as written, and as the browser re-writes it ("rgb(91, 82, 74)") once a script
        # touches the element's style (hover effects, scroll shadows…).
        needles = ['%s%s%s' % (prop, sep, col)]
        pc = parse(col) if not col.startswith(('linear', 'radial')) else None
        if pc:
            r_, g_, b_, a_ = pc
            ser = 'rgb(%d, %d, %d)' % (r_, g_, b_) if a_ >= 0.999 else 'rgba(%d, %d, %d, %s)' % (r_, g_, b_, ('%g' % a_))
            needles.append('%s: %s' % (prop, ser))
        sels = []
        for needle in dict.fromkeys(needles):
            sel1 = '%s [style*="%s" i]' % (DARK, needle)
            if prop == 'color':  # "color: X" also sits inside "background-color: X" / "border-color: X"
                sel1 += ':not([style*="background-%s" i]):not([style*="border-%s" i])' % (needle, needle)
            sels.append(sel1)
        sel = ', '.join(sels)
        target = 'background-color' if prop == 'background' and mv.startswith(('#', 'rgb')) else prop
        if prop == 'background' and not mv.startswith(('#', 'rgb')):
            target = 'background'
        rules.append('%s { %s: %s !important; }\n' % (sel, target, mv))
    for prop, col in sorted(attrs):
        k = 'line' if prop == 'stroke' else 'text'
        mv = map_color(col, 'bg' if (prop, col.lower()) in () else k)
        # light SVG tracks (e.g. progress rings) read as a background
        p = parse(col)
        if p and lum(*p[:3]) > 0.6 and (max(p[:3]) - min(p[:3])) / 255 < 0.3:
            mv = TINT if prop == 'stroke' else SURFACE2
        if mv:
            rules.append('%s [%s="%s" i] { %s: %s; }\n' % (DARK, prop, col, prop, mv))
    return ''.join(rules)


HEADER = '''/*
 * Dark theme — generated by scripts/build-dark-theme.py. Do not edit by hand:
 * change the script (or the light design) and run it again.
 * Active when <html data-theme="dark">; the toggle in the header sets it.
 */
%(d)s { color-scheme: dark; background-color: %(page)s; }
%(d)s body { background-color: %(page)s; color: %(text)s; }
%(d)s ::selection { background: rgba(216,124,46,0.35); color: #fff; }
%(d)s img[src*="Vector.svg"] { filter: invert(1) hue-rotate(180deg) brightness(1.08); }
%(d)s input, %(d)s textarea, %(d)s select { background-color: %(surface)s; color: %(text)s; border-color: %(line)s; }
%(d)s input::placeholder, %(d)s textarea::placeholder { color: %(text3)s; }
%(d)s .prose { --tw-prose-body: %(text2)s; --tw-prose-headings: %(text)s; --tw-prose-bold: %(text)s; --tw-prose-links: #E39A57; --tw-prose-quotes: %(text2)s; --tw-prose-hr: %(line)s; }
@layer base {
%(d)s h1, %(d)s h2, %(d)s h3, %(d)s h4, %(d)s h5, %(d)s h6, %(d)s .section-heading, %(d)s .font-serif, %(d)s .font-cormorant { color: %(text)s; }
%(d)s p, %(d)s .body-text, %(d)s li, %(d)s td, %(d)s th, %(d)s label, %(d)s dt, %(d)s dd { color: %(text2)s; }
}
''' % {'d': DARK, 'page': PAGE, 'text': TEXT, 'text2': TEXT2, 'text3': TEXT3, 'surface': SURFACE, 'line': LINE}

if __name__ == '__main__':
    css = HEADER
    tw = tailwind_css()
    load_theme_colors(tw)
    css += '\n/* ── Tailwind classes ── */\n' + layered(tw)
    css += '\n/* ── <style> blocks in views ── */\n' + view_styles()
    css += '\n/* ── style="…" attributes ── */\n' + inline_styles()
    os.makedirs(os.path.dirname(OUT), exist_ok=True)
    open(OUT, 'w').write(css)
    print('wrote %s (%d rules, %.1f KB)' % (os.path.relpath(OUT, ROOT), css.count('{') - css.count('@'), len(css) / 1024))
