---
name: Tech-Forward Modern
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
  tertiary-container: '#191c1e'
  on-tertiary-container: '#818486'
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
  tertiary-fixed: '#e0e3e5'
  tertiary-fixed-dim: '#c4c7c9'
  on-tertiary-fixed: '#191c1e'
  on-tertiary-fixed-variant: '#444749'
  background: '#f8f9ff'
  on-background: '#0b1c30'
  surface-variant: '#d3e4fe'
typography:
  headline-xl:
    fontFamily: Inter
    fontSize: 48px
    fontWeight: '700'
    lineHeight: 56px
    letterSpacing: -0.02em
  headline-lg:
    fontFamily: Inter
    fontSize: 32px
    fontWeight: '700'
    lineHeight: 40px
    letterSpacing: -0.02em
  headline-lg-mobile:
    fontFamily: Inter
    fontSize: 24px
    fontWeight: '700'
    lineHeight: 32px
    letterSpacing: -0.01em
  headline-md:
    fontFamily: Inter
    fontSize: 24px
    fontWeight: '600'
    lineHeight: 32px
  body-lg:
    fontFamily: Inter
    fontSize: 18px
    fontWeight: '400'
    lineHeight: 28px
  body-md:
    fontFamily: Inter
    fontSize: 16px
    fontWeight: '400'
    lineHeight: 24px
  body-sm:
    fontFamily: Inter
    fontSize: 14px
    fontWeight: '400'
    lineHeight: 20px
  label-md:
    fontFamily: Inter
    fontSize: 14px
    fontWeight: '600'
    lineHeight: 16px
    letterSpacing: 0.01em
  label-sm:
    fontFamily: Inter
    fontSize: 12px
    fontWeight: '500'
    lineHeight: 14px
    letterSpacing: 0.02em
rounded:
  sm: 0.25rem
  DEFAULT: 0.5rem
  md: 0.75rem
  lg: 1rem
  xl: 1.5rem
  full: 9999px
spacing:
  base-unit: 4px
  margin-mobile: 16px
  margin-desktop: 32px
  gutter: 24px
  container-max-width: 1280px
---

## Brand & Style
This design system embodies a "Tech-Forward Modern" aesthetic, prioritizing efficiency, precision, and clarity. The brand personality is professional yet innovative, catering to high-performance environments where information density must be balanced with visual breathing room.

The style is rooted in **Corporate Modernism** with a slight lean towards **Glassmorphism** for depth. It utilizes a structured, card-based interface that leverages subtle gradients and soft shadows to create a clear visual hierarchy. The goal is to evoke a sense of reliability and cutting-edge capability, ensuring the user feels in control of a sophisticated engine.

## Colors
The palette is anchored by **Midnight Slate**, providing a deep, authoritative foundation for headers and primary actions. **Vibrant Teal** serves as the high-energy accent, used for interactive states, progress indicators, and primary call-to-actions to draw the eye.

A spectrum of **Cool Grays** (ranging from Slate-50 to Slate-400) manages the UI's secondary information and structural borders. Surface colors should primarily use white or ultra-light gray (#F8FAFC) to maintain a crisp, clean environment that contrasts sharply with the dark primary tones.

## Typography
The design system utilizes **Inter** exclusively to achieve a systematic, utilitarian feel. The typeface is optimized for screen readability with its tall x-height and wide apertures. 

Headlines utilize tighter letter-spacing and heavier weights to command attention, while body text remains neutral and airy. Label styles are set in semi-bold or medium weights to ensure high legibility at smaller sizes within data-heavy components or navigation elements.

## Layout & Spacing
The system follows a **12-column fluid grid** for desktop and a **4-column grid** for mobile. A strict 4px/8px incremental spacing scale ensures mathematical harmony across all components.

Layouts are primarily card-based, where content is grouped into logical modules. On desktop, sidebars are typically fixed at 280px, while the main content area expands. Use generous padding within cards (minimum 24px) to ensure that the tech-forward aesthetic does not feel cluttered or overwhelming.

## Elevation & Depth
Depth is communicated through **ambient, soft shadows** and **tonal layering**.
- **Level 0 (Base):** Background color (#F8FAFC).
- **Level 1 (Cards/Surface):** White background with a 1px border in Cool Gray (#E2E8F0) or a very soft shadow (0px 1px 3px rgba(15, 23, 42, 0.05)).
- **Level 2 (Interactive/Floating):** Subtle shadow (0px 10px 15px -3px rgba(15, 23, 42, 0.1)).
- **Level 3 (Overlays):** Deep shadow (0px 20px 25px -5px rgba(15, 23, 42, 0.15)).

Subtle linear gradients (from #0F172A to #1E293B) can be applied to primary buttons and headers to give them a premium, metallic sheen without appearing dated.

## Shapes
Following the **ROUND_TWELVE** (12px) specification, the design system utilizes a "Rounded" shape language. This softens the professional tone, making the high-tech interface feel accessible.
- **Small elements (Checkboxes, Tags):** 4px - 6px radius.
- **Medium elements (Buttons, Inputs):** 8px - 10px radius.
- **Large elements (Cards, Modals):** 12px radius.

## Components
- **Buttons:** Primary buttons use the Midnight Slate background with a subtle Teal bottom-border or glow on hover. Text is white, uppercase or medium-weight.
- **Inputs:** Clean fields with a 1px Slate-200 border that transforms to a 2px Vibrant Teal border on focus. Icons should be used internally for context (e.g., search or date).
- **Chips/Tags:** Low-contrast background (Teal-50) with Vibrant Teal text for "Active" states; Slate-100 with Slate-600 text for "Inactive" or "Neutral" states.
- **Cards:** White containers with 12px corner radius. Headlines within cards should use `headline-md`. Padding should be consistent at 24px.
- **Lists:** Clean rows separated by 1px Slate-100 dividers. Hover states should use a subtle #F1F5F9 background tint.
- **Data Tables:** High-density, utilizing `body-sm` for cell content and `label-sm` for column headers in Slate-500.