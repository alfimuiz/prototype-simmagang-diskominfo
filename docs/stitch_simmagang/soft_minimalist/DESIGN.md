---
name: Soft Minimalist
colors:
  surface: '#f8f9ff'
  surface-dim: '#d1dbec'
  surface-bright: '#f8f9ff'
  surface-container-lowest: '#ffffff'
  surface-container-low: '#eef4ff'
  surface-container: '#e5eeff'
  surface-container-high: '#dfe9fa'
  surface-container-highest: '#d9e3f4'
  on-surface: '#121c28'
  on-surface-variant: '#464554'
  inverse-surface: '#27313e'
  inverse-on-surface: '#eaf1ff'
  outline: '#767586'
  outline-variant: '#c7c4d7'
  surface-tint: '#494bd6'
  primary: '#4648d4'
  on-primary: '#ffffff'
  primary-container: '#6063ee'
  on-primary-container: '#fffbff'
  inverse-primary: '#c0c1ff'
  secondary: '#47664b'
  on-secondary: '#ffffff'
  secondary-container: '#c6e9c7'
  on-secondary-container: '#4b6a4f'
  tertiary: '#5a5c5d'
  on-tertiary: '#ffffff'
  tertiary-container: '#737576'
  on-tertiary-container: '#fcfdfe'
  error: '#ba1a1a'
  on-error: '#ffffff'
  error-container: '#ffdad6'
  on-error-container: '#93000a'
  primary-fixed: '#e1e0ff'
  primary-fixed-dim: '#c0c1ff'
  on-primary-fixed: '#07006c'
  on-primary-fixed-variant: '#2f2ebe'
  secondary-fixed: '#c8ebca'
  secondary-fixed-dim: '#adcfaf'
  on-secondary-fixed: '#03210c'
  on-secondary-fixed-variant: '#304d35'
  tertiary-fixed: '#e1e3e4'
  tertiary-fixed-dim: '#c5c7c8'
  on-tertiary-fixed: '#191c1d'
  on-tertiary-fixed-variant: '#454748'
  background: '#f8f9ff'
  on-background: '#121c28'
  surface-variant: '#d9e3f4'
typography:
  display:
    fontFamily: Public Sans
    fontSize: 48px
    fontWeight: '700'
    lineHeight: 56px
    letterSpacing: -0.02em
  headline-lg:
    fontFamily: Public Sans
    fontSize: 32px
    fontWeight: '600'
    lineHeight: 40px
    letterSpacing: -0.01em
  headline-lg-mobile:
    fontFamily: Public Sans
    fontSize: 28px
    fontWeight: '600'
    lineHeight: 36px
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
    fontFamily: Public Sans
    fontSize: 14px
    fontWeight: '500'
    lineHeight: 20px
    letterSpacing: 0.01em
  label-sm:
    fontFamily: Public Sans
    fontSize: 12px
    fontWeight: '600'
    lineHeight: 16px
rounded:
  sm: 0.25rem
  DEFAULT: 0.5rem
  md: 0.75rem
  lg: 1rem
  xl: 1.5rem
  full: 9999px
spacing:
  unit: 8px
  container-max: 1200px
  gutter: 24px
  margin-mobile: 16px
  margin-desktop: 40px
  stack-sm: 8px
  stack-md: 24px
  stack-lg: 48px
---

## Brand & Style

This design system is built on the principles of **Soft Minimalism**, prioritizing user comfort, clarity, and emotional well-being. It moves away from the sterile coldness of traditional minimalism by introducing organic warmth and gentle tactile cues. The aesthetic is "airy," utilizing generous whitespace to reduce cognitive load and create a sense of digital "breathing room."

The target audience values focus and tranquility. The UI should feel like a premium, well-organized physical space—uncluttered, intentional, and inviting. By combining low-contrast backgrounds with high-quality typography, the system achieves a sophisticated balance of professional reliability and approachable softness.

