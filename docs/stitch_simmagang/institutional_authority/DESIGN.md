---
name: Institutional Authority
colors:
  surface: '#f8f9fa'
  surface-dim: '#d9dadb'
  surface-bright: '#f8f9fa'
  surface-container-lowest: '#ffffff'
  surface-container-low: '#f3f4f5'
  surface-container: '#edeeef'
  surface-container-high: '#e7e8e9'
  surface-container-highest: '#e1e3e4'
  on-surface: '#191c1d'
  on-surface-variant: '#43474f'
  inverse-surface: '#2e3132'
  inverse-on-surface: '#f0f1f2'
  outline: '#747781'
  outline-variant: '#c4c6d1'
  surface-tint: '#3e5e95'
  primary: '#00193c'
  on-primary: '#ffffff'
  primary-container: '#002d62'
  on-primary-container: '#7796d1'
  inverse-primary: '#abc7ff'
  secondary: '#115cb9'
  on-secondary: '#ffffff'
  secondary-container: '#659dfe'
  on-secondary-container: '#003370'
  tertiary: '#0b1b28'
  on-tertiary: '#ffffff'
  tertiary-container: '#20303e'
  on-tertiary-container: '#8898a8'
  error: '#ba1a1a'
  on-error: '#ffffff'
  error-container: '#ffdad6'
  on-error-container: '#93000a'
  primary-fixed: '#d7e2ff'
  primary-fixed-dim: '#abc7ff'
  on-primary-fixed: '#001b3f'
  on-primary-fixed-variant: '#24467c'
  secondary-fixed: '#d7e2ff'
  secondary-fixed-dim: '#acc7ff'
  on-secondary-fixed: '#001a40'
  on-secondary-fixed-variant: '#004491'
  tertiary-fixed: '#d4e4f6'
  tertiary-fixed-dim: '#b8c8da'
  on-tertiary-fixed: '#0d1d2a'
  on-tertiary-fixed-variant: '#394857'
  background: '#f8f9fa'
  on-background: '#191c1d'
  surface-variant: '#e1e3e4'
typography:
  display-lg:
    fontFamily: Public Sans
    fontSize: 48px
    fontWeight: '700'
    lineHeight: 56px
    letterSpacing: -0.02em
  display-lg-mobile:
    fontFamily: Public Sans
    fontSize: 32px
    fontWeight: '700'
    lineHeight: 40px
    letterSpacing: -0.01em
  headline-md:
    fontFamily: Public Sans
    fontSize: 24px
    fontWeight: '600'
    lineHeight: 32px
  headline-sm:
    fontFamily: Public Sans
    fontSize: 20px
    fontWeight: '600'
    lineHeight: 28px
  body-lg:
    fontFamily: Public Sans
    fontSize: 18px
    fontWeight: '400'
    lineHeight: 28px
  body-md:
    fontFamily: Public Sans
    fontSize: 16px
    fontWeight: '400'
    lineHeight: 24px
  label-md:
    fontFamily: Public Sans
    fontSize: 14px
    fontWeight: '600'
    lineHeight: 20px
    letterSpacing: 0.02em
  label-sm:
    fontFamily: Public Sans
    fontSize: 12px
    fontWeight: '500'
    lineHeight: 16px
spacing:
  unit: 8px
  container-max: 1200px
  gutter: 24px
  margin-desktop: 48px
  margin-mobile: 16px
  stack-sm: 8px
  stack-md: 16px
  stack-lg: 32px
---

## Brand & Style
The design system is engineered for a government internship portal, emphasizing institutional authority, unwavering reliability, and professional advancement. The target audience includes high-achieving students and government administrators who require a platform that feels stable, official, and efficient.

The aesthetic follows a **Modern Corporate** movement with a heavy emphasis on **High-Contrast** and **Minimalism**. By utilizing expansive white space, sharp structural lines, and a rigid adherence to hierarchy, the UI evokes a sense of civic duty and meritocracy. Every element is designed to feel "earned" and "formal," avoiding any transient design trends in favor of timeless, functional clarity.

## Colors
The palette is rooted in "Deep Navy," a color synonymous with stability and trust in the public sector. "Professional Blue" serves as the primary action color, providing sufficient contrast for accessibility while maintaining a sober tone. "Slate Gray" is utilized for secondary information and borders to ensure the interface remains grounded.

- **Primary (Deep Navy):** Used for navigation bars, headers, and high-level branding to establish authority.
- **Secondary (Professional Blue):** Reserved for primary calls-to-action (CTAs), active states, and links.
- **Surface:** Pure white (#FFFFFF) is the standard for content containers to maximize legibility and perceived cleanliness.
- **Background:** A very light neutral (#F8F9FA) is used to distinguish the page body from content cards.

## Typography
This design system utilizes **Public Sans** exclusively. Developed for the US Government, it is an accessible, neutral, and highly legible typeface that communicates institutional transparency. 

Type scales are strictly enforced to create a clear information architecture. Display styles use tighter letter spacing and heavier weights for a commanding presence. Body copy prioritizes generous line heights to ensure long-form internship descriptions and policy documents are easily digestible. Labels and small captions use increased letter spacing to maintain clarity at reduced sizes.

## Layout & Spacing
The layout follows a **Fixed Grid** system for desktop to ensure content remains centered and professional, transitioning to a fluid model for mobile devices.

- **Grid:** A 12-column grid is used for desktop (1200px max-width).
- **Rhythm:** An 8px base unit governs all padding and margins. 
- **Breakpoints:** Mobile (up to 599px), Tablet (600px - 1023px), Desktop (1024px+).
- **Vertical Spacing:** Generous "Stack" spacing is used to separate distinct logical sections, preventing the UI from feeling cluttered or overwhelming.

## Elevation & Depth
Depth is conveyed through **Low-Contrast Outlines** and subtle tonal shifts rather than dramatic shadows. This maintains a flat, "paper-like" institutional feel.

- **Level 0 (Background):** #F8F9FA.
- **Level 1 (Cards/Surfaces):** Pure white with a 1px solid border (#E2E8F0). No shadow.
- **Level 2 (Hover/Active):** A very soft, technical shadow (0px 4px 12px rgba(0, 45, 98, 0.08)) to indicate interactivity without breaking the formal aesthetic.
- **Dividers:** 1px solid lines using Slate Gray at 20% opacity are used to separate list items and form sections.

## Shapes
In alignment with the "Sharp Corners" requirement, this design system uses a **0px radius (Sharp)** for all structural elements. This includes buttons, input fields, cards, and navigation menus. The sharp geometry reinforces a sense of precision, discipline, and traditional corporate structure.

## Components
- **Buttons:** Sharp-edged, solid fills for primary actions (Professional Blue). Ghost buttons with 2px borders are used for secondary actions. Text is always centered and uppercase for high-level buttons.
- **Input Fields:** 1px Slate Gray borders that turn Professional Blue on focus. Labels sit strictly above the field in `label-md` style.
- **Cards:** White background, 1px border, 0px border-radius. Card headers should use a subtle gray bottom border to separate the title from the body.
- **Status Chips:** Rectangular (0px radius). Use muted background tints with high-contrast text (e.g., light green background with dark green text for "Open" status).
- **Lists:** Data-heavy tables and lists should use alternating row stripes (Zebra striping) in #F8F9FA for enhanced readability of internship listings.
- **Progress Indicators:** Linear, thin bars using Deep Navy to track application stages, emphasizing a "pathway" to the internship.