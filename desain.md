# Design System — "Paper & Ink"

Design spec extracted from the Arka Pradana portfolio. Copy-paste ready for any project (vanilla, React, Next, Astro).

**One-line identity:** warm paper background, near-black ink, one electric blue accent, mono type for metadata, tight display type for headlines.

---

## 1. Principles

1. **Paper, not white.** Background is warm off-white `#F4F5F2`, never pure `#FFF`. Text is near-black `#14161A`, never pure `#000`.
2. **One accent.** Blue `#3A5BFF` is the only interactive accent. Everything else is ink, paper, or a project-owned colour.
3. **Colour means something.** Per-project accents (`--proj`) are semantic — one colour belongs to one project, never reused decoratively.
4. **Mono for metadata.** Labels, timestamps, stack lists, nav links, footer → mono. Headlines and body → display sans.
5. **Motion is quiet.** Short, eased, purposeful. Everything respects `prefers-reduced-motion`.

---

## 2. Colour tokens

```css
:root {
  --paper:     #F4F5F2;  /* page background            */
  --paper-2:   #E9EAE4;  /* inset surfaces, browser bar */
  --ink:       #14161A;  /* primary text, dark sections */
  --ink-soft:  #4B4F57;  /* body copy                   */
  --ink-faint: #8B8F97;  /* labels, meta, placeholders  */
  --blue:      #3A5BFF;  /* links, focus, hover accent  */
  --blue-dark: #2440D6;  /* pressed state               */
  --line:      #D3D5CD;  /* hairlines, borders          */
}
```

**Project accents** (set inline per card via `--proj`):

| Project | Hex | Use |
|---|---|---|
| Ledger | `#F2C14E` | finance / data |
| Kopi | `#D98E5A` | commerce / warm |
| Atlas | `#8FB9A8` | docs / calm |

**Rules**
- Body text on paper: `--ink` or `--ink-soft`. Never `--ink-faint` below 14px except labels.
- Dark sections (`.about`): background `--ink`, text `--paper`, secondary text `rgba(244,245,242,0.72)`.
- Focus ring: `2px solid var(--blue)`, offset `3px`, radius `3px`.
- Contrast: `--ink` on `--paper` ≈ 16:1. `--ink-soft` on `--paper` ≈ 7.5:1. `--blue` on `--paper` ≈ 5.4:1 — safe for text.

---

## 3. Typography

**Families**

```css
--font-display: "Bricolage Grotesque", "Helvetica Neue", sans-serif;
--font-mono:    "JetBrains Mono", ui-monospace, "SFMono-Regular", monospace;
```

Load:
```html
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,200..800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet" />
```

**Fluid scale** (clamp, viewport 320→1440)

```css
--step--1: clamp(0.78rem, 0.75rem + 0.15vw, 0.86rem);  /* labels, mono meta */
--step-0:  clamp(1rem,   0.96rem + 0.2vw,  1.09rem);   /* body              */
--step-1:  clamp(1.2rem, 1.1rem + 0.5vw,   1.45rem);   /* lead paragraph    */
--step-2:  clamp(1.6rem, 1.35rem + 1.2vw,  2.3rem);    /* h3 / card title   */
--step-3:  clamp(2.1rem, 1.6rem + 2.4vw,   3.6rem);    /* h2 / section      */
--step-4:  clamp(2.7rem, 1.6rem + 5vw,     6rem);      /* h1 / hero         */
```

**Rules**

| Element | Size | Weight | Tracking | Leading |
|---|---|---|---|---|
| h1 hero | `--step-4` | 600 | `-0.045em` | `0.96` |
| h2 section | `--step-3` | 600 | `-0.03em` | `1.04` |
| h3 card | `--step-2` | 600 | `-0.03em` | `1.04` |
| body | `--step-0` | 400 | normal | `1.6` |
| lead | `--step-1` | 400 | normal | `1.5` |
| mono meta | `--step--1` | 400/500 | `0.02em` | `1.6` |

