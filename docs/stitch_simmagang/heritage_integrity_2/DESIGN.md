---
name: Heritage Integrity
colors:
  surface: '#f8f9ff'
  surface-dim: '#ccdbf3'
  surface-bright: '#f8f9ff'
  surface-container-lowest: '#ffffff'
  surface-container-low: '#eff4ff'
  surface-container: '#e6eeff'
  surface-container-high: '#dce9ff'
  surface-container-highest: '#d5e3fc'
  on-surface: '#0d1c2e'
  on-surface-variant: '#444651'
  inverse-surface: '#233144'
  inverse-on-surface: '#eaf1ff'
  outline: '#757682'
  outline-variant: '#c5c5d3'
  surface-tint: '#4059aa'
  primary: '#00236f'
  on-primary: '#ffffff'
  primary-container: '#1e3a8a'
  on-primary-container: '#90a8ff'
  inverse-primary: '#b6c4ff'
  secondary: '#5c5f61'
  on-secondary: '#ffffff'
  secondary-container: '#e0e3e5'
  on-secondary-container: '#626567'
  tertiary: '#4a1d00'
  on-tertiary: '#ffffff'
  tertiary-container: '#6c2e00'
  on-tertiary-container: '#ff8e49'
  error: '#ba1a1a'
  on-error: '#ffffff'
  error-container: '#ffdad6'
  on-error-container: '#93000a'
  primary-fixed: '#dce1ff'
  primary-fixed-dim: '#b6c4ff'
  on-primary-fixed: '#00164e'
  on-primary-fixed-variant: '#264191'
  secondary-fixed: '#e0e3e5'
  secondary-fixed-dim: '#c4c7c9'
  on-secondary-fixed: '#191c1e'
  on-secondary-fixed-variant: '#444749'
  tertiary-fixed: '#ffdbca'
  tertiary-fixed-dim: '#ffb68e'
  on-tertiary-fixed: '#331200'
  on-tertiary-fixed-variant: '#763300'
  background: '#f8f9ff'
  on-background: '#0d1c2e'
  surface-variant: '#d5e3fc'
typography:
  display-lg:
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
    fontSize: 24px
    fontWeight: '600'
    lineHeight: 32px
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
    fontWeight: '600'
    lineHeight: 20px
    letterSpacing: 0.05em
  caption:
    fontFamily: Public Sans
    fontSize: 12px
    fontWeight: '400'
    lineHeight: 16px
rounded:
  sm: 0.125rem
  DEFAULT: 0.25rem
  md: 0.375rem
  lg: 0.5rem
  xl: 0.75rem
  full: 9999px
spacing:
  unit: 4px
  container-max: 1280px
  gutter: 24px
  margin-mobile: 16px
  margin-desktop: 40px
  stack-sm: 8px
  stack-md: 16px
  stack-lg: 32px
---

## Brand & Style
The design system is anchored in a philosophy of **Institutional Prestige**. It aims to evoke feelings of permanence, trustworthiness, and historical authority, making it ideal for government, academic, or high-level legal environments. 

The aesthetic is a refined evolution of **Corporate Modernism**. It prioritizes clarity and formal structure over decorative flair. The interface should feel established and architectural, utilizing generous whitespace to provide a sense of "intellectual breathing room." Every element is designed to convey a sense of "Heritage Integrity"—balancing the gravity of traditional institutions with the efficiency of modern digital systems.

**Key Attributes:**
- **Authoritative:** Structured layouts and clear hierarchies.
- **Timeless:** Avoiding fleeting trends in favor of classic proportions.
- **Transparent:** High legibility and accessible navigation.

## Colors
The palette is centered on **Regal Blue**, representing stability and professionalism. **Golden Bronze** is used sparingly as an accent to denote high-value actions, prestigious status, or key highlights, reminiscent of gold-leaf detailing on historical documents.

- **Primary (Regal Blue):** Used for navigation backgrounds, primary buttons, and active states.
- **Secondary (Cool White):** Used for subtle section backgrounds and container fills to prevent pure-white fatigue.
- **Accent (Golden Bronze):** Reserved for notifications, primary call-to-action hover states, and achievement markers.
- **Neutral:** A range of slates used for typography and UI borders to maintain a professional, low-contrast environment.

## Typography
This design system utilizes **Public Sans** exclusively. As a typeface designed for government and institutional use, it offers exceptional clarity and a neutral yet strong personality.

- **Headlines:** Use Bold and Semi-Bold weights to establish a clear hierarchy. Display sizes should utilize slight negative letter-spacing for a more compact, authoritative look.
- **Body Text:** Standardized on 16px for optimal readability across all demographics.
- **Labels:** Small labels and metadata should use the All-Caps treatment with increased letter-spacing to distinguish them from body content and evoke a "tabular" or "archival" feel.

## Layout & Spacing
The layout follows a **Fixed Grid** philosophy for desktop to maintain the integrity of content density, transitioning to a fluid model for mobile devices.

- **Grid System:** A 12-column grid is standard for desktop (1280px max-width). Elements should align strictly to the grid to reinforce the "Institutional" structure.
- **Spacing Rhythm:** Based on a 4px baseline. Components use 8px (sm), 16px (md), and 32px (lg) increments for padding and margins.
- **Mobile Adaption:** On mobile, side margins shrink to 16px and complex multi-column layouts must stack vertically. All touch targets must maintain a minimum 44px height.

## Elevation & Depth
To maintain a prestigious and professional appearance, this design system avoids heavy shadows. Depth is communicated through **Tonal Layers** and **Refined Outlines**.

- **Surface Tiers:** The base background is white (#ffffff). Secondary containers use Cool White (#f8fafc) to create a subtle recessed effect.
- **Outlines:** Elements like cards and input fields use a 1px solid border in a soft neutral slate (#e2e8f0). 
- **Elevation Shadows:** When necessary (e.g., dropdowns or modals), use a single, highly diffused "Ambient Shadow" with 4% opacity and a 12px blur, avoiding any harsh edges.

## Shapes
In alignment with the institutional theme, the shape language is disciplined and structured. 

- **Corners:** Use **Soft (0.25rem)** roundedness for standard components like buttons and inputs. This provides a modern touch without appearing overly "bubbly" or informal.
- **Large Components:** Cards and modals may use `rounded-lg` (0.5rem) to provide a gentle distinction from smaller UI elements.
- **Strictness:** Avoid pill-shaped or circular elements unless they are icons or avatars.

## Components
- **Buttons:** Primary buttons use the Regal Blue fill with white text. They are rectangular with soft 4px corners. Ghost buttons use a 1px Regal Blue border.
- **Inputs:** Fields are defined by a light slate border and a 16px internal horizontal padding. Focus states should use a 2px Regal Blue border (not an outer glow).
- **Cards:** Cards should be flat, using a 1px border (#e2e8f0) and a white background. Header sections within cards should have a Cool White (#f8fafc) background to separate metadata from content.
- **Chips/Badges:** Used for status indicators. They should have a neutral grey background by default, with Golden Bronze reserved only for "High Priority" or "Verified" status.
- **Lists:** Use subtle horizontal dividers (1px, #f1f5f9) between items. List items should have a clear hover state using a 2% tint of Regal Blue.
- **Data Tables:** A core component for this system. Headers must be Semi-Bold Public Sans with a light grey background, utilizing the Label-MD typographic style.