---
name: Heritage Integrity
colors:
  surface: '#faf8ff'
  surface-dim: '#d2d9f4'
  surface-bright: '#faf8ff'
  surface-container-lowest: '#ffffff'
  surface-container-low: '#f2f3ff'
  surface-container: '#eaedff'
  surface-container-high: '#e2e7ff'
  surface-container-highest: '#dae2fd'
  on-surface: '#131b2e'
  on-surface-variant: '#444651'
  inverse-surface: '#283044'
  inverse-on-surface: '#eef0ff'
  outline: '#757682'
  outline-variant: '#c5c5d3'
  surface-tint: '#4059aa'
  primary: '#00236f'
  on-primary: '#ffffff'
  primary-container: '#1e3a8a'
  on-primary-container: '#90a8ff'
  inverse-primary: '#b6c4ff'
  secondary: '#505f76'
  on-secondary: '#ffffff'
  secondary-container: '#d0e1fb'
  on-secondary-container: '#54647a'
  tertiary: '#272b2d'
  on-tertiary: '#ffffff'
  tertiary-container: '#3d4143'
  on-tertiary-container: '#aaadaf'
  error: '#ba1a1a'
  on-error: '#ffffff'
  error-container: '#ffdad6'
  on-error-container: '#93000a'
  primary-fixed: '#dce1ff'
  primary-fixed-dim: '#b6c4ff'
  on-primary-fixed: '#00164e'
  on-primary-fixed-variant: '#264191'
  secondary-fixed: '#d3e4fe'
  secondary-fixed-dim: '#b7c8e1'
  on-secondary-fixed: '#0b1c30'
  on-secondary-fixed-variant: '#38485d'
  tertiary-fixed: '#e0e3e5'
  tertiary-fixed-dim: '#c4c7c9'
  on-tertiary-fixed: '#191c1e'
  on-tertiary-fixed-variant: '#444749'
  background: '#faf8ff'
  on-background: '#131b2e'
  surface-variant: '#dae2fd'
typography:
  display-lg:
    fontFamily: Source Serif 4
    fontSize: 48px
    fontWeight: '700'
    lineHeight: 56px
    letterSpacing: -0.02em
  display-lg-mobile:
    fontFamily: Source Serif 4
    fontSize: 32px
    fontWeight: '700'
    lineHeight: 40px
    letterSpacing: -0.01em
  headline-md:
    fontFamily: Source Serif 4
    fontSize: 24px
    fontWeight: '600'
    lineHeight: 32px
  headline-sm:
    fontFamily: Source Serif 4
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
    letterSpacing: 0.05em
  label-sm:
    fontFamily: Public Sans
    fontSize: 12px
    fontWeight: '500'
    lineHeight: 16px
rounded:
  sm: 0.125rem
  DEFAULT: 0.25rem
  md: 0.375rem
  lg: 0.5rem
  xl: 0.75rem
  full: 9999px
spacing:
  base: 8px
  container-max: 1280px
  gutter: 24px
  margin-desktop: 64px
  margin-mobile: 20px
---

## Brand & Style
The design system is engineered to project an image of unwavering stability, institutional memory, and authoritative trust. It targets users who require certainty and clarity, such as those interacting with legal, governmental, or high-stakes financial environments. 

The aesthetic identity is a blend of **Corporate Modern** and **Traditional Editorial**. It utilizes a rigorous, structured grid to imply order, while high-quality serif typography provides a sense of history and intellectual rigor. The emotional response is one of security; the UI acts as a silent, reliable partner that prioritizes information integrity over fleeting trends. Visual density is moderate, favoring legibility and a sense of "official" documentation.

## Colors
The color palette is anchored by a deep Royal Blue, symbolizing authority and institutional strength. 

- **Primary (#1e3a8a):** Used for key actions, navigation headers, and primary branding elements. It should be the dominant "weight" in the interface.
- **Secondary (#64748b):** A muted slate grey used for supporting information, icons, and less-emphasized UI components.
- **Tertiary (#f8fafc):** A cool, almost-white blue-grey used for background layering and container surfaces to avoid the starkness of pure white.
- **Neutral (#0f172a):** A deep navy-black for body text and high-contrast headings to ensure maximum WCAG AAA accessibility.

The default mode is light, mimicking the appearance of formal stationery and printed records.

## Typography
This design system employs a sophisticated typographic pairing to balance tradition with modern accessibility.

**Source Serif 4** is the primary choice for headings and display elements. Its sturdy, traditional serifs evoke the feeling of legal documents and historical records. It should be used with tight tracking in larger sizes to maintain a commanding presence.

**Public Sans** is utilized for all functional text, including body copy and UI labels. Originally designed for government use, it offers exceptional clarity and a neutral tone that does not distract from the content.

For mobile, display sizes scale down aggressively to ensure no text wraps awkwardly, maintaining the "columnar" feel of the desktop layout.

## Layout & Spacing
The layout follows a **Fixed Grid** philosophy on desktop to ensure content remains centered and readable, mimicking the layout of a formal report. 

- **Desktop:** A 12-column grid with 24px gutters. Wide 64px margins create a sense of importance and "breathing room" around central data.
- **Mobile:** A 4-column fluid grid with 20px margins. 
- **Spacing Rhythm:** All spacing is based on an 8px scale. Vertical rhythm is strictly enforced to ensure that lines of text across different columns align, reinforcing the structured, mathematical nature of the design.

## Elevation & Depth
Elevation is handled with extreme subtlety. The design system rejects heavy shadows in favor of **Tonal Layers** and **Low-Contrast Outlines**.

Depth is created by placing white containers on top of the Tertiary (#f8fafc) background. To define edges, use 1px solid borders in a light slate shade (#e2e8f0). For critical interactive elements like floating menus, use a "Paper" shadow: a very tight, 4px blur with low opacity (10%) and no offset, suggesting a physical sheet of paper resting on a desk. This keeps the interface feeling grounded and flat, rather than digital and ephemeral.

## Shapes
The shape language is conservative and architectural. 

A **Soft (0.25rem)** roundedness is applied to standard components like buttons and input fields. This slight rounding takes the "edge" off the design without making it feel playful or informal. Larger containers, such as cards or modals, may use a 0.5rem radius, but no element should ever appear "bubbly." Icons should feature sharp terminals and consistent stroke weights to match the precision of the Public Sans typeface.

## Components
- **Buttons:** Primary buttons use the Royal Blue background with white text. They should have a subtle 1px inset top border to imply a very slight physical press. No gradients.
- **Input Fields:** Use a white background with a 1px Slate border. Focus states should be indicated by a 2px Royal Blue border—never a glow or "halo."
- **Cards:** Cards should be flat white with a 1px border. Use the `headline-sm` for card titles to maintain the authoritative serif look.
- **Lists:** Data lists are separated by thin 1px horizontal dividers. No alternating "zebra" stripes; use subtle hover states in Tertiary color instead.
- **Chips/Tags:** Used for status indicators (e.g., "Pending," "Verified"). These should be rectangular with a 2px radius and use muted, desaturated versions of semantic colors (e.g., Sage for success, Brick for error).
- **Navigation:** A top-level horizontal navigation bar is preferred, using `label-md` for links to create a disciplined, organized header.