---
name: Civic Link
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
  on-surface-variant: '#404944'
  inverse-surface: '#2d3133'
  inverse-on-surface: '#eff1f3'
  outline: '#707974'
  outline-variant: '#bfc9c3'
  surface-tint: '#2b6954'
  primary: '#003527'
  on-primary: '#ffffff'
  primary-container: '#064e3b'
  on-primary-container: '#80bea6'
  inverse-primary: '#95d3ba'
  secondary: '#515f74'
  on-secondary: '#ffffff'
  secondary-container: '#d5e3fc'
  on-secondary-container: '#57657a'
  tertiary: '#003623'
  on-tertiary: '#ffffff'
  tertiary-container: '#004f35'
  on-tertiary-container: '#51c695'
  error: '#ba1a1a'
  on-error: '#ffffff'
  error-container: '#ffdad6'
  on-error-container: '#93000a'
  primary-fixed: '#b0f0d6'
  primary-fixed-dim: '#95d3ba'
  on-primary-fixed: '#002117'
  on-primary-fixed-variant: '#0b513d'
  secondary-fixed: '#d5e3fc'
  secondary-fixed-dim: '#b9c7df'
  on-secondary-fixed: '#0d1c2e'
  on-secondary-fixed-variant: '#3a485b'
  tertiary-fixed: '#85f8c4'
  tertiary-fixed-dim: '#68dba9'
  on-tertiary-fixed: '#002114'
  on-tertiary-fixed-variant: '#005137'
  background: '#f7f9fb'
  on-background: '#191c1e'
  surface-variant: '#e0e3e5'
typography:
  headline-lg:
    fontFamily: Public Sans
    fontSize: 48px
    fontWeight: '700'
    lineHeight: 56px
    letterSpacing: -0.02em
  headline-lg-mobile:
    fontFamily: Public Sans
    fontSize: 32px
    fontWeight: '700'
    lineHeight: 40px
    letterSpacing: -0.01em
  headline-md:
    fontFamily: Public Sans
    fontSize: 30px
    fontWeight: '600'
    lineHeight: 36px
  headline-sm:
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
    fontWeight: '600'
    lineHeight: 20px
    letterSpacing: 0.01em
  label-sm:
    fontFamily: Public Sans
    fontSize: 12px
    fontWeight: '500'
    lineHeight: 16px
rounded:
  sm: 0.25rem
  DEFAULT: 0.5rem
  md: 0.75rem
  lg: 1rem
  xl: 1.5rem
  full: 9999px
spacing:
  unit: 4px
  container-max: 1280px
  gutter: 24px
  margin-mobile: 16px
  margin-desktop: 40px
---

## Brand & Style

The design system is engineered for a government internship portal, emphasizing authority, stability, and accessibility. The brand personality is institutional yet inviting, designed to bridge the gap between high-level governance and emerging talent. 

The visual style is **Corporate / Modern**, leaning heavily into a "Civic Professionalism" aesthetic. It utilizes a structured layout, generous white space, and a refined color palette to evoke a sense of reliability. Every element is designed to feel permanent and trustworthy, ensuring users feel secure while navigating career-defining opportunities.

## Colors

The palette is anchored by **Deep Emerald**, a color representing growth, stability, and the formal nature of government institutions. **Slate Gray** provides a grounding secondary tone for supporting text and UI elements, ensuring high legibility and a neutral professional backdrop.

- **Primary (Deep Emerald):** Used for key branding elements, primary actions, and structural headers.
- **Secondary (Slate Gray):** Utilized for secondary buttons, borders, and icon states.
- **Tertiary (Emerald Green):** A lighter green reserved for success states, badges, and accents.
- **Neutral:** A range of cool grays (Slate-50 to Slate-900) ensures a clean, paper-like interface that prioritizes content over decoration.

## Typography

The design system exclusively uses **Public Sans**, a typeface specifically designed for government interfaces. It offers exceptional legibility and a neutral, institutional voice.

- **Headlines:** Use Bold and Semi-Bold weights with tight letter spacing for a commanding presence.
- **Body:** Standardized at 16px for optimal readability across all documents and job descriptions.
- **Labels:** Used for metadata, tags, and form headers, utilizing medium weights to differentiate from body text without being distracting.

## Layout & Spacing

The layout follows a **Fixed Grid** philosophy on desktop to maintain an authoritative, structured appearance, transitioning to a fluid model on mobile devices.

- **Desktop:** A 12-column grid with a 1280px max-width. Content is centered with generous side margins to prevent eye strain.
- **Tablet:** 8-column grid with 24px margins.
- **Mobile:** 4-column grid with 16px margins. 
- **Rhythm:** Spacing follows a base-4 increment system. Use larger gaps (48px+) between distinct sections and smaller gaps (8-16px) between related components like labels and inputs.

## Elevation & Depth

To maintain a sense of stability and professional "flatness," this design system avoids aggressive shadows. Instead, it utilizes **Tonal Layers** and **Low-Contrast Outlines**.

- **Surfaces:** The primary background is neutral white. Secondary sections or "containers" use a very light gray (Slate-50) to create separation.
- **Borders:** Subtle 1px borders in Slate-200 are the primary method of defining cards and input fields.
- **Depth:** A single, very soft ambient shadow (0px 4px 12px, 5% opacity Slate) is reserved for floating elements like dropdown menus or active modal windows to signify they sit above the base plane.

## Shapes

The shape language is defined as **Rounded (Level 2)**. This balance avoids the harshness of sharp corners while steering clear of the overly "bubbly" feel of high-radius pills. 

- **Standard Components:** Buttons and inputs use a 0.5rem (8px) radius.
- **Cards:** Large containers use a 1rem (16px) radius to soften the overall interface.
- **System Icons:** Should follow the same logic, utilizing slightly rounded caps and joins rather than geometric sharp points.

## Components

### Buttons
- **Primary:** Solid Deep Emerald with white text. High contrast, 8px radius.
- **Secondary:** Slate-100 background with Deep Emerald text. Used for less critical actions.
- **Ghost:** Transparent background with a 1px Slate-200 border for tertiary actions.

### Inputs & Forms
- Fields use a white background with a 1px Slate-300 border. 
- On focus, the border shifts to Deep Emerald with a subtle 2px outer glow in the same color (20% opacity).
- Labels are always positioned above the input in `label-md` style for maximum accessibility.

### Cards
- White background, 1px Slate-200 border, and 16px padding. 
- Used for internship listings and application summaries. 
- Hover states should slightly darken the border to Slate-400 rather than lifting the card.

### Chips & Status Badges
- Used for "Application Status" (e.g., Pending, Approved, Closed).
- Small 4px radius.
- Use low-saturation background tints (e.g., light green for success, light amber for warning) with high-saturation text for readability.

### Progress Indicators
- A thick, 8px horizontal bar in Deep Emerald used during multi-step application processes to provide a sense of momentum and completion.