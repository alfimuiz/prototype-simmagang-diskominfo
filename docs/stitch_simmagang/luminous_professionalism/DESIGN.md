---
name: Luminous Professionalism
colors:
  surface: '#f8f9ff'
  surface-dim: '#cbdbf5'
  surface-bright: '#f8f9ff'
  surface-container-lowest: '#ffffff'
  surface-container-low: '#eff4ff'
  surface-container: '#e5eeff'
  surface-container-high: '#dce9ff'
  surface-container-highest: '#d3e4fe'
  on-surface: '#0b1c30'
  on-surface-variant: '#45474c'
  inverse-surface: '#213145'
  inverse-on-surface: '#eaf1ff'
  outline: '#75777d'
  outline-variant: '#c5c6cd'
  surface-tint: '#545f73'
  primary: '#091426'
  on-primary: '#ffffff'
  primary-container: '#1e293b'
  on-primary-container: '#8590a6'
  inverse-primary: '#bcc7de'
  secondary: '#855300'
  on-secondary: '#ffffff'
  secondary-container: '#fea619'
  on-secondary-container: '#684000'
  tertiary: '#121515'
  on-tertiary: '#ffffff'
  tertiary-container: '#272929'
  on-tertiary-container: '#8f9090'
  error: '#ba1a1a'
  on-error: '#ffffff'
  error-container: '#ffdad6'
  on-error-container: '#93000a'
  primary-fixed: '#d8e3fb'
  primary-fixed-dim: '#bcc7de'
  on-primary-fixed: '#111c2d'
  on-primary-fixed-variant: '#3c475a'
  secondary-fixed: '#ffddb8'
  secondary-fixed-dim: '#ffb95f'
  on-secondary-fixed: '#2a1700'
  on-secondary-fixed-variant: '#653e00'
  tertiary-fixed: '#e2e2e2'
  tertiary-fixed-dim: '#c6c6c7'
  on-tertiary-fixed: '#1a1c1c'
  on-tertiary-fixed-variant: '#454747'
  background: '#f8f9ff'
  on-background: '#0b1c30'
  surface-variant: '#d3e4fe'
typography:
  headline-lg:
    fontFamily: Public Sans
    fontSize: 40px
    fontWeight: '700'
    lineHeight: 48px
    letterSpacing: -0.02em
  headline-lg-mobile:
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
    fontFamily: Atkinson Hyperlegible Next
    fontSize: 14px
    fontWeight: '600'
    lineHeight: 20px
    letterSpacing: 0.01em
  label-sm:
    fontFamily: Atkinson Hyperlegible Next
    fontSize: 12px
    fontWeight: '500'
    lineHeight: 16px
    letterSpacing: 0.02em
rounded:
  sm: 0.125rem
  DEFAULT: 0.25rem
  md: 0.375rem
  lg: 0.5rem
  xl: 0.75rem
  full: 9999px
spacing:
  base: 8px
  gutter: 24px
  margin-mobile: 16px
  margin-desktop: 64px
  max-width: 1280px
---

## Brand & Style
This design system shifts away from heavy saturation toward a high-clarity, minimalist aesthetic that prioritizes focus and legibility. The brand personality is "Airy, Professional, and Trustworthy." It is designed for institutional, government, or high-end professional services where clarity of information is paramount.

The design style is **Minimalism** with a focus on negative space. It utilizes white as the primary structural element to create an expansive, open feel. By removing visual noise and relying on a strict typographic hierarchy, the UI evokes an emotional response of calm authority and precision. Warmth is retained not through large surfaces, but through deliberate, micro-moment accents that guide the user's attention without overwhelming the senses.

## Colors
The palette is dominated by **Pure White (#FFFFFF)**, which serves as the base for all main surfaces and page backgrounds. This creates a "limitless" canvas that enhances readability.

- **Primary:** Deep Slate (#1E293B) is used for all primary text, iconography, and high-emphasis functional elements. This provides the necessary contrast against the white backdrop.
- **Accent:** A warm Amber (#F59E0B) is used sparingly. It is reserved for active states (e.g., current tab, focused input border) or critical calls to action.
- **Neutral:** A Mid-Tone Slate (#64748B) is used for secondary text and decorative dividers to maintain a soft but clear hierarchy.
- **Surface:** All containers use white, with separation achieved through subtle borders or tonal shifts rather than shadows.

## Typography
The typography utilizes **Public Sans** for its institutional clarity and neutral, professional tone. It is a font designed for readability across digital interfaces. For functional labels and accessibility-critical small text, **Atkinson Hyperlegible Next** is employed to ensure maximum distinction between characters.

Headlines should use tight tracking and bold weights to provide a strong visual anchor on the white background. Body text maintains generous line heights (1.5x) to prevent eye fatigue during long reading sessions. All text should default to the Deep Slate primary color, never true black, to keep the professional feel "soft" yet high-contrast.

## Layout & Spacing
The layout follows a **Fluid Grid** model with significant breathing room. 

- **Desktop:** 12-column grid with a 1280px max-width. Margins are intentionally wide (64px) to reinforce the airy aesthetic.
- **Mobile:** 4-column grid with 16px margins. 
- **Rhythm:** An 8px base unit governs all padding and margins. Vertical rhythm is emphasized by using larger gaps between sections (64px+) than within components (8px-24px), allowing content to "float" comfortably.
- **Alignment:** Left-aligned content is preferred to maintain a structured, editorial feel.

## Elevation & Depth
In this design system, depth is communicated through **Low-Contrast Outlines** and **Tonal Layers** rather than shadows. 

Avoid drop shadows entirely to maintain the minimalist, flat aesthetic. Instead, separate UI elements from the white background using a 1px border in a very light neutral tint (#E2E8F0). When an element needs to "elevate" (like a dropdown or modal), use a slightly off-white surface (#F8FAFC) combined with a crisp, thin border. This creates a "stacked paper" effect that feels tactile but clean.

## Shapes
The shape language is **Soft** and restrained. A subtle 4px (0.25rem) radius is applied to buttons, input fields, and cards. This slight softening prevents the UI from feeling too "sharp" or aggressive while maintaining a professional, structured appearance. 

Large containers and sections should remain sharp-cornered (0px) to define the boundaries of the grid, while interactive elements receive the soft radius to signal touchpoints.

## Components

- **Buttons:** Primary buttons use the Deep Slate (#1E293B) background with white text. Secondary buttons are white with a Slate border. The warm Amber accent is used exclusively for the hover/active state border or underline.
- **Input Fields:** Use a white background with a 1px border in light neutral. On focus, the border transitions to the warm Amber accent with no outer glow.
- **Cards:** Cards are defined by a 1px light grey border (#E2E8F0) and zero shadow. The background must remain pure white. Use generous internal padding (min 24px).
- **Lists:** Items are separated by subtle horizontal rules (1px, #F1F5F9). Avoid zebra-striping; use white for all rows to maintain the airy feel.
- **Chips:** Small, rounded labels with a light neutral background and Slate text. Used for categorization without drawing excessive attention.
- **Navigation:** Top navigation should be transparent or white, using weight and color (Deep Slate) to indicate the active page, with a 2px Amber bottom-border for the active state.