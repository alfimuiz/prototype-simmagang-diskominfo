---
name: Institutional Efficiency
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
  secondary: '#0051d5'
  on-secondary: '#ffffff'
  secondary-container: '#316bf3'
  on-secondary-container: '#fefcff'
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
  secondary-fixed: '#dbe1ff'
  secondary-fixed-dim: '#b4c5ff'
  on-secondary-fixed: '#00174b'
  on-secondary-fixed-variant: '#003ea8'
  tertiary-fixed: '#e0e3e5'
  tertiary-fixed-dim: '#c4c7c9'
  on-tertiary-fixed: '#191c1e'
  on-tertiary-fixed-variant: '#444749'
  background: '#f8f9ff'
  on-background: '#0b1c30'
  surface-variant: '#d3e4fe'
typography:
  headline-lg:
    fontFamily: Public Sans
    fontSize: 32px
    fontWeight: '700'
    lineHeight: '1.2'
    letterSpacing: -0.02em
  headline-lg-mobile:
    fontFamily: Public Sans
    fontSize: 24px
    fontWeight: '700'
    lineHeight: '1.2'
  headline-md:
    fontFamily: Public Sans
    fontSize: 24px
    fontWeight: '600'
    lineHeight: '1.3'
  headline-sm:
    fontFamily: Public Sans
    fontSize: 20px
    fontWeight: '600'
    lineHeight: '1.4'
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
    letterSpacing: 0.01em
  label-sm:
    fontFamily: Public Sans
    fontSize: 12px
    fontWeight: '500'
    lineHeight: '1'
rounded:
  sm: 0.125rem
  DEFAULT: 0.25rem
  md: 0.375rem
  lg: 0.5rem
  xl: 0.75rem
  full: 9999px
spacing:
  base: 8px
  margin-mobile: 16px
  margin-desktop: 32px
  gutter: 24px
  container-max: 1440px
---

## Brand & Style

The design system is engineered to project an image of institutional trust, technological proficiency, and administrative clarity. Designed for a government agency's digital workspace, it moves away from generic dashboard aesthetics toward a focused, modular "workspace" environment. 

The visual style is **Corporate Modern**, characterized by high-contrast information density, precise alignment, and a "utility-first" philosophy. The emotional response should be one of competence and reliability—ensuring that users (interns and administrators alike) feel they are operating within a high-standard, secure, and organized government ecosystem. 

Key design principles include:
- **Clarity over Decoration:** Every element serves a functional purpose.
- **Structured Hierarchy:** Utilizing clear spatial grouping to handle data-heavy internship management tasks.
- **Accessible Authority:** Maintaining high contrast and legible proportions to meet institutional accessibility standards.

## Colors

The palette is rooted in **Deep Navy**, symbolizing the foundation of trust and official authority. **Professional Blue** is used as an action color, signifying technological progress and interactivity. 

- **Primary (Deep Navy):** Reserved for core branding, sidebars, and primary headings. It provides the "weight" of the identity.
- **Secondary (Professional Blue):** Used for primary actions, progress indicators, and active states.
- **Neutral (Slate Gray & White):** A sophisticated range of grays manages the UI's secondary information, while "Clean White" serves as the primary surface color to maximize readability and "air" within the workspace.
- **Status Tints:** Use standard semantic colors (Success: Emerald, Warning: Amber, Error: Crimson) but desaturate them slightly to fit within the professional slate-based palette.

## Typography

This design system utilizes **Public Sans**, an open-source typeface designed for government interfaces. Its neutral, clean, and highly legible characteristics ensure that complex data and long-form information remain accessible.

- **Weight Usage:** Bold (700) and Semi-Bold (600) are used strictly for hierarchy and structural signaling. Body text remains at Regular (400) to prevent visual fatigue.
- **Scale:** A tight scale is used to maintain the "workspace" feel—avoiding overly large display type in favor of efficient information density.
- **Readability:** Line heights are slightly generous (1.5 - 1.6 for body) to facilitate reading of administrative documents and application forms.

## Layout & Spacing

The layout follows a **Fixed-Fluid Hybrid** model. The main content area lives within a structured 12-column grid that maximizes at 1440px, while sidebars and utility panels remain at fixed widths (e.g., 280px for the primary navigation).

- **Grid:** Use a 12-column system for desktop, 8-column for tablet, and 4-column for mobile.
- **Rhythm:** An 8px base unit governs all padding and margins. Elements should be spaced in multiples of 8 (e.g., 16, 24, 32, 48) to maintain a rigorous mathematical rhythm.
- **Workspace Feel:** Content is grouped in "modules" or "tiles" rather than continuous scrolling blocks, allowing the user to scan multiple data points simultaneously.

## Elevation & Depth

To maintain a professional and "flat-plus" aesthetic, the design system avoids heavy shadows in favor of **Tonal Layering** and **Subtle Outlines**.

- **Surfaces:** The background uses a very light Slate tint (`#F8FAFC`), while active workspace modules use "Clean White" to pop forward.
- **Borders:** Subtle 1px borders (`#E2E8F0`) are the primary method of separation between UI elements.
- **Shadows:** Use "Ambient Shadows"—extremely low-opacity (4-6% alpha) with large blur radii—only for elements that float over the workspace, such as modals, dropdowns, or active "picked up" cards.
- **Interactive Depth:** On hover, cards should not lift dramatically. Instead, a slight darkening of the border or a subtle color shift in the background is preferred.

## Shapes

The design system uses a **Soft (0.25rem)** roundedness level. This keeps the interface feeling modern and approachable without losing the "architectural" and "serious" feel required for a government system.

- **Standard Elements:** Buttons, input fields, and small cards use the base 4px (0.25rem) radius.
- **Containers:** Larger dashboard modules or main content areas use `rounded-lg` (8px / 0.5rem) to provide a gentle containerization of data.
- **Consistency:** Avoid pill-shapes for buttons; keep them rectangular with soft corners to maintain the workspace structure.

## Components

### Buttons
- **Primary:** Deep Navy background with White text. Sharp, clear, and authoritative.
- **Secondary:** Professional Blue ghost buttons (outline) or light slate backgrounds.
- **States:** Hover states should involve a subtle brightness increase rather than a dramatic color change.

### Cards & Modules
- Workspace modules are the primary container. They feature a white background, a 1px Slate-200 border, and a 4px corner radius. Headlines within cards should use `label-md` for a technical feel.

### Input Fields
- Inputs should be minimalist: 1px border, 8px padding, and clear labels. Focus states use the Professional Blue for the border with a 2px outer glow.

### Chips & Badges
- Used for internship status (e.g., "Pending", "Active", "Completed"). Use "Subtle Tonal" style: light background with a darker text version of the same hue (e.g., Light Emerald background with Dark Emerald text).

### Navigation
- A fixed left-hand sidebar in Deep Navy. Navigation items should use high-contrast white text at 90% opacity, moving to 100% with a small Blue accent bar on the left when active.

### Data Tables
- The core of the system. Tables use a clean, borderless header with a light Slate background. Rows are separated by 1px dividers. Use `body-sm` for table content to maximize data density.