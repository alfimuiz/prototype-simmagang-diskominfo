---
name: Modern Governance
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
  on-surface-variant: '#45464d'
  inverse-surface: '#213145'
  inverse-on-surface: '#eaf1ff'
  outline: '#76777d'
  outline-variant: '#c6c6cd'
  surface-tint: '#565e74'
  primary: '#000000'
  on-primary: '#ffffff'
  primary-container: '#131b2e'
  on-primary-container: '#7c839b'
  inverse-primary: '#bec6e0'
  secondary: '#006a61'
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
  secondary-fixed-dim: '#6bd8cb'
  on-secondary-fixed: '#00201d'
  on-secondary-fixed-variant: '#005049'
  tertiary-fixed: '#e1e0ff'
  tertiary-fixed-dim: '#c0c1ff'
  on-tertiary-fixed: '#07006c'
  on-tertiary-fixed-variant: '#2f2ebe'
  background: '#f8f9ff'
  on-background: '#0b1c30'
  surface-variant: '#d3e4fe'
typography:
  display-lg:
    fontFamily: Public Sans
    fontSize: 48px
    fontWeight: '700'
    lineHeight: 60px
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
  title-lg:
    fontFamily: Public Sans
    fontSize: 20px
    fontWeight: '600'
    lineHeight: 28px
  title-md:
    fontFamily: Public Sans
    fontSize: 16px
    fontWeight: '600'
    lineHeight: 24px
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
  label-md:
    fontFamily: Public Sans
    fontSize: 12px
    fontWeight: '600'
    lineHeight: 16px
    letterSpacing: 0.05em
  code:
    fontFamily: monospace
    fontSize: 14px
    fontWeight: '400'
    lineHeight: 20px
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
  margin-desktop: 40px
---

## Brand & Style
The design system is engineered for high-fidelity administrative environments, blending the authority of government institutionalism with the agility of a premium SaaS platform. The aesthetic is defined by "Modern Governance"—a style that prioritizes clarity, systematic order, and a tech-forward posture.

The personality is professional and reliable, yet avoids the stagnation of legacy systems through the use of sharp execution and purposeful color accents. The emotional response should be one of "empowered efficiency." Users should feel they are interacting with a high-performance tool that is both serious about its data and modern in its delivery.

Visual principles:
- **Precision over Ornament:** Every element serves a functional purpose.
- **Deep Hierarchy:** Clear distinction between data, actions, and navigation.
- **Structured Tech-Forwardness:** Utilizing subtle gradients and layered surfaces to move beyond flat design into a more sophisticated, dimensional interface.

## Colors
The palette is anchored by **Midnight Slate**, providing a stable, authoritative foundation for headers and primary navigation. **Teal** acts as the primary action color, signifying growth and digital progress, while **Indigo** serves as a secondary accent for specialized data visualizations or interactive highlights.

- **Primary (Midnight Slate):** Used for typography, sidebars, and high-level structural components.
- **Secondary (Teal):** Used for primary calls-to-action, success states, and progress indicators.
- **Accent (Indigo):** Reserved for focus states, secondary buttons, and tech-centric highlights.
- **Neutrals:** A scale of Blue-Greys ensures the interface feels "cool" and technical rather than muddy or warm.
- **Status Indicators:** Saturated tones for error, warning, and success to ensure immediate recognition within complex data tables.

## Typography
This design system utilizes **Public Sans** exclusively to maintain a clean, institutional, yet highly readable environment. As a typeface designed for government use, it excels in legibility across varied screen sizes and densities.

Hierarchy is established through weight and subtle letter-spacing adjustments:
- **Headlines:** Use Semi-Bold (600) or Bold (700) with slight negative tracking to feel tight and modern.
- **Body Text:** Uses Regular (400) for maximum readability. Line heights are generous (1.5x) to prevent fatigue during long reading sessions.
- **Labels:** Small caps or uppercase with 5% tracking are used for metadata, table headers, and overlines to distinguish them from interactive content.

## Layout & Spacing
The layout follows a **Fluid Grid** model with strict 8px logic. This ensures mathematical consistency across all components and layouts.

- **Desktop (1440px+):** 12-column grid, 24px gutters, 40px outer margins. Sidebar navigation is typically fixed at 280px.
- **Tablet (768px - 1439px):** 8-column grid, 24px gutters, 24px outer margins.
- **Mobile (Up to 767px):** 4-column grid, 16px gutters, 16px outer margins.

Spacing is applied using a scale of multiples of 8. Content containers should utilize `md` (24px) padding as a default for internal density.

## Elevation & Depth
Depth is achieved through **Tonal Layering** and **Ambient Shadows**, avoiding heavy skeuomorphism in favor of a "stacked" paper approach.

- **Level 0 (Background):** #F8FAFC. The lowest layer.
- **Level 1 (Cards/Containers):** Pure white with a 1px border (#E2E8F0) and a very soft, low-opacity shadow (0px 1px 3px rgba(15, 23, 42, 0.08)).
- **Level 2 (Dropdowns/Modals):** Pure white with a more pronounced shadow (0px 10px 15px -3px rgba(15, 23, 42, 0.1)) to indicate a distinct lift from the UI.
- **Active State:** Elements like pressed buttons or active tabs use a subtle inset shadow or a solid 2px border in the secondary color.

## Shapes
The design system uses a **Rounded** shape language with an 8px (0.5rem) base radius. This creates a friendly yet professional balance, avoiding the "toy-like" feel of pills or the "harshness" of sharp corners.

- **Standard (8px):** Applied to buttons, input fields, and standard card containers.
- **Large (16px):** Reserved for major layout sections or large modal containers.
- **Full (999px):** Used exclusively for status badges (chips) and avatars.

## Components

### Buttons
- **Primary:** Solid Teal (#0D9488) with white text. 8px radius. Subtle hover transition to a darker teal.
- **Secondary:** Transparent background with a 1px Indigo (#6366F1) border and Indigo text.
- **Ghost:** No border or background. Midnight Slate text. Used for tertiary actions.

### Input Fields
- White background with #CBD5E1 borders. On focus, the border shifts to Teal (#0D9488) with a 2px outer glow (ring) of the same color at 20% opacity.

### Chips & Badges
- Used for status. Success uses light green background with dark green text; Warning uses light amber with dark amber text. All chips use a "Full" pill-shaped radius.

### Lists & Tables
- Table headers use `label-md` typography with a light grey (#F1F5F9) background. Rows use a 1px bottom border only (#F1F5F9) to maintain a clean horizontal flow.

### Cards
- White containers with 8px radius. They should include a subtle 1px border (#E2E8F0) rather than relying solely on shadows, ensuring visibility on all display qualities.

### Navigation
- Vertical Sidebar: Midnight Slate background, Indigo active-state indicators (left-edge 4px vertical bar), and white text at 90% opacity for inactive items.