- Headlines: `text-wrap: balance`.
- Body measure: `46–52ch` max.
- `font-synthesis-weight: none` + antialiasing on body.

---

## 4. Spacing & layout

```css
--wrap:   1180px;                                /* content max width */
--gutter: clamp(1.25rem, 4vw, 3rem);             /* page padding      */
--radius: 14px;                                  /* cards, browser    */
```

**Spacing rhythm:** `0.25 / 0.5 / 0.75 / 1 / 1.25 / 1.5 / 1.75 / 2 / 2.5 / 3 / 4` rem.

**Section padding:** `clamp(4rem, 12vh, 8rem)` vertical.

**Grids**
- Hero: `minmax(0,1.65fr) minmax(0,1fr)`, align end, gap `clamp(2rem,5vw,4.5rem)`.
- Project row: `minmax(0,1.15fr) minmax(0,1fr)`, gap `clamp(1.75rem,4vw,3.5rem)`, alternating order on even rows.
- Section head: 2 equal columns, baseline aligned, `border-bottom: 1px solid var(--line)`.

**Breakpoints**
- `900px` — all 2-col grids collapse to 1; desktop nav hides, hamburger appears.
- `560px` — toolbox dl stacks; footer stacks.

---

## 5. Components

### Buttons
Pill, `border-radius: 999px`, padding `0.85rem 1.4rem`, font `--step--1` / 500.

```css
.btn--primary { background: var(--ink); color: var(--paper); }
.btn--primary:hover { background: var(--blue); transform: translateY(-2px); }

.btn--ghost { border: 1px solid var(--line); color: var(--ink); }
.btn--ghost:hover { border-color: var(--ink); transform: translateY(-2px); }
```

### Nav
Fixed top, transparent → on scroll (`scrollY > 24`) add `.is-stuck`:
```css
background: color-mix(in srgb, var(--paper) 82%, transparent);
backdrop-filter: blur(14px) saturate(1.4);
box-shadow: 0 1px 0 var(--line);
```
Links: mono, `--ink-soft`; hover → `--ink` + 1px blue underline scaling from left (`scaleX(0→1)`, `0.28s`).

### Mobile menu
Full-screen `--ink` panel, reveals via `clip-path: inset(0 0 100% 0)` → `inset(0)`, `0.5s cubic-bezier(0.76,0,0.24,1)`. Body scroll locked while open. Links `--step-3`.

### Browser mock (project preview)
```css
.browser { border: 1px solid var(--ink); border-radius: var(--radius); overflow: hidden;
           box-shadow: 0 18px 40px -28px rgba(20,22,26,0.5); }
.browser__bar { background: var(--paper-2); border-bottom: 1px solid var(--line); }
```
Behind it, `::before` block filled with `var(--proj)` at `opacity: 0.35`, offset `inset: 8% -3% -6% 6%`; on card hover it shifts `translate(-8px,-8px)`.

### Ticker
Border top/bottom hairline, mono `--ink-faint`, infinite marquee `42s linear`, duplicated content, edge mask:
```css
mask-image: linear-gradient(90deg, transparent, #000 8%, #000 92%, transparent);
```

### Status dot
8px green `#2FAE62`, pulsing ring via `box-shadow` keyframes, `2.4s ease-out infinite`.

### Focus
```css
:focus-visible { outline: 2px solid var(--blue); outline-offset: 3px; border-radius: 3px; }
```

---

## 6. Motion

| Token | Value |
|---|---|
| Hover colour | `0.2s ease` |
| Hover lift | `0.2s ease`, `translateY(-2px)` |
| Nav stuck | `0.35s ease` |
| Reveal | `0.7s ease` opacity + `0.7s cubic-bezier(0.2,0.7,0.3,1)` translateY(18px→0) |
| Menu clip | `0.5s cubic-bezier(0.76,0,0.24,1)` |
| Preview shift | `0.4s cubic-bezier(0.2,0.7,0.3,1)` |

**Reveal pattern:** `.reveal { opacity:0; transform:translateY(18px) }` → `.is-in` on IntersectionObserver (`threshold 0.12`, `rootMargin 0 0 -12% 0`), unobserve after fire.

