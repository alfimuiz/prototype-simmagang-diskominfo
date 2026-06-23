---
name: Civic Warmth
colors:
  surface: '#fff8f5'
  surface-dim: '#e1d8d4'
  surface-bright: '#fff8f5'
  surface-container-lowest: '#ffffff'
  surface-container-low: '#fbf2ed'
  surface-container: '#f5ece7'
  surface-container-high: '#efe6e2'
  surface-container-highest: '#e9e1dc'
  on-surface: '#1e1b18'
  on-surface-variant: '#56423d'
  inverse-surface: '#34302c'
  inverse-on-surface: '#f8efea'
  outline: '#89726c'
  outline-variant: '#dcc0ba'
  surface-tint: '#9d422b'
  primary: '#9a4028'
  on-primary: '#ffffff'
  primary-container: '#b9573e'
  on-primary-container: '#fffbff'
  inverse-primary: '#ffb4a2'
  secondary: '#605e5a'
  on-secondary: '#ffffff'
  secondary-container: '#e6e2dc'
  on-secondary-container: '#666460'
  tertiary: '#4d6151'
  on-tertiary: '#ffffff'
  tertiary-container: '#667969'
  on-tertiary-container: '#f6fff4'
  error: '#ba1a1a'
  on-error: '#ffffff'
  error-container: '#ffdad6'
  on-error-container: '#93000a'
  primary-fixed: '#ffdbd2'
  primary-fixed-dim: '#ffb4a2'
  on-primary-fixed: '#3c0800'
  on-primary-fixed-variant: '#7e2b16'
  secondary-fixed: '#e6e2dc'
  secondary-fixed-dim: '#c9c6c1'
  on-secondary-fixed: '#1c1c18'
  on-secondary-fixed-variant: '#484743'
  tertiary-fixed: '#d3e8d5'
  tertiary-fixed-dim: '#b7ccb9'
  on-tertiary-fixed: '#0e1f13'
  on-tertiary-fixed-variant: '#394b3d'
  background: '#fff8f5'
  on-background: '#1e1b18'
  surface-variant: '#e9e1dc'
typography:
  display:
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
    letterSpacing: -0.01em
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
---

## Brand & Style
The design system is built on the principle of "dignified accessibility." It aims to transform the often cold, bureaucratic experience of government services into one that feels supportive, human, and clear. The brand personality is empathetic and reliable, prioritizing the user's emotional well-being during potentially stressful interactions.

The style is a blend of **Modern Minimalism** and **Organic Softness**. It avoids the clinical sharpness of traditional enterprise UI, opting instead for a "low-stress" visual environment. Key characteristics include generous whitespace to reduce cognitive load, a warm color palette that evokes a sense of community, and soft, rounded geometry that feels approachable rather than institutional.

## Colors
The palette is anchored by **Terracotta** (#C25E44) and **Cream** (#FDF9F3). Terracotta serves as the primary action color, providing warmth and a grounded, "earthy" reliability. Cream is used as the primary background surface to reduce the harsh glare associated with pure white, creating a paper-like, tactile quality.

**Secondary/Tertiary Accents:**
- **Sage Green (#4A5D4E):** Used for success states and secondary call-outs to reinforce the organic, calm aesthetic.
- **Deep Charcoal (#2D2926):** Used for text and high-contrast icons to ensure AAA accessibility.

Avoid using pure black or vibrant, "electric" blues/reds. Success and error states should be handled with softer, tinted variations of green and deep terracotta to maintain the gentle atmosphere.

## Typography
This design system utilizes **Hanken Grotesk** for all roles. Its clean, geometric construction combined with humanist touches makes it exceptionally readable and friendly. 

**Usage Guidelines:**
- **Hierarchy:** Use heavy weights (600-700) for headlines to create a clear "at-a-glance" structure.
- **Readability:** Body text should never drop below 16px to ensure accessibility for all age groups.
- **Contrast:** Maintain a high contrast ratio (minimum 4.5:1) between text and background. Use the Deep Charcoal for all primary reading content.
- **Line Height:** Generous line-heights are used to prevent text-heavy government forms from feeling overwhelming.

## Layout & Spacing
The layout follows a **fluid grid** model with an emphasis on vertical rhythm. 

- **Desktop:** 12-column grid with 24px gutters. Maximum content width is 1280px.
- **Tablet:** 8-column grid with 24px gutters.
- **Mobile:** 4-column grid with 16px gutters and 16px side margins.

Spacing is based on an 8px scale. To maintain the "organic" and "uncluttered" feel, use `lg` (48px) and `xl` (80px) spacing between major content sections. Form fields and related elements should use `sm` (12px) to `md` (24px) spacing to maintain grouping.

## Elevation & Depth
The design system avoids heavy shadows in favor of **Tonal Layers** and **Soft Ambient Occlusion**. Depth is communicated through subtle shifts in surface color and very soft, diffused shadows that mimic natural light.

- **Level 0 (Base):** Cream (#FDF9F3) - the main background.
- **Level 1 (Cards/Containers):** Pure White (#FFFFFF) with a 2px stroke of a slightly darker cream or a very soft 10% opacity Terracotta shadow (Blur: 12px, Y: 4px).
- **Level 2 (Interactive/Floating):** Pure White with a more pronounced, diffused shadow (Blur: 24px, Y: 8px) to indicate it is "lifted" and ready for interaction.

Stroke-based separation is preferred over shadow-based separation to maintain a clean, high-accessibility profile.

## Shapes
In accordance with the "Round Eight" requirement, the shape language is consistently soft. 

- **Standard Buttons/Inputs:** 0.5rem (8px) corner radius.
- **Cards/Modals:** 1rem (16px) corner radius.
- **Large Sections/Feature Banners:** 1.5rem (24px) corner radius.

This consistency in rounding removes "sharpness" from the interface, making the software feel safer and more inviting to use.

## Components
- **Buttons:** Primary buttons use a solid Terracotta fill with white text. Secondary buttons use a Terracotta 2px border with a transparent or Cream background. All buttons have 0.5rem rounded corners and generous horizontal padding (24px).
- **Inputs:** Fields use a white background with a subtle 1px border. On focus, the border thickens to 2px in Terracotta. Labels are always positioned above the input for maximum legibility.
- **Cards:** White containers with 1rem roundedness. Use these to group related information or as entry points for different services.
- **Chips/Badges:** Small, pill-shaped elements used for status or categories. Use low-saturation background tints (e.g., light sage, light terracotta) with high-contrast text.
- **Lists:** Use ample vertical padding (16px) between items and subtle horizontal dividers in a light beige tint.
- **Progress Indicators:** Soft, rounded bars in Terracotta to show completion in multi-step government forms, reducing "form fatigue."