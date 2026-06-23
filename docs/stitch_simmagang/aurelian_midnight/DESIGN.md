---
name: Aurelian Midnight
colors:
  surface: '#131313'
  surface-dim: '#131313'
  surface-bright: '#3a3939'
  surface-container-lowest: '#0e0e0e'
  surface-container-low: '#1c1b1b'
  surface-container: '#201f1f'
  surface-container-high: '#2a2a2a'
  surface-container-highest: '#353534'
  on-surface: '#e5e2e1'
  on-surface-variant: '#d0c5af'
  inverse-surface: '#e5e2e1'
  inverse-on-surface: '#313030'
  outline: '#99907c'
  outline-variant: '#4d4635'
  surface-tint: '#e9c349'
  primary: '#f2ca50'
  on-primary: '#3c2f00'
  primary-container: '#d4af37'
  on-primary-container: '#554300'
  inverse-primary: '#735c00'
  secondary: '#c6c6c7'
  on-secondary: '#2f3131'
  secondary-container: '#454747'
  on-secondary-container: '#b4b5b5'
  tertiary: '#d0cdcd'
  on-tertiary: '#313030'
  tertiary-container: '#b4b2b2'
  on-tertiary-container: '#454544'
  error: '#ffb4ab'
  on-error: '#690005'
  error-container: '#93000a'
  on-error-container: '#ffdad6'
  primary-fixed: '#ffe088'
  primary-fixed-dim: '#e9c349'
  on-primary-fixed: '#241a00'
  on-primary-fixed-variant: '#574500'
  secondary-fixed: '#e2e2e2'
  secondary-fixed-dim: '#c6c6c7'
  on-secondary-fixed: '#1a1c1c'
  on-secondary-fixed-variant: '#454747'
  tertiary-fixed: '#e5e2e1'
  tertiary-fixed-dim: '#c8c6c5'
  on-tertiary-fixed: '#1c1b1b'
  on-tertiary-fixed-variant: '#474746'
  background: '#131313'
  on-background: '#e5e2e1'
  surface-variant: '#353534'
typography:
  headline-xl:
    fontFamily: Source Serif 4
    fontSize: 48px
    fontWeight: '700'
    lineHeight: 56px
    letterSpacing: -0.02em
  headline-lg:
    fontFamily: Source Serif 4
    fontSize: 32px
    fontWeight: '600'
    lineHeight: 40px
    letterSpacing: -0.01em
  headline-lg-mobile:
    fontFamily: Source Serif 4
    fontSize: 28px
    fontWeight: '600'
    lineHeight: 36px
  headline-md:
    fontFamily: Source Serif 4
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
    fontWeight: '600'
    lineHeight: 20px
    letterSpacing: 0.05em
  label-sm:
    fontFamily: Public Sans
    fontSize: 12px
    fontWeight: '500'
    lineHeight: 16px
    letterSpacing: 0.03em
rounded:
  sm: 0.125rem
  DEFAULT: 0.25rem
  md: 0.375rem
  lg: 0.5rem
  xl: 0.75rem
  full: 9999px
spacing:
  unit: 8px
  container-max: 1440px
  gutter: 24px
  margin-desktop: 64px
  margin-mobile: 20px
---

## Brand & Style

The design system is engineered for elite government management and high-stakes executive oversight. It evokes an atmosphere of absolute authority, stability, and prestige through a "Midnight Executive" aesthetic. By merging the gravitas of a deep-dark interface with the opulence of Aurelian Gold and the clinical precision of pure white accents, the system establishes a hierarchy that feels both historical and cutting-edge.

The style is a hybrid of **Modern Minimalism** and **High-Contrast Professionalism**. It avoids unnecessary ornamentation, relying instead on high-quality typography, intentional whitespace, and a strict color discipline to guide the executive user through complex data environments with clarity and poise.

## Colors

The palette is anchored in **Midnight Dark**, using a tiered system of near-blacks to create depth without relying on traditional drop shadows.

