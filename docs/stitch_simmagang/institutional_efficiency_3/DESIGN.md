---
name: Institutional Efficiency
colors:
  surface: '#f7f9fb'
  surface-dim: '#d8dadc'
  surface-bright: '#f7f9fb'
  surface-container-lowest: '#ffffff'
  surface-container-low: '#f2f4f6'
  surface-container: '#eceef0'
  surface-container-high: '#e6e8ea'
  surface-container-highest: '#e0e3e5'
  on-surface: '#191c1e'
  on-surface-variant: '#43474f'
  inverse-surface: '#2d3133'
  inverse-on-surface: '#eff1f3'
  outline: '#747781'
  outline-variant: '#c4c6d1'
  surface-tint: '#3e5e95'
  primary: '#00193c'
  on-primary: '#ffffff'
  primary-container: '#002d62'
  on-primary-container: '#7796d1'
  inverse-primary: '#abc7ff'
  secondary: '#505f76'
  on-secondary: '#ffffff'
  secondary-container: '#d0e1fb'
  on-secondary-container: '#54647a'
  tertiary: '#330e00'
  on-tertiary: '#ffffff'
  tertiary-container: '#541d02'
  on-tertiary-container: '#d4815d'
  error: '#ba1a1a'
  on-error: '#ffffff'
  error-container: '#ffdad6'
  on-error-container: '#93000a'
  primary-fixed: '#d7e2ff'
  primary-fixed-dim: '#abc7ff'
  on-primary-fixed: '#001b3f'
  on-primary-fixed-variant: '#24467c'
  secondary-fixed: '#d3e4fe'
  secondary-fixed-dim: '#b7c8e1'
  on-secondary-fixed: '#0b1c30'
  on-secondary-fixed-variant: '#38485d'
  tertiary-fixed: '#ffdbcd'
  tertiary-fixed-dim: '#ffb597'
  on-tertiary-fixed: '#360f00'
  on-tertiary-fixed-variant: '#743417'
  background: '#f7f9fb'
  on-background: '#191c1e'
  surface-variant: '#e0e3e5'
typography:
  display-lg:
    fontFamily: Public Sans
    fontSize: 48px
    fontWeight: '700'
    lineHeight: 56px
    letterSpacing: -0.02em
  headline-md:
    fontFamily: Public Sans
    fontSize: 32px
    fontWeight: '600'
    lineHeight: 40px
    letterSpacing: -0.01em
  headline-sm:
    fontFamily: Public Sans
    fontSize: 24px
    fontWeight: '600'
    lineHeight: 32px
  body-lg:
    fontFamily: Inter
    fontSize: 18px
    fontWeight: '400'
    lineHeight: 28px
  body-md:
    fontFamily: Inter
    fontSize: 16px
    fontWeight: '400'
    lineHeight: 24px
  body-sm:
    fontFamily: Inter
    fontSize: 14px
    fontWeight: '400'
    lineHeight: 20px
  data-mono:
    fontFamily: Inter
    fontSize: 13px
    fontWeight: '500'
    lineHeight: 16px
    letterSpacing: 0.02em
  label-caps:
    fontFamily: Inter
    fontSize: 12px
    fontWeight: '700'
    lineHeight: 16px
    letterSpacing: 0.05em
rounded:
  sm: 0.125rem
  DEFAULT: 0.25rem
  md: 0.375rem
  lg: 0.5rem
  xl: 0.75rem
  full: 9999px
spacing:
  unit: 4px
  xs: 4px
  sm: 8px
  md: 16px
  lg: 24px
  xl: 40px
  container-max: 1440px
  gutter: 24px
---

## Brand & Style
The design system is engineered for high-stakes environments where clarity and authority are paramount. The personality is institutional, efficient, and precise, targeting government, finance, and enterprise sectors.

The aesthetic blends **Corporate Modern** reliability with **Glassmorphic** utility. While the foundation remains grounded in structured grids and a professional palette, translucent overlays are used for non-blocking notifications and complex data filters to maintain spatial context. This approach ensures that the user never loses sight of the primary data layer while interacting with secondary controls.

## Colors
The palette is rooted in **Navy (Primary)** and **Slate Gray (Secondary)** to project stability. 

### Status Indicators
To support complex workflows, status tokens are categorized by high-visibility intent:
- **Success:** Deep emerald for completed audits or approvals.
- **Warning:** Amber for pending deadlines or cautionary data points.
- **Error:** Crimson for critical failures or compliance breaches.
- **Info:** Azure for system updates or neutral guidance.
- **Revision:** Amethyst for documents requiring active feedback.
- **Draft:** Slate for work-in-progress states, intentionally low-contrast to indicate non-finality.

### Glassmorphism Utility
Apply a background blur of `12px` and a surface opacity of `70%` for overlays. This allows users to perceive the underlying data structure without visual interference.

## Typography
This design system utilizes **Public Sans** for its institutional and accessible character in headings, and **Inter** for its systematic legibility in data-dense body content.

For data-heavy views, use `body-sm` for standard table rows and `data-mono` for numerical values to ensure vertical alignment. `label-caps` should be reserved for column headers and metadata tags to provide a clear visual break from the content layers.

## Layout & Spacing
A **fixed 12-column grid** is used for desktop layouts with a maximum width of 1440px. Spacing follows a 4px base unit to ensure alignment in high-density data tables.

### Motion & Transitions
- **Hover States:** Use `duration-fast` with `easing-standard` for immediate feedback on interactive elements.
- **Entrances:** Use `duration-base` with `easing-entrance` for modals and side panels.
- **Loading States:** Use a continuous linear pulse for skeleton screens, ensuring no abrupt "popping" of content.

## Elevation & Depth
Depth is established through **Tonal Layering** and **Glassmorphism**. 

1. **Base Layer:** Neutral Background (`#F8FAFC`).
2. **Surface Layer:** White cards with a subtle 1px border in Slate-200. No shadows.
3. **Overlay Layer:** Glassmorphic panels with `backdrop-filter: blur(12px)`. This layer uses a soft ambient shadow (0px 10px 15px -3px rgba(0, 0, 0, 0.1)) to differentiate from the base.
4. **Interactive Layer:** Subtle lift (2px) on button hover to signal interactivity.

## Shapes
The shape language is conservative and professional. A **Soft (0.25rem)** border radius is the default for buttons, inputs, and cards. This maintains a structured, institutional feel while avoiding the harshness of sharp corners. Larger components like modals or main content containers may use up to 0.75rem (rounded-xl) to frame content effectively.

## Components

### Status Chips
Status indicators must utilize the specific semantic tokens. 
- **Draft/Revision:** Use ghost styling (border only) to indicate they are not yet "locked" or "official."
- **Success/Error/Warning:** Use a solid background tint (10% opacity) with high-contrast text and a left-aligned 4px accent bar for immediate scanning.

### Buttons & Inputs
Buttons feature the Primary Navy color for high-emphasis actions. Inputs should use a `1px` border with the `secondary_color` at 30% opacity, darkening to 100% on focus. 

### Motion in Components
- **Buttons:** Subtle background color shift on hover (duration-fast).
- **Lists:** Rows should highlight with a neutral tint (`#F1F5F9`) using `easing-standard`.
- **Modals:** Slide in from the right or bottom with `easing-entrance` and a glassmorphic backdrop.

### Data Tables
Tables are the core of this system. Use `body-sm` for rows with a 40px minimum row height. Headers use `label-caps` with a subtle bottom border. High-priority alerts within cells use the status color tokens as a 2px vertical indicator on the far left of the cell.