**Reduced motion:** disable all animation/transition (`0.001ms`), force `.reveal` visible, stop ticker, `scroll-behavior: auto`.

---

## 7. Accessibility checklist

- Skip link → `#main`, visible on focus.
- One `h1`; sections use `h2`, cards `h3`.
- Nav toggle: `aria-expanded`, `aria-controls`, `aria-label` swap; menu `aria-hidden`; Escape closes; focus moves to close button, returns to toggle.
- Decorative mock UI: `aria-hidden="true"`; ticker `aria-hidden`.
- All interactive targets ≥ 44px tall.
- No colour-only meaning; underlines + weight carry state too.
- Contrast ≥ 4.5:1 for body, ≥ 3:1 for large text and UI borders.

---

## 8. Porting guide

### Option A — plain CSS
Copy the `:root` block + component classes. Rename nothing; tokens are already generic.

### Option B — Tailwind (`tailwind.config.js`)
```js
theme: {
  extend: {
    colors: {
      paper: '#F4F5F2', 'paper-2': '#E9EAE4',
      ink: '#14161A', 'ink-soft': '#4B4F57', 'ink-faint': '#8B8F97',
      blue: { DEFAULT: '#3A5BFF', dark: '#2440D6' },
      line: '#D3D5CD',
    },
    fontFamily: {
      display: ['"Bricolage Grotesque"', 'Helvetica Neue', 'sans-serif'],
      mono: ['"JetBrains Mono"', 'ui-monospace', 'monospace'],
    },
    borderRadius: { card: '14px' },
    maxWidth: { wrap: '1180px' },
    transitionTimingFunction: { out: 'cubic-bezier(0.2,0.7,0.3,1)', menu: 'cubic-bezier(0.76,0,0.24,1)' },
  },
}
```

### Option C — design tokens JSON (Figma / Style Dictionary)
```json
{
  "color": {
    "paper": { "value": "#F4F5F2" },
    "paper2": { "value": "#E9EAE4" },
    "ink": { "value": "#14161A" },
    "inkSoft": { "value": "#4B4F57" },
    "inkFaint": { "value": "#8B8F97" },
    "blue": { "value": "#3A5BFF" },
    "blueDark": { "value": "#2440D6" },
    "line": { "value": "#D3D5CD" }
  },
  "font": {
    "display": { "value": "Bricolage Grotesque" },
    "mono": { "value": "JetBrains Mono" }
  },
  "radius": { "card": { "value": "14px" } },
  "size": { "wrap": { "value": "1180px" } }
}
```

---

## 9. Do / Don't

| Do | Don't |
|---|---|
| Warm paper background | Pure white or grey `#F5F5F5` |
| One blue accent | Multiple brand accents competing |
| Mono for meta, display for voice | Mono for paragraphs |
| Hairline `1px` dividers | Heavy shadows between sections |
| Project colour as `--proj` only | Reusing project colour for buttons |
| Balanced headline wrapping | Fixed font sizes per breakpoint |
| Motion ≤ 0.5s, eased | Bouncy or long animations |


# Dark Mode — "Paper & Ink"

**Konsep:** "Ink & Paper" dibalik. Latar jadi tinta hangat (bukan hitam murni), teks jadi kertas hangat (bukan putih murni), dan aksen biru dicerahkan supaya kontrasnya tetap aman.

---

## 1. Token warna

```css
:root[data-theme="dark"] {
  color-scheme: dark;
  --paper:     #121418;  /* latar halaman (hangat, bukan #000) */
  --paper-2:   #1B1E24;  /* permukaan inset, browser bar       */
  --ink:       #F1F2EE;  /* teks utama (bukan #FFF)            */
  --ink-soft:  #B4B8BF;  /* body copy                          */
  --ink-faint: #7C818A;  /* label, meta, placeholder           */
  --blue:      #6F86FF;  /* link, fokus, hover                 */
  --blue-dark: #4A66F5;  /* pressed                            */
  --line:      #2B2F37;  /* hairline, border                   */
}
```

