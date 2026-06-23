---
name: Civic Warmth
colors:
  surface: '#fff8f4'
  surface-dim: '#e0d9d4'
  surface-bright: '#fff8f4'
  surface-container-lowest: '#ffffff'
  surface-container-low: '#faf2ee'
  surface-container: '#f4ece8'
  surface-container-high: '#eee7e2'
  surface-container-highest: '#e8e1dd'
  on-surface: '#1e1b19'
  on-surface-variant: '#56423d'
  inverse-surface: '#33302d'
  inverse-on-surface: '#f7efeb'
  outline: '#89726c'
  outline-variant: '#dcc0ba'
  surface-tint: '#9d422b'
  primary: '#9a4028'
  on-primary: '#ffffff'
  primary-container: '#b9573e'
  on-primary-container: '#fffbff'
  inverse-primary: '#ffb4a2'
  secondary: '#46626f'
  on-secondary: '#ffffff'
  secondary-container: '#c8e7f6'
  on-secondary-container: '#4c6875'
  tertiary: '#5d5c58'
  on-tertiary: '#ffffff'
  tertiary-container: '#767471'
  on-tertiary-container: '#fcffe3'
  error: '#ba1a1a'
  on-error: '#ffffff'
  error-container: '#ffdad6'
  on-error-container: '#93000a'
  primary-fixed: '#ffdbd2'
  primary-fixed-dim: '#ffb4a2'
  on-primary-fixed: '#3c0800'
  on-primary-fixed-variant: '#7e2b16'
  secondary-fixed: '#c8e7f6'
  secondary-fixed-dim: '#adcbda'
  on-secondary-fixed: '#001f29'
  on-secondary-fixed-variant: '#2e4b57'
  tertiary-fixed: '#e5e2dd'
  tertiary-fixed-dim: '#c8c6c2'
  on-tertiary-fixed: '#1c1c19'
  on-tertiary-fixed-variant: '#474743'
  background: '#fff8f4'
  on-background: '#1e1b19'
  surface-variant: '#e8e1dd'
typography:
  display-lg:
    fontFamily: Hanken Grotesk
    fontSize: 48px
    fontWeight: '700'
    lineHeight: 56px
    letterSpacing: -0.02em
  headline-lg:
    fontFamily: Hanken Grotesk
    fontSize: 32px
    fontWeight: '600'
    lineHeight: 40px
  headline-lg-mobile:
    fontFamily: Hanken Grotesk
    fontSize: 28px
    fontWeight: '600'
    lineHeight: 36px
  headline-md:
    fontFamily: Hanken Grotesk
    fontSize: 24px
    fontWeight: '600'
    lineHeight: 32px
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
    letterSpacing: 0.01em
  label-sm:
    fontFamily: Hanken Grotesk
    fontSize: 12px
    fontWeight: '600'
    lineHeight: 16px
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
  xs: 4px
  sm: 12px
  md: 24px
  lg: 48px
  xl: 80px
  gutter: 24px
  margin-mobile: 16px
  margin-desktop: 64px
  max-width: 1200px
---

## Brand & Style
The brand personality is rooted in the concept of "Human-Centric Governance." It aims to replace the cold, bureaucratic friction often associated with public services with a sense of approachability, clarity, and care. The target audience is the general public—diverse in age, digital literacy, and ability—requiring a UI that feels both authoritative and welcoming.

The design style is a blend of **Corporate Modern** and **Soft Minimalism**. It prioritizes high legibility and clear information hierarchy while using warm tones and soft edges to reduce user anxiety. The emotional response should be one of "reliable support"—users should feel that the system is efficient but ultimately built by people, for people.

## Colors
The palette is anchored by **Terracotta (#c25e44)**, used as the primary action color to provide warmth and clear direction. This is balanced by a **Deep Slate (#2d4a56)** secondary color for structural elements and headers, ensuring professional gravitas.

The background is a **Soft Cream (#f9f6f1)** rather than a harsh pure white, which reduces eye strain and reinforces the "warm" brand promise. Neutrals are slightly warmed grays to maintain harmony with the cream base. All color pairings for text and interactive elements must meet WCAG AA standards at a minimum, with a preference for AAA in core body copy.

## Typography
This design system utilizes **Hanken Grotesk** for all roles to maintain a cohesive, modern, and highly legible experience. Its clean geometries ensure clarity at small sizes, while its open apertures feel inviting.

- **Headlines:** Use semi-bold weights with tighter tracking to establish a strong visual anchor.
- **Body:** Specifically optimized for long-form reading of government policies or instructions. Use the `body-lg` for introductory paragraphs to improve scannability.
- **Labels:** Use medium or semi-bold weights to differentiate interactive metadata from static content.

## Layout & Spacing
The system employs a **fixed grid** approach for desktop to ensure a comfortable reading measure for text-heavy government content. On mobile, it shifts to a fluid layout.

- **Grid:** A 12-column grid on desktop (max-width 1200px) with 24px gutters.
- **Breakpoints:** Mobile (<600px), Tablet (600px-1024px), Desktop (>1024px).
- **Rhythm:** An 8px linear scale is used for all internal component padding and margins. Vertical rhythm is strictly enforced to guide the user through forms and sequential information.
- **Safe Areas:** On mobile, margins reduce to 16px to maximize horizontal real estate for touch targets.

## Elevation & Depth
To maintain an accessible and honest feel, this design system avoids heavy shadows and complex skeuomorphism. Instead, it uses **Tonal Layers** and **Soft Ambient Shadows**.

- **Surface Tiers:** The primary background is the Soft Cream. Higher-level containers (like cards or modals) use pure white to subtly lift them from the background.
- **Shadows:** When necessary for depth (e.g., dropdowns or floating action buttons), use a very soft, diffused shadow: `0px 4px 20px rgba(45, 74, 86, 0.08)`. The shadow color is tinted with the Deep Slate secondary color to avoid a "dirty" gray appearance.
- **Borders:** Low-contrast 1px strokes in a darkened version of the cream color are preferred over shadows for defining card boundaries, keeping the UI light and airy.

## Shapes
The shape language is consistently **Rounded**, reflecting the friendly and approachable brand personality. Sharp corners are avoided as they can feel aggressive or overly formal.

- **Small Components:** Checkboxes and small tags use `rounded-sm` (4px).
- **Standard Components:** Buttons and input fields use the base `rounded-md` (8px).
- **Large Components:** Cards, modals, and featured banners use `rounded-lg` (16px) or `rounded-xl` (24px) to create a soft, contained feeling.

## Components
- **Buttons:** Primary buttons use the Terracotta background with white text. They should have ample horizontal padding (24px) to ensure a large, accessible touch target. Secondary buttons use a Deep Slate stroke with Deep Slate text.
- **Input Fields:** Fields use a white background with a subtle 1px border. On focus, the border thickens to 2px in Terracotta to provide a clear "active" state for users with cognitive or visual impairments.
- **Cards:** Cards should be used to group related service information. They feature a white background, the `rounded-lg` corner radius, and a subtle 1px border.
- **Chips & Tags:** Used for status indicators (e.g., "Pending," "Approved"). They use low-saturation versions of the status colors (green, amber, red) to stay within the "warm" aesthetic without being visually jarring.
- **Lists:** Content lists use generous vertical spacing and horizontal dividers in a light cream-gray. Iconography in lists should be simple, thin-stroke, and use the Deep Slate color for clarity.
- **Progress Indicators:** For multi-step government forms, use a horizontal stepper with Terracotta active states to provide a clear sense of progression and completion.