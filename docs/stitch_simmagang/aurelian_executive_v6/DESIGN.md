---
name: Aurelian Executive V6
colors:
  surface: '#0c1322'
  surface-dim: '#0c1322'
  surface-bright: '#32394a'
  surface-container-lowest: '#070e1d'
  surface-container-low: '#151b2b'
  surface-container: '#191f2f'
  surface-container-high: '#232a3a'
  surface-container-highest: '#2e3545'
  on-surface: '#dce2f8'
  on-surface-variant: '#d0c5af'
  inverse-surface: '#dce2f8'
  inverse-on-surface: '#293041'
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
  tertiary: '#c3cee6'
  on-tertiary: '#263143'
  tertiary-container: '#a8b3ca'
  on-tertiary-container: '#3a4559'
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
  tertiary-fixed: '#d8e3fb'
  tertiary-fixed-dim: '#bcc7de'
  on-tertiary-fixed: '#111c2d'
  on-tertiary-fixed-variant: '#3c475a'
  background: '#0c1322'
  on-background: '#dce2f8'
  surface-variant: '#2e3545'
typography:
  display-lg:
    fontFamily: Hanken Grotesk
    fontSize: 48px
    fontWeight: '700'
    lineHeight: 56px
    letterSpacing: -0.02em
  display-lg-mobile:
    fontFamily: Hanken Grotesk
    fontSize: 32px
    fontWeight: '700'
    lineHeight: 40px
    letterSpacing: -0.01em
  headline-md:
    fontFamily: Hanken Grotesk
    fontSize: 24px
    fontWeight: '600'
    lineHeight: 32px
  headline-sm:
    fontFamily: Hanken Grotesk
    fontSize: 20px
    fontWeight: '600'
    lineHeight: 28px
  body-lg:
    fontFamily: Hanken Grotesk
    fontSize: 18px
    fontWeight: '400'
    lineHeight: 28px
  body-md:
    fontFamily: Hanken Grotesk
    fontSize: 16px
    fontWeight: '400'
    lineHeight: 24px
  label-md:
    fontFamily: Hanken Grotesk
    fontSize: 14px
    fontWeight: '500'
    lineHeight: 20px
    letterSpacing: 0.05em
  label-sm:
    fontFamily: Hanken Grotesk
    fontSize: 12px
    fontWeight: '600'
    lineHeight: 16px
    letterSpacing: 0.08em
rounded:
  sm: 0.125rem
  DEFAULT: 0.25rem
  md: 0.375rem
  lg: 0.5rem
  xl: 0.75rem
  full: 9999px
spacing:
  base: 8px
  container-padding: 24px
  gutter: 16px
  margin-mobile: 16px
  margin-desktop: 40px
---

## Brand & Style

The brand personality is authoritative, sophisticated, and exclusive. This design system is engineered for executive-level decision-makers who require high-density information presented with clarity and prestige. 

The aesthetic blends **Modern Corporate** precision with **Glassmorphism** depth. It evokes the feeling of a high-end physical cockpit or a luxury timepiece: dark, high-contrast, and meticulously polished. The primary emotional response should be one of confidence and strategic control. Imagery should be high-fidelity, utilizing deep depth-of-field and desaturated tones to allow the gold functional accents to command attention.

## Colors

The palette is anchored by "Midnight" (#0c1322), providing a deep, expansive foundation that reduces eye strain and emphasizes depth. 

- **Primary (Executive Gold):** #d4af37. Used sparingly for critical calls to action, active states, and primary data highlights. It represents value and precision.
- **Secondary (Pure White):** #ffffff. Reserved for high-priority typography and essential iconography to ensure maximum legibility against the dark void.
- **Surface (Slate Deep):** #1e293b. Used for card backgrounds and container strokes to create subtle separation from the base background.
- **Accents:** Use diminished gold tints for secondary data visualizations and muted grays (#64748b) for non-essential metadata.

## Typography

The design system utilizes **Hanken Grotesk** across all roles to maintain a unified, contemporary, and engineered feel. 

- **Headlines:** Use tighter letter-spacing and heavier weights to project strength.
- **Labels:** Always utilize uppercase with increased letter-spacing (5-8%) for a "technical" aesthetic in data headers and small captions.
- **Readability:** Maintain high contrast between white text and midnight backgrounds. Avoid using pure gold for long-form body text; restrict it to titles or highlighted figures.

## Layout & Spacing

The layout follows a **Fixed Grid** philosophy on desktop to ensure data visualizations remain proportional and balanced. 

- **Grid:** A 12-column grid with a maximum content width of 1440px. 
- **Rhythm:** An 8px linear scale governs all padding and margins. 
- **Adaptation:** 
  - **Desktop:** Large margins (40px) to provide "breathing room" for complex data.
  - **Tablet:** Transitions to 24px margins, maintaining the 12-column structure but collapsing secondary sidebars into drawers.
  - **Mobile:** 4-column grid with 16px margins. Information density is reduced, focusing on high-level KPIs and vertical stacking of cards.

## Elevation & Depth

Hierarchy is established through **Tonal Layers** and **Glassmorphism**. 

1. **Base:** The primary background is the darkest level (#0c1322).
2. **Cards/Containers:** Elevated surfaces use #1e293b with a subtle 1px border of #ffffff (10% opacity) to catch the light.
3. **Overlays:** Modals and menus utilize a backdrop blur (20px) with a semi-transparent Midnight fill (80% opacity) to maintain context while isolating the user's focus.
4. **Shadows:** Avoid heavy black shadows. Instead, use "Glows"—very low-spread, low-opacity gold shadows (#d4af37 at 15% opacity) for primary active elements to simulate a light-emitting interface.

## Shapes

The shape language is **Soft** and precise. This design system avoids hyper-rounded "playful" corners in favor of a disciplined architectural feel. 

Standard components use a 4px (0.25rem) radius. Larger dashboard cards and modal containers may use 8px (0.5rem) to soften the overall interface slightly without losing the professional edge. Buttons are never pill-shaped; they are always rectangular with the standard 4px radius.

## Components

- **Buttons:** 
  - *Primary:* Solid Gold fill (#d4af37) with black text. No border.
  - *Secondary:* Ghost style with white 1px border and white text.
- **Cards:** Dark slate fill with a subtle "inner glow" 1px stroke at the top to simulate luxury lighting.
- **Input Fields:** Darker than the card background, using a bottom-only border in Gold when focused.
- **Data Visualizations:** 
  - Lines and bars should use Gold (#d4af37) for the primary series.
  - Secondary series should use desaturated blues or grays.
  - Use gradients under line charts (Gold to Transparent) to add depth.
- **Chips/Status:** 
  - Use "Positive" (Emerald), "Negative" (Crimson), and "Warning" (Amber), but heavily desaturated to match the premium dark environment.
- **Executive Summary Tiles:** Large numerical displays in White, with the metric label in Gold uppercase (Label-sm).