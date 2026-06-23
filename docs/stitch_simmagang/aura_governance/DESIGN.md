---
name: Aura Governance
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
  on-surface-variant: '#464554'
  inverse-surface: '#2d3133'
  inverse-on-surface: '#eff1f3'
  outline: '#767586'
  outline-variant: '#c7c4d7'
  surface-tint: '#494bd6'
  primary: '#4648d4'
  on-primary: '#ffffff'
  primary-container: '#6063ee'
  on-primary-container: '#fffbff'
  inverse-primary: '#c0c1ff'
  secondary: '#516072'
  on-secondary: '#ffffff'
  secondary-container: '#d2e1f7'
  on-secondary-container: '#556477'
  tertiary: '#904900'
  on-tertiary: '#ffffff'
  tertiary-container: '#b55d00'
  on-tertiary-container: '#fffbff'
  error: '#ba1a1a'
  on-error: '#ffffff'
  error-container: '#ffdad6'
  on-error-container: '#93000a'
  primary-fixed: '#e1e0ff'
  primary-fixed-dim: '#c0c1ff'
  on-primary-fixed: '#07006c'
  on-primary-fixed-variant: '#2f2ebe'
  secondary-fixed: '#d4e4fa'
  secondary-fixed-dim: '#b9c8de'
  on-secondary-fixed: '#0d1c2d'
  on-secondary-fixed-variant: '#39485a'
  tertiary-fixed: '#ffdcc5'
  tertiary-fixed-dim: '#ffb783'
  on-tertiary-fixed: '#301400'
  on-tertiary-fixed-variant: '#703700'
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
  headline-lg:
    fontFamily: Public Sans
    fontSize: 32px
    fontWeight: '600'
    lineHeight: 40px
    letterSpacing: -0.01em
  headline-lg-mobile:
    fontFamily: Public Sans
    fontSize: 24px
    fontWeight: '600'
    lineHeight: 32px
  headline-md:
    fontFamily: Public Sans
    fontSize: 24px
    fontWeight: '600'
    lineHeight: 32px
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
    fontWeight: '500'
    lineHeight: 20px
    letterSpacing: 0.01em
  label-sm:
    fontFamily: Public Sans
    fontSize: 12px
    fontWeight: '600'
    lineHeight: 16px
    letterSpacing: 0.02em
rounded:
  sm: 0.25rem
  DEFAULT: 0.5rem
  md: 0.75rem
  lg: 1rem
  xl: 1.5rem
  full: 9999px
spacing:
  base: 8px
  xs: 4px
  sm: 12px
  md: 24px
  lg: 48px
  xl: 80px
  gutter: 24px
  margin-mobile: 16px
  margin-desktop: 64px
---

## Brand & Style

This design system is built on the principles of **Soft Minimalism**, specifically tailored for a modern digital governance experience. The brand personality is transparent, efficient, and approachable. It seeks to replace the typical bureaucratic friction with a sense of "airy" clarity.

The aesthetic prioritizes cognitive ease by utilizing expansive whitespace and a reduced visual noise strategy. The emotional response should be one of calm confidence—reassuring the citizen that their data is secure and their tasks are straightforward. The design avoids heavy decorative elements, relying instead on precise typography and purposeful motion to guide the user.

## Colors

The palette is anchored by **Indigo (#6366f1)**, used sparingly for primary actions and brand presence to maintain a high signal-to-noise ratio. The background is a clean white, complemented by a neutral slate palette for secondary elements and surfaces. 

- **Primary:** Used for the main "Call to Action" buttons, active states, and focus indicators.
- **Secondary:** Used for auxiliary information and non-critical interactive elements.
- **Neutral:** A range of cool grays used for borders, disabled states, and subtle background shading to separate content blocks.
- **Semantic:** Success (Emerald), Warning (Amber), and Error (Rose) colors follow the same soft saturation levels as the primary indigo.

## Typography

The design system uses **Public Sans** exclusively to ensure a trustworthy and institutional yet modern feel. Public Sans is chosen for its exceptional legibility in both dense data tables and large display headers.

- **Scale:** A modular scale is used to create a clear hierarchy.
- **Weight:** Regular (400) is used for long-form reading; Medium (500) for UI labels; and SemiBold (600) or Bold (700) for emphasis and headings.
- **Spacing:** Letter spacing is tightened slightly for large headings to maintain visual density and widened for small labels to improve legibility at small scales.

## Layout & Spacing

The layout utilizes a **fluid grid system** with fixed margins. The spacing rhythm is based on an **8px linear scale**, promoting consistency across all components.

- **Desktop (1440px+):** 12-column grid with 24px gutters and 64px side margins. 
- **Tablet (768px - 1439px):** 8-column grid with 20px gutters and 32px side margins.
- **Mobile (Up to 767px):** 4-column grid with 16px gutters and 16px side margins.

White space is treated as a first-class citizen. Sections are separated by large vertical gaps (`lg` or `xl`) to prevent the user from feeling overwhelmed by information density.

## Elevation & Depth

To maintain the "Soft Minimalist" aesthetic, the design system avoids heavy shadows. Depth is communicated through **Tonal Layering** and **Ambient Shadows**.

- **Level 0 (Flat):** Used for the main background.
- **Level 1 (Subtle):** Cards and containers use a very soft, diffused shadow (`0px 4px 20px rgba(0, 0, 0, 0.05)`) or a 1px border in a light slate tone.
- **Level 2 (Active):** Hover states or focused elements might see a slight increase in shadow spread or the addition of a soft indigo glow.
- **Level 3 (Overlay):** Modals and dropdowns use a more pronounced shadow to separate them from the main UI, often accompanied by a light backdrop blur (8px) to keep the context visible but non-distracting.

## Shapes

The shape language is defined by a consistent **8px (0.5rem)** radius. This "Rounded" setting strikes a balance between the clinical sharpness of traditional government sites and the overly playful nature of consumer social apps.

- **Standard Elements:** Buttons, inputs, and small cards use the base 8px radius.
- **Large Containers:** Main content areas or dashboard cards may use `rounded-lg` (16px) to soften the overall appearance of the page.
- **Interactive States:** Focus rings should follow the curvature of the element they surround, maintaining a 2px offset.

## Components

### Buttons
Primary buttons are solid Indigo with white text. Secondary buttons use a light indigo ghost style (transparent background with indigo text and a subtle border). The padding is generous (12px vertical, 24px horizontal) to ensure a large touch target.

### Input Fields
Inputs are minimal: a 1px slate-200 border that transforms to a 2px Indigo border on focus. Labels sit clearly above the field in `label-md` style.

### Cards
Cards are the primary container for governance data. They feature white backgrounds, the Level 1 shadow, and 16px internal padding. Card headers use a subtle bottom border to separate titles from content.

### Chips & Tags
Used for status indicators (e.g., "Pending," "Approved"). These use high-lightness, low-saturation backgrounds corresponding to their status color, with high-contrast text for accessibility.

### Progress Indicators
Step indicators for multi-page forms are thin, horizontal lines using the Indigo accent for completed steps, ensuring citizens always know where they are in a process.