## Colors

The palette is anchored by **Warm White (#FAF9F6)**, which serves as the primary canvas to reduce eye strain compared to pure white. 

- **Primary (Soft Indigo):** Used for primary actions, active states, and brand-critical elements. It provides a calm but clear focal point.
- **Secondary (Sage Green):** Applied to success states, gentle accents, or positive growth indicators.
- **Neutrals:** A range of soft grays is used for text and borders to maintain a low-contrast, harmonious environment. Avoid pure black (#000000); use Deep Slate (#1F2937) for maximum contrast text only.
- **Accents:** High-saturation colors are forbidden. Every hue should feel slightly desaturated or "dusty" to maintain the soft aesthetic.

## Typography

**Public Sans** is the sole typeface for this design system. Its neutral, rhythmic spacing and strong legibility support the minimalist narrative. 

- **Hierarchy:** Use weight (SemiBold to Bold) rather than size to denote importance where possible.
- **Readability:** Body text should maintain a line height of at least 1.5x the font size to ensure the "airy" feel extends to the content itself.
- **Tracking:** Use slight negative letter-spacing for large headlines to keep them cohesive, and slight positive tracking for small labels to ensure legibility.

## Layout & Spacing

The layout philosophy follows a **Fluid Grid with wide margins**. The goal is to center content and surround it with "safe zones" of empty space.

- **Grid:** Use a 12-column grid for desktop with 24px gutters. Elements should rarely span the full width of the screen; use centered containers to maintain focus.
- **Rhythm:** An 8px linear scale governs all padding and margins. 
- **White Space:** When in doubt, increase the margin. Sections should be separated by large vertical gaps (48px to 80px) to prevent the UI from feeling "crowded."
- **Mobile:** Transition to a 4-column grid with 16px side margins. Maintain generous vertical stacking to keep the touch targets comfortable.

## Elevation & Depth

This design system uses **Tonal Layering** and **Ambient Shadows** to create a sense of soft depth without harsh breaks in the layout.

- **Surfaces:** Use subtle shifts in background color (e.g., Warm White to a slightly cooler off-white) to define containment.
- **Shadows:** Avoid dark, heavy shadows. Instead, use "Indigo-tinted" shadows: very large blur radius (30px+), very low opacity (4-6%), and a slight color tint matching the primary indigo. This makes elements feel like they are floating gently rather than sitting heavily on a surface.
- **Outlines:** Use very thin (1px) borders in a shade only slightly darker than the background for low-contrast definition on interactive elements.

## Shapes

The shape language is defined by **Round Sixteen (16px)**. This large radius is the cornerstone of the "Soft" in Soft Minimalism.

- **Consistency:** Use 16px for all standard cards and containers. 
- **Nested Elements:** When nesting elements (like a button inside a card), the inner radius should be slightly smaller (e.g., 8px or 12px) to maintain visual harmony.
- **Interactive Elements:** Buttons and input fields must match the 16px radius to ensure a friendly, approachable tactile feel.

## Components

- **Buttons:** Primary buttons use a solid Soft Indigo fill with white text. Secondary buttons should use a ghost style (Warm White fill with a 1px soft gray border). All buttons feature 16px rounded corners and a subtle lift on hover.
- **Input Fields:** Use a subtle off-white background with no border in the default state. Upon focus, a 1px Indigo border appears with a soft glow effect.
- **Cards:** Cards are the primary organizational unit. They should have no border, a 16px radius, and a very soft ambient shadow.
- **Chips/Tags:** Use Sage Green with 10% opacity for the background and 100% opacity for the text to create a soft, legible status indicator.
- **Lists:** Use generous vertical padding (16px-20px) between list items. Use thin, 1px dividers that fade out toward the edges.
- **Feedback:** Success and error states should be communicated through soft color washes (Sage for success, muted Rose for error) rather than aggressive, high-contrast banners.