Perkiraan kontras terhadap `--paper`:

- `--ink` ≈ 16:1
- `--ink-soft` ≈ 9:1
- `--blue` ≈ 5.7:1 (aman untuk teks)
- `--ink-faint` ≈ 4.7:1 (tetap hanya untuk label)

---

## 2. Penyesuaian komponen

```css
:root[data-theme="dark"] {
  /* Section .about: jangan pakai --ink (sekarang terang). Pakai permukaan yang lebih terang dari latar */
  --about-bg: var(--paper-2);
}
[data-theme="dark"] .about { background: var(--about-bg); color: var(--ink); }

/* Browser mock: border --ink jadi terlalu terang */
[data-theme="dark"] .browser {
  border-color: #3A3F49;
  box-shadow: 0 18px 40px -24px rgba(0,0,0,0.7);
}

/* Blok warna proyek: turunkan opacity biar tidak menyilaukan */
[data-theme="dark"] .project__preview::before { opacity: 0.22; }

/* Tombol primary otomatis terbalik (bg ink = terang, teks paper = gelap) */
/* Hover ke --blue tetap kontras (≈5.7:1) */

/* Heading: cahaya di atas gelap terlihat lebih tebal */
[data-theme="dark"] h1,
[data-theme="dark"] h2,
[data-theme="dark"] h3 { font-weight: 560; }
```

**Yang tidak berubah:**

- Warna aksen proyek (Ledger, Kopi, Atlas) tetap sama karena semantik.
- Status dot `#2FAE62` tetap.
- Nav `.is-stuck` dengan `color-mix` otomatis ikut token.
- Semua motion dan layout tetap.

---

## 3. Mengikuti sistem + toggle manual

Pasang di `<head>`, sebelum CSS, supaya tidak ada kedipan:

```html
<script>
  (function () {
    try {
      var saved = localStorage.getItem('theme');
      var sys = matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
      document.documentElement.dataset.theme = saved || sys;
    } catch (e) {}
  })();
</script>
```

Toggle (aksesibel, gaya mono sesuai sistem):

```html
<button class="theme-toggle" aria-label="Ganti tema" aria-pressed="false">
  <span class="mono">dark</span>
</button>
```

```js
const btn = document.querySelector('.theme-toggle');
const root = document.documentElement;
const sync = () => btn.setAttribute('aria-pressed', root.dataset.theme === 'dark');
sync();
btn.addEventListener('click', () => {
  root.dataset.theme = root.dataset.theme === 'dark' ? 'light' : 'dark';
  try { localStorage.setItem('theme', root.dataset.theme); } catch (e) {}
  sync();
});
```

Transisi tema, tetap ≤ 0.35s dan hormati reduced-motion:

```css
body { transition: background-color .35s ease, color .35s ease; }
@media (prefers-reduced-motion: reduce) { body { transition: none; } }
```

---

## 4. Versi Tailwind (Option B)

Pakai CSS variable supaya satu kelas berlaku di kedua tema:

```js
// tailwind.config.js
darkMode: ['selector', '[data-theme="dark"]'],
theme: { extend: { colors: {
  paper: 'var(--paper)', 'paper-2': 'var(--paper-2)',
  ink: 'var(--ink)', 'ink-soft': 'var(--ink-soft)', 'ink-faint': 'var(--ink-faint)',
  blue: { DEFAULT: 'var(--blue)', dark: 'var(--blue-dark)' },
  line: 'var(--line)',
}}}
```

Letakkan blok `:root { ... }` (light) dan `[data-theme="dark"] { ... }` di CSS global.

---

## 5. Aturan tambahan Do / Don't

**Do**

- Latar `#121418`, teks `#F1F2EE`, biru dicerahkan.
- Pakai hairline `--line` sebagai pemisah.

**Don't**

- Memakai `#000` atau `#FFF` murni.
- Shadow tebal antar section.
- Mengubah warna aksen proyek.