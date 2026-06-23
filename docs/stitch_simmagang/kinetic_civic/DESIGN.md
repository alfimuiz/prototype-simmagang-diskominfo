---
name: Kinetic Civic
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
  on-surface-variant: '#494454'
  inverse-surface: '#2d3133'
  inverse-on-surface: '#eff1f3'
  outline: '#7b7486'
  outline-variant: '#cbc3d7'
  surface-tint: '#6d3bd7'
  primary: '#6b38d4'
  on-primary: '#ffffff'
  primary-container: '#8455ef'
  on-primary-container: '#fffbff'
  inverse-primary: '#d0bcff'
  secondary: '#515f74'
  on-secondary: '#ffffff'
  secondary-container: '#d5e3fd'
  on-secondary-container: '#57657b'
  tertiary: '#006577'
  on-tertiary: '#ffffff'
  tertiary-container: '#008096'
  on-tertiary-container: '#f9fdff'
  error: '#ba1a1a'
  on-error: '#ffffff'
  error-container: '#ffdad6'
  on-error-container: '#93000a'
  primary-fixed: '#e9ddff'
  primary-fixed-dim: '#d0bcff'
  on-primary-fixed: '#23005c'
  on-primary-fixed-variant: '#5516be'
  secondary-fixed: '#d5e3fd'
  secondary-fixed-dim: '#b9c7e0'
  on-secondary-fixed: '#0d1c2f'
  on-secondary-fixed-variant: '#3a485c'
  tertiary-fixed: '#acedff'
  tertiary-fixed-dim: '#4cd7f6'
  on-tertiary-fixed: '#001f26'
  on-tertiary-fixed-variant: '#004e5c'
  background: '#f7f9fb'
  on-background: '#191c1e'
  surface-variant: '#e0e3e5'
typography:
  display-lg:
    fontFamily: Inter
    fontSize: 48px
    fontWeight: '800'
    lineHeight: 56px
    letterSpacing: -0.02em
  display-lg-mobile:
    fontFamily: Inter
    fontSize: 36px
    fontWeight: '800'
    lineHeight: 42px
    letterSpacing: -0.02em
  headline-md:
    fontFamily: Inter
    fontSize: 30px
    fontWeight: '700'
    lineHeight: 38px
    letterSpacing: -0.01em
  headline-sm:
    fontFamily: Inter
    fontSize: 24px
    fontWeight: '700'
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
  label-md:
    fontFamily: Inter
    fontSize: 14px
    fontWeight: '600'
    lineHeight: 20px
    letterSpacing: 0.02em
  label-sm:
    fontFamily: Inter
    fontSize: 12px
    fontWeight: '700'
    lineHeight: 16px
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
  margin-desktop: 64px
---

## Brand & Style

This design system is engineered to bridge the gap between institutional reliability and youth-centric energy. It targets a generation that values speed, clarity, and digital-first interactions. The visual narrative is **Dynamic and Tech-Forward**, utilizing high-energy color accents against a grounded, professional foundation.

The aesthetic blends **Modern Minimalism** with **High-Contrast** elements. It uses expansive whitespace to ensure government information remains accessible, while injecting "digital vibrations" through vibrant gradients, micro-interactions, and sharp geometric patterns. The goal is to evoke a sense of momentum, progress, and inclusive empowerment.

## Colors

The palette centers on **Electric Violet**, a high-chroma purple that signifies innovation and digital fluency. This is balanced by **Charcoal**, providing the necessary gravity and legibility for official communications.

- **Primary (Electric Violet):** Used for action-oriented elements, active states, and brand highlights.
- **Secondary (Charcoal):** Reserved for primary text, deep backgrounds, and structural elements to maintain authority.
- **Tertiary (Electric Cyan):** An accent used sparingly for success states or to highlight data points within complex layouts.
- **Neutral:** A range of cool grays that prevent the interface from feeling "heavy," maintaining a fresh, airy atmosphere.

Color application should follow a 60-30-10 rule: 60% neutral/whites, 30% Charcoal for structure/text, and 10% Electric Violet for focused interaction.

## Typography

The design system exclusively utilizes **Inter** for its systematic, utilitarian, and highly legible characteristics. To achieve the "Dynamic" brand goal, typography relies on heavy weight contrasts (Extrabold for headlines vs. Regular for body) and tight letter-spacing on larger display sizes.

Large display type should be treated as a design element itself, often breaking traditional margins to create a sense of movement. For mobile accessibility, all display sizes scale down significantly to ensure no more than three words are hyphenated or broken awkwardly.

## Layout & Spacing

This design system uses a **Fluid Grid** model with a base-8 rhythmic scale. The layout is designed to feel "elastic"—stretching to maximize screen real estate on desktop while condensing into a focused vertical stack on mobile.

- **Desktop (1440px+):** 12-column grid, 64px outside margins, 24px gutters.
- **Tablet (768px - 1439px):** 8-column grid, 32px outside margins, 20px gutters.
- **Mobile (Up to 767px):** 4-column grid, 16px outside margins, 16px gutters.

Vertical rhythm is strictly maintained through multiples of 8px. Use larger spacing increments (XL) between major content sections to create a "breathable" and premium feel.

## Elevation & Depth

To maintain a "Tech-Forward" aesthetic without the clutter of traditional shadows, this design system uses **Tonal Layers** and **Soft Ambient Glows**. 

- **Surface Levels:** The base background is the lightest neutral. Containers use pure white or a secondary "Surface-2" tint (a very pale violet-gray) to differentiate sections.
- **The "Violet Glow":** High-priority interactive elements (like primary buttons or active cards) use a soft, diffused shadow tinted with the primary color (e.g., 15% opacity Electric Violet) to suggest they are "powered on."
- **Outlines:** Use subtle 1px borders in a medium-gray tint for low-elevation components like input fields, ensuring they feel "embedded" rather than floating.

## Shapes

The design system employs a **Rounded Twelve** logic (Base 0.5rem / 8px). This level of roundedness softens the technical nature of the font and colors, making the government program feel approachable and friendly.

- **Standard Elements:** Buttons and input fields use the base `0.5rem` (8px).
- **Containers:** Cards and modals use `rounded-lg` (1rem / 16px).
- **Feature Cards:** Hero sections or prominent call-outs can use `rounded-xl` (1.5rem / 24px) to emphasize the modern, "bubbly" tech aesthetic.

## Components

**Buttons:** 
- Primary: Solid Electric Violet with white text. High-contrast hover state (deepens the purple).
- Secondary: Charcoal outline with Charcoal text. 
- Tertiary: Transparent background with Electric Violet text, used for "cancel" or "back" actions.

**Chips/Tags:**
- Small, pill-shaped elements with 12px horizontal padding. Use light violet backgrounds with dark violet text for category tags.

**Input Fields:**
- White fill with a 1px Charcoal-200 border. On focus, the border thickens to 2px and changes to Electric Violet, accompanied by a subtle violet outer glow.

**Cards:**
- White background with a 1px soft border. For youth-oriented "feature" cards, use a slight gradient background (White to 5% Electric Violet) to draw the eye.

**Lists:**
- Use generous 16px padding between list items. Icons within lists should be housed in small, rounded-square containers with a light Electric Violet tint.

**Progress Indicators:**
- Thick, 8px bars with fully rounded end-caps. The track is a light neutral, while the progress fill is a vibrant gradient from Electric Violet to Electric Cyan.