- **Primary (Aurelian Gold):** Reserved for high-level status indicators, branding elements, and primary call-to-action highlights. It represents value and legacy.
- **Secondary (Pure White):** Used for primary navigation, active states, and critical interactive elements. This provides a sharp, clinical contrast against the dark base, ensuring maximum readability and a modern "high-tech" executive feel.
- **Surface Tiers:** 
  - `Base`: #0F0F0F (The foundation)
  - `Surface`: #1A1A1A (Cards and navigation bars)
  - `Overlay`: #262626 (Hover states and menus)
- **Functional Colors:** Success, Warning, and Error states should be desaturated to maintain the prestigious tone, utilizing gold-tinted ambers for warnings rather than bright oranges.

## Typography

This design system employs a sophisticated serif-sans pairing to balance institutional authority with modern accessibility.

- **Headlines:** **Source Serif 4** provides a literary, authoritative voice suitable for government and executive contexts. It should be used for page titles and section headers to establish a "documentary" feel.
- **Body & UI:** **Public Sans** is used for all functional text. Its neutral, institutional origins ensure high legibility and a sense of officialdom. 
- **Labels:** Labels use Public Sans with increased letter spacing and uppercase styling to create a clear distinction between data labels and interactive text.
- **Contrast:** High-level titles should utilize the Aurelian Gold, while secondary headings and body text remain White or High-Emphasis Gray (#E0E0E0).

## Layout & Spacing

The layout philosophy follows a **Fixed-Fluid Hybrid** model. Content is contained within a 1440px max-width container to maintain executive focus, but background surfaces bleed to the screen edges.

- **Grid:** A 12-column grid with generous 24px gutters. Executive dashboards should prioritize wide spans (6 or 12 columns) to avoid visual clutter.
- **Rhythm:** An 8px linear scale governs all padding and margins. 
- **Density:** Use "Executive Padding" (large 48px–64px vertical margins) between major sections to allow the interface to "breathe," signaling that the information presented is of high importance and should not be rushed.
- **Mobile Adaptivity:** On mobile, margins shrink to 20px, and the 12-column grid collapses to a single column. Serif headlines should scale down to 28px to prevent awkward line breaks.

## Elevation & Depth

This design system moves away from traditional drop shadows in favor of **Tonal Layering** and **Subtle Outlines**.

- **Surface Levels:** Depth is communicated by brightening the surface color. The further an element "rises" toward the user, the lighter its gray hex becomes (from #0F0F0F to #262626).
- **Executive Borders:** Interactive elements like cards and input fields utilize "Low-Contrast Outlines." Use a subtle 1px border (#333333). When focused or active, these borders transition to Pure White or Aurelian Gold.
- **Interaction Highlights:** Use a very soft, gold-tinted glow (outer shadow, 0px 4px 20px, 10% opacity) exclusively for the "Primary Action" button to give it a regal, tactile presence without looking "gamey."

## Shapes

The shape language is **Soft** but disciplined. 

- **Radius:** A consistent `0.25rem` (4px) radius is used for primary UI elements like buttons and input fields. This provides just enough softness to feel modern while maintaining the "sharp" edge associated with professional, high-end architecture.
- **Cards:** Larger containers (Cards) use `rounded-lg` (8px) to subtly frame complex data sets.
- **Strictness:** Avoid pill-shaped buttons or overly rounded "bubbly" components, as they detract from the formal executive tone.

## Components

- **Buttons:** 
  - *Primary:* Aurelian Gold background with black text (#0F0F0F). 
  - *Secondary:* Pure White border (1px) with White text.
  - *Tertiary:* Ghost style with Gold text for subtle actions.
- **Navigation:** Top or Side navigation must use Pure White for active icons and text labels to ensure they are the most prominent elements on the dark canvas.
- **Cards:** Background: #1A1A1A; Border: 1px solid #333333. Use gold accents sparingly for "Verified" or "Priority" badges.
- **Input Fields:** Darker background than the card (#0F0F0F). On focus, the border turns Pure White. Error states use a thin crimson border with a gold-tinted warning icon.
- **Data Visuals:** Charts should use a monochromatic gold scale or a high-contrast white-to-gold gradient. Avoid the standard "rainbow" palette of traditional SaaS.
- **Lists:** High-density lists should use thin #333333 separators. Active list items are signaled with a 2px vertical Aurelian Gold bar on the far left.