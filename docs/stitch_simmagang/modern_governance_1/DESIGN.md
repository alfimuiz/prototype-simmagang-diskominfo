---
name: SIMMAGANG Admin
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
  on-surface-variant: '#45464d'
  inverse-surface: '#2d3133'
  inverse-on-surface: '#eff1f3'
  outline: '#76777d'
  outline-variant: '#c6c6cd'
  surface-tint: '#565e74'
  primary: '#000000'
  on-primary: '#ffffff'
  primary-container: '#131b2e'
  on-primary-container: '#7c839b'
  inverse-primary: '#bec6e0'
  secondary: '#016a61'
  on-secondary: '#ffffff'
  secondary-container: '#86f2e4'
  on-secondary-container: '#006f66'
  tertiary: '#000000'
  on-tertiary: '#ffffff'
  tertiary-container: '#07006c'
  on-tertiary-container: '#7073ff'
  error: '#ba1a1a'
  on-error: '#ffffff'
  error-container: '#ffdad6'
  on-error-container: '#93000a'
  primary-fixed: '#dae2fd'
  primary-fixed-dim: '#bec6e0'
  on-primary-fixed: '#131b2e'
  on-primary-fixed-variant: '#3f465c'
  secondary-fixed: '#89f5e7'
  secondary-fixed-dim: '#84d5ca'
  on-secondary-fixed: '#00201d'
  on-secondary-fixed-variant: '#005049'
  tertiary-fixed: '#e1e0ff'
  tertiary-fixed-dim: '#c0c1ff'
  on-tertiary-fixed: '#07006c'
  on-tertiary-fixed-variant: '#2f2ebe'
  background: '#f7f9fb'
  on-background: '#191c1e'
  surface-variant: '#e0e3e5'
typography:
  display-lg:
    fontFamily: Public Sans
    fontSize: 48px
    fontWeight: '700'
    lineHeight: '1.1'
    letterSpacing: -0.02em
  display-lg-mobile:
    fontFamily: Public Sans
    fontSize: 36px
    fontWeight: '700'
    lineHeight: '1.2'
  headline-xl:
    fontFamily: Public Sans
    fontSize: 32px
    fontWeight: '600'
    lineHeight: '1.25'
    letterSpacing: -0.01em
  headline-lg:
    fontFamily: Public Sans
    fontSize: 24px
    fontWeight: '600'
    lineHeight: '1.3'
  body-lg:
    fontFamily: Public Sans
    fontSize: 18px
    fontWeight: '400'
    lineHeight: '1.6'
  body-md:
    fontFamily: Public Sans
    fontSize: 16px
    fontWeight: '400'
    lineHeight: '1.5'
  body-sm:
    fontFamily: Public Sans
    fontSize: 14px
    fontWeight: '400'
    lineHeight: '1.5'
  label-md:
    fontFamily: Public Sans
    fontSize: 14px
    fontWeight: '600'
    lineHeight: '1'
    letterSpacing: 0.02em
  label-sm:
    fontFamily: Public Sans
    fontSize: 12px
    fontWeight: '500'
    lineHeight: '1'
rounded:
  sm: 0.25rem
  DEFAULT: 0.5rem
  md: 0.75rem
  lg: 1rem
  xl: 1.5rem
  full: 9999px
spacing:
  xs: 4px
  sm: 8px
  md: 16px
  lg: 24px
  xl: 32px
  2xl: 48px
  3xl: 64px
  gutter: 24px
  margin-desktop: 32px
  margin-mobile: 16px
  container-max: 1280px
---

## Brand & Style

The brand identity for SIMMAGANG is **Corporate Modern**, specifically tailored for government and educational administration. It evokes a sense of reliability, officiality, and structured efficiency. The visual style is rooted in a "Clean-Enterprise" aesthetic—utilizing a disciplined grid, generous white space, and a refined color palette that balances authoritative teals with professional slates.

The UI avoids decorative flourishes in favor of high-clarity information density. It uses subtle elevation to separate navigation from content canvases, creating a focused environment for high-volume data management and decision-making.

## Colors

The palette is anchored by **Slate Blue (#0f172a)** for core structural elements and brand identifiers, paired with a sophisticated **Deep Teal (#006a61)** acting as the functional primary for actions and active states. 

- **Primary & Secondary:** Used sparingly to highlight critical paths and brand presence.
- **Surface Strategy:** Employs a tiered grayscale (from `#ffffff` to `#eceef0`) to define content regions without heavy lines.
- **Semantic Logic:** Error states use a traditional crimson, while "Fixed" color variants (e.g., `secondary-fixed`) are reserved for AI-generated insights or high-attention banners to distinguish them from standard system feedback.

## Typography

The system utilizes **Public Sans** exclusively to maintain an institutional yet accessible feel. 

- **Hierarchy:** Display and Headline levels use tighter tracking and heavier weights (600-700) to command attention. 
- **Readability:** Body text is optimized for long-form data reading with a 1.5 - 1.6 line-height ratio. 
- **Utility:** Label styles are strictly for buttons, tags, and secondary metadata, often utilizing higher font weights to ensure legibility at small sizes.

## Layout & Spacing

The layout follows a **Fixed-Width Adaptive Grid** strategy. On desktop, the system is constrained by a 1280px max-width container, while the background extends infinitely.

- **Sidebar:** A fixed 256px (64 units) navigation column provides persistent access.
- **Grid:** A bento-style layout is used for the dashboard, utilizing a 4-column desktop grid that reflows to 1 column on mobile.
- **Spacing Rhythm:** Based on a 4px base unit. Standard component spacing is 16px (md) or 24px (lg). Large section vertical gaps use 32px (xl) or 48px (2xl).
- **Mobile Adaptations:** Margins shrink from 32px to 16px; navigation transforms from a persistent sidebar to a bottom tab bar for ergonomic "thumb-zone" access.

## Elevation & Depth

Visual hierarchy is established through **Tonal Layering** supplemented by **Precise Shadows**.

- **Level 0 (Surface):** The lowest layer, typically `#f7f9fb`.
- **Level 1 (Card/Nav):** Uses `#ffffff` with a subtle `shadow-level-1` (3px blur, 5% opacity). This is the primary container for interactive content.
- **Level 2 (Overlays/Dropdowns):** Uses a more pronounced `shadow-level-2` (15px blur, 10% opacity) to indicate temporary or floating UI elements.
- **Borders:** Thin 1px borders in `outline-variant` are used to define boundaries on white-on-white layouts, ensuring structural integrity even when shadows are minimal.

## Shapes

The shape language is **Refined and Rounded**. 

- **Standard Containers:** Cards and large blocks use 12px (0.75rem) corner radii to soften the enterprise feel.
- **Buttons & Small Components:** Use 8px (0.5rem) radii for a tighter, more functional look.
- **Avatars & Feedback Dots:** Utilize "Full" (9999px) rounding for distinct organic differentiation from data containers.
- **Sidebars:** Specifically use right-side rounding on active states to create "directional" focus into the main content area.

## Components

- **Buttons:** 
  - *Primary:* Filled with `#006a61`, white text, 8px rounding.
  - *Secondary:* Outlined with `outline` color, 1px stroke, subtle hover transition.
- **KPI Cards:** White background, 12px rounding, `shadow-level-1`. Icons are housed in tinted 10x10 rounded containers matched to the metric's semantic color.
- **Lists:** Clean rows with 1px border-bottom separators. Active or hovered items should reveal a 4px vertical "accent bar" on the left edge.
- **Inputs:** Search bars use a "Soft-Search" style: white background, 8px rounding, icon-prefix, and a 2px indigo focus ring when active.
- **Navigation (Mobile):** A 56px high bottom bar with centered "Action FAB" that breaks the top plane of the bar for visual emphasis.
- **Chips/Badges:** Small 4px rounded tags with high-contrast text-on-container backgrounds for status indicators (e.g., growth percentages).