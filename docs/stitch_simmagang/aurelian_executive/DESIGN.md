---
name: Aurelian Executive
colors:
  surface: '#0c1322'
  surface-dim: '#0c1322'
  surface-bright: '#323949'
  surface-container-lowest: '#070e1d'
  surface-container-low: '#141b2b'
  surface-container: '#191f2f'
  surface-container-high: '#232a3a'
  surface-container-highest: '#2e3545'
  on-surface: '#dce2f7'
  on-surface-variant: '#d8c3ad'
  inverse-surface: '#dce2f7'
  inverse-on-surface: '#293040'
  outline: '#a08e7a'
  outline-variant: '#534434'
  surface-tint: '#ffb95f'
  primary: '#ffc174'
  on-primary: '#472a00'
  primary-container: '#f59e0b'
  on-primary-container: '#613b00'
  inverse-primary: '#855300'
  secondary: '#4edea3'
  on-secondary: '#003824'
  secondary-container: '#00a572'
  on-secondary-container: '#00311f'
  tertiary: '#8fd5ff'
  on-tertiary: '#00344a'
  tertiary-container: '#1abdff'
  on-tertiary-container: '#004966'
  error: '#ffb4ab'
  on-error: '#690005'
  error-container: '#93000a'
  on-error-container: '#ffdad6'
  primary-fixed: '#ffddb8'
  primary-fixed-dim: '#ffb95f'
  on-primary-fixed: '#2a1700'
  on-primary-fixed-variant: '#653e00'
  secondary-fixed: '#6ffbbe'
  secondary-fixed-dim: '#4edea3'
  on-secondary-fixed: '#002113'
  on-secondary-fixed-variant: '#005236'
  tertiary-fixed: '#c5e7ff'
  tertiary-fixed-dim: '#7fd0ff'
  on-tertiary-fixed: '#001e2d'
  on-tertiary-fixed-variant: '#004c6a'
  background: '#0c1322'
  on-background: '#dce2f7'
  surface-variant: '#2e3545'
typography:
  display-lg:
    fontFamily: Hanken Grotesk
    fontSize: 48px
    fontWeight: '600'
    lineHeight: '1.1'
    letterSpacing: -0.02em
  headline-lg:
    fontFamily: Hanken Grotesk
    fontSize: 32px
    fontWeight: '600'
    lineHeight: '1.2'
    letterSpacing: -0.01em
  headline-lg-mobile:
    fontFamily: Hanken Grotesk
    fontSize: 24px
    fontWeight: '600'
    lineHeight: '1.2'
  title-md:
    fontFamily: Hanken Grotesk
    fontSize: 20px
    fontWeight: '500'
    lineHeight: '1.4'
  body-md:
    fontFamily: Hanken Grotesk
    fontSize: 16px
    fontWeight: '400'
    lineHeight: '1.6'
  label-sm:
    fontFamily: Geist
    fontSize: 12px
    fontWeight: '500'
    lineHeight: '1.0'
    letterSpacing: 0.05em
rounded:
  sm: 0.25rem
  DEFAULT: 0.5rem
  md: 0.75rem
  lg: 1rem
  xl: 1.5rem
  full: 9999px
spacing:
  base: 8px
  container-padding: 32px
  gutter: 24px
  margin-mobile: 16px
  max-width: 1440px
---

## Brand & Style
The design system is engineered for high-stakes executive environments, prioritizing clarity, prestige, and a sense of "quiet luxury." The brand personality is authoritative yet sophisticated, utilizing a dark-mode-first approach to reduce eye strain during extended analytical sessions.

The aesthetic leans heavily into **Glassmorphism** and **Minimalism**. It creates depth through light-refracting layers rather than heavy shadows, mimicking the look of premium physical materials like obsidian and polished glass. The user experience should feel effortless, fluid, and exclusive, evoking the same emotional response as a high-end luxury watch or a private lounge.

## Colors
The palette is anchored by a deep obsidian background to establish an infinite sense of depth.

- **Primary (Gold):** Used sparingly for high-value actions, brand moments, and critical data points. It represents wealth and precision.
- **Secondary (Emerald):** Reserved strictly for positive growth, success states, and "system healthy" indicators.
- **Neutral:** A range of cool-toned greys derived from the #111827 base to maintain a cohesive atmospheric feel.
- **Surface Strategy:** Surfaces use semi-transparent fills (e.g., `rgba(17, 24, 39, 0.7)`) to allow background blurs and gradients to bleed through, creating the glass effect.

## Typography
The design system utilizes **Hanken Grotesk** as the primary typeface for its sharp, contemporary geometry and high legibility. It provides the "Executive Sans-serif" aesthetic required for a premium dashboard. For technical data and UI labels, **Geist** is used to introduce a precise, developer-grade clarity that feels engineered and trustworthy.

Typography should favor generous line heights for body text to maintain an airy, premium feel. Headlines should use tighter letter spacing to appear more "locked-in" and authoritative.

## Layout & Spacing
The system employs a **Fluid Grid** model with a strictly enforced 8px spacing scale. 

- **Desktop:** A 12-column grid with 24px gutters. Dashboard widgets should span in increments of 3 or 4 columns to maintain symmetry.
- **Container Strategy:** Content is housed in "Glass Containers." These containers use generous internal padding (min 24px) to ensure data visualization doesn't feel cramped.
- **Safe Zones:** Always maintain a 32px outer margin on desktop to let the layout "breathe" against the edges of the viewport.

## Elevation & Depth
Depth is communicated through **Refractive Layering** rather than traditional drop shadows.

- **Level 0 (Background):** Deepest layer (#030712).
- **Level 1 (Dashboard Canvas):** Surface color with 1px stroke (rgba 255, 255, 255, 0.05) to define boundaries.
- **Level 2 (Glass Cards):** 70% opacity fill with a 20px `backdrop-filter: blur()`. A subtle "inner glow" 1px top border (Gold at 10% opacity) simulates light hitting the top edge of a glass pane.
- **Level 3 (Modals/Popovers):** Higher opacity (90%) and a more pronounced 40px backdrop blur with a faint outer ambient glow (Gold tint, 5% opacity).

## Shapes
A "Rounded" approach (0.5rem base) is used to soften the technical nature of the dashboard. This strikes a balance between the clinical sharp edges of traditional finance tools and the overly playful nature of consumer apps. 

- **Standard Buttons:** 8px radius.
- **Dashboard Cards:** 16px radius (`rounded-lg`).
- **Form Inputs:** 8px radius.
- **Status Pills:** Fully rounded (pill-shaped) to distinguish them from actionable buttons.

## Components

### Buttons
Primary buttons use a solid Gold (#F59E0B) fill with black text for maximum contrast. Secondary buttons should be "Ghost" style with a 1px white border at 20% opacity and a hover state that increases backdrop blur.

### Cards & Containers
Every card is a "Glass Pane." Use a 1px border with a linear gradient (top-left to bottom-right) starting at `white (10%)` and ending at `white (0%)`. This creates a subtle metallic edge reflection.

### Inputs
Fields should have a dark, recessed appearance (`rgba(0,0,0,0.2)`) with a 1px border. On focus, the border transitions to Gold, and a subtle gold outer glow (4px blur) appears.

### Iconography
Icons should be "Thin" or "Light" stroke weights (1.5px). Use duotone styles where the secondary element has a 30% opacity to maintain the transparent, airy theme.

### Data Visualization
Charts should utilize gradients. Success lines should transition from `Emerald (100%)` to `Emerald (0%)` in their area fills. Data points should have a "pulsing" glow effect when highlighted.