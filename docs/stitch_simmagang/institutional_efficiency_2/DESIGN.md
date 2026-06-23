---
name: Institutional Efficiency
colors:
  surface: '#faf9fe'
  surface-dim: '#dad9df'
  surface-bright: '#faf9fe'
  surface-container-lowest: '#ffffff'
  surface-container-low: '#f4f3f8'
  surface-container: '#eeedf2'
  surface-container-high: '#e8e7ed'
  surface-container-highest: '#e3e2e7'
  on-surface: '#1a1b1f'
  on-surface-variant: '#43474f'
  inverse-surface: '#2f3034'
  inverse-on-surface: '#f1f0f5'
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
  tertiary: '#11192c'
  on-tertiary: '#ffffff'
  tertiary-container: '#262e42'
  on-tertiary-container: '#8e95ae'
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
  tertiary-fixed: '#dae2fd'
  tertiary-fixed-dim: '#bec6e0'
  on-tertiary-fixed: '#131b2e'
  on-tertiary-fixed-variant: '#3f465c'
  background: '#faf9fe'
  on-background: '#1a1b1f'
  surface-variant: '#e3e2e7'
typography:
  headline-xl:
    fontFamily: Public Sans
    fontSize: 40px
    fontWeight: '700'
    lineHeight: 48px
    letterSpacing: -0.02em
  headline-lg:
    fontFamily: Public Sans
    fontSize: 32px
    fontWeight: '700'
    lineHeight: 40px
    letterSpacing: -0.02em
  headline-lg-mobile:
    fontFamily: Public Sans
    fontSize: 24px
    fontWeight: '700'
    lineHeight: 32px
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
  body-sm:
    fontFamily: Public Sans
    fontSize: 14px
    fontWeight: '400'
    lineHeight: 20px
  label-lg:
    fontFamily: Public Sans
    fontSize: 14px
    fontWeight: '600'
    lineHeight: 20px
    letterSpacing: 0.05em
  label-md:
    fontFamily: Public Sans
    fontSize: 12px
    fontWeight: '600'
    lineHeight: 16px
  code:
    fontFamily: JetBrains Mono
    fontSize: 14px
    fontWeight: '400'
    lineHeight: 20px
rounded:
  sm: 0.125rem
  DEFAULT: 0.25rem
  md: 0.375rem
  lg: 0.5rem
  xl: 0.75rem
  full: 9999px
spacing:
  base: 4px
  xs: 4px
  sm: 8px
  md: 16px
  lg: 24px
  xl: 32px
  2xl: 48px
  gutter: 24px
  margin-mobile: 16px
  margin-desktop: 32px
  max-content-width: 1440px
---

## Brand & Style
The design system is engineered for **SIMMAGANG**, a government-operated internship information system. The brand personality is rooted in **Institutional Efficiency**: it is authoritative, stable, and highly functional. It prioritizes clarity over decoration to ensure that students, mentors, and administrators can navigate complex bureaucratic processes with ease.

The design style is **Corporate Modern**, drawing inspiration from high-grade institutional design systems. It utilizes a structured hierarchy, ample whitespace to reduce cognitive load, and a refined professional aesthetic that evokes the reliability of a government entity (Diskominfo). The focus is on data density without clutter, ensuring information remains accessible and transparent.

## Colors
The palette is built upon a foundation of **Deep Navy (#002D62)**, representing the authority and professionalism of the Diskominfo institution. 

- **Primary:** Deep Navy is used for key actions, navigation sidebars, and branding elements.
- **Secondary/Neutral:** A range of slates and greys (Light Slate backgrounds) provide a clean, "paper-like" workspace that prevents eye fatigue during long sessions.
- **Semantic:** Success (Green), Warning (Amber), and Error (Red) colors are calibrated for high legibility against white surfaces, following WCAG AA accessibility standards.
- **Surface:** Pure white is reserved for cards and content containers to create a distinct "layered" effect against the light slate background.

## Typography
This design system utilizes **Public Sans**, a typeface designed specifically for government interfaces. It is chosen for its exceptional legibility and neutral, professional tone.

- **Headlines:** Use Bold and Semi-Bold weights to create a clear "at-a-glance" hierarchy.
- **Body Text:** Primarily set in 16px (Medium) for standard content, with 14px (Small) reserved for secondary data or metadata.
- **Labels:** Uppercase styles with slight letter spacing are used for category headers and navigation items to distinguish them from interactive text.
- **Scaling:** On mobile devices, large headlines scale down to prevent excessive wrapping while maintaining the bold, authoritative weight.

## Layout & Spacing
The layout follows a **Fixed-Fluid Hybrid** model. The main dashboard content resides in a structured 12-column grid with a 24px gutter, ensuring alignment across diverse data sets.

- **Side Navigation:** A persistent vertical navigation bar (280px width) on desktop provides quick access to core modules.
- **Horizontal Rhythm:** Standardized margins of 32px on desktop create a spacious frame for the content. On mobile, this reduces to 16px to maximize screen real estate.
- **Vertical Rhythm:** Spacing between sections (24px - 48px) is strictly enforced to ensure clear separation of logical groups (e.g., separating user profile data from internship history).

## Elevation & Depth
In this design system, depth is conveyed through **Low-Contrast Outlines** and **Tonal Layers** rather than heavy shadows. This maintains a flat, professional "document" feel.

- **Level 0 (Background):** Light Slate (#F8FAFC) serves as the canvas.
- **Level 1 (Surface):** Cards and main content containers are white, outlined with a 1px solid border (#E2E8F0).
- **Level 2 (Interaction):** Subtle, tight shadows (4px blur, 5% opacity) are used only for floating elements like dropdown menus or tooltips to provide clear separation from the surface.
- **Focus States:** High-contrast 2px borders in Deep Navy are used to clearly indicate keyboard focus, ensuring accessibility compliance.

## Shapes
The shape language is **Soft and Precise**. A 4px (0.25rem) base corner radius is applied to standard UI elements like buttons, input fields, and tags. 

- **Cards:** Use a 8px (0.5rem) radius to provide a slightly softer container for large data blocks.
- **Buttons:** Maintain the 4px radius to feel "sturdy" and "action-oriented."
- **Avatars:** Circular (pill) shapes are used to distinguish human elements from functional UI components.

## Components
- **Buttons:** Primary buttons use the Deep Navy background with white text. Secondary buttons use a white background with a 1px slate border. All buttons use 4px rounded corners and Semi-Bold text.
- **Input Fields:** Labeled clearly above the field. Backgrounds are white with a 1px border. On focus, the border changes to Deep Navy with a subtle light-blue glow.
- **Chips/Badges:** Used for internship status (e.g., "Active," "Completed"). These use a low-saturation background of the semantic color with high-saturation text for readability.
- **Lists & Tables:** Data tables are a core component. They feature sticky headers, alternating row stripes (subtle slate), and clear 1px dividers.
- **Cards:** Used to group related information like "Internship Requirements" or "Student Bio." They feature a 1px grey border and no heavy shadows.
- **Side Navigation:** Uses a dark theme (Deep Navy background) to contrast with the light workspace, featuring icon-and-text pairs for each module.