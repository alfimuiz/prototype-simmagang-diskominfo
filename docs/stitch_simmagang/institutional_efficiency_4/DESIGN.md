---
name: Institutional Efficiency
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
  on-surface-variant: '#43474f'
  inverse-surface: '#2d3133'
  inverse-on-surface: '#eff1f3'
  outline: '#747781'
  outline-variant: '#c4c6d1'
  surface-tint: '#3e5e95'
  primary: '#00193c'
  on-primary: '#ffffff'
  primary-container: '#002d62'
  on-primary-container: '#7796d1'
  inverse-primary: '#abc7ff'
  secondary: '#505f76'
  on-secondary: '#ffffff'
  secondary-container: '#d0e1fb'
  on-secondary-container: '#54647a'
  tertiary: '#11192c'
  on-tertiary: '#ffffff'
  tertiary-container: '#262e42'
  on-tertiary-container: '#8e95ae'
  error: '#ba1a1a'
  on-error: '#ffffff'
  error-container: '#ffdad6'
  on-error-container: '#93000a'
  primary-fixed: '#d7e2ff'
  primary-fixed-dim: '#abc7ff'
  on-primary-fixed: '#001b3f'
  on-primary-fixed-variant: '#24467c'
  secondary-fixed: '#d3e4fe'
  secondary-fixed-dim: '#b7c8e1'
  on-secondary-fixed: '#0b1c30'
  on-secondary-fixed-variant: '#38485d'
  tertiary-fixed: '#dae2fd'
  tertiary-fixed-dim: '#bec6e0'
  on-tertiary-fixed: '#131b2e'
  on-tertiary-fixed-variant: '#3f465c'
  background: '#f7f9fb'
  on-background: '#191c1e'
  surface-variant: '#e0e3e5'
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
  data-mono:
    fontFamily: monospace
    fontSize: 14px
    fontWeight: '400'
    lineHeight: 20px
spacing:
  base: 4px
  gutter: 16px
  margin-mobile: 16px
  margin-desktop: 32px
  container-max: 1440px
---

## Brand & Style

The design system is engineered for high-stakes administrative environments where clarity, speed of data processing, and perceived authority are paramount. The brand personality is institutional, resolute, and transparent, aimed at government officials, financial controllers, and legal administrators. 

The aesthetic follows a **High-Contrast Professional** movement—a refined evolution of corporate minimalism that rejects decorative trends in favor of functional precision. It utilizes a structured grid, stark visual hierarchies, and a utilitarian approach to interface elements to evoke an emotional response of security and absolute reliability. Every pixel is intentional, eliminating ambiguity to support rapid decision-making in data-dense workflows.

## Colors

The palette is anchored by "Institutional Navy" (#002D62), a color associated with stability and official protocol. This is used for primary actions, navigation headers, and critical identifiers. Slate grays provide the structural framework, moving from Slate-50 (#F8FAFC) for backgrounds to Slate-900 (#0F172A) for high-contrast text.

Color is used sparingly and functionally. Semantic colors (Success Green, Error Red, Warning Amber) must meet AAA contrast ratios against white backgrounds. Decorative gradients are strictly prohibited; solid fills ensure maximum legibility and a sober, professional tone.

## Typography

This design system utilizes **Public Sans** for all roles, taking advantage of its institutional roots and exceptional legibility in dense layouts. The typographic scale is optimized for information density, prioritizing a clear vertical rhythm.

- **Headlines:** Use SemiBold (600) or Bold (700) weights to anchor pages.
- **Body Text:** Set in Regular (400) for sustained reading and data scanning.
- **Labels:** Small caps or uppercase with increased tracking are used for metadata and table headers to distinguish them from interactive data.
- **Numerical Data:** While Public Sans handles numbers well, for tabular financial data, a monospace fallback is permitted to ensure columnar alignment.

## Layout & Spacing

The layout employs a **Fixed Grid** system for desktop viewing to maintain a consistent scanning width for long reports, while utilizing a fluid 12-column structure within that container. 

- **Density:** High. Padding is kept tight (8px-12px in components) to maximize the "above-the-fold" information.
- **Desktop:** 12-column grid, 16px gutters, 32px outer margins.
- **Tablet:** 8-column grid, 16px gutters, 24px outer margins.
- **Mobile:** 4-column grid, 12px gutters, 16px outer margins.

The spacing scale is strictly linear (4px increments), ensuring that all elements—from input fields to data tables—align to a cohesive vertical and horizontal rhythm.

## Elevation & Depth

This design system avoids the use of shadows and blurs to maintain a "flat and official" appearance. Hierarchy is instead communicated through **Tonal Layers** and **Bold Outlines**.

- **Surface 0 (Background):** Slate-50, the canvas for the application.
- **Surface 1 (Cards/Containers):** Pure White (#FFFFFF) with a 1px Slate-200 border.
- **Surface 2 (Dividers/Rules):** 1px solid Slate-100 for internal sectioning.
- **Active State:** A 2px high-contrast stroke in Institutional Navy is used to indicate focus or active selection.

Depth is purely structural, not illusory. Elements do not "float" above the page; they are carved into it or stacked upon it.

## Shapes

In keeping with the institutional and efficient theme, this design system uses **Sharp Edges (0px)** for all UI elements. 

The absence of rounded corners emphasizes the "unyielding" and "precise" nature of administrative software. Buttons, input fields, cards, and dropdown menus must all utilize 90-degree angles. This allows components to sit flush against one another in complex dashboard layouts without creating trapped "white space" at the corners.

## Components

### Buttons
- **Primary:** Solid Institutional Navy (#002D62) fill, white text, sharp corners.
- **Secondary:** White fill, 1px Slate-900 border, Slate-900 text.
- **Tertiary/Ghost:** No fill or border, Navy text, underlined on hover.

### Input Fields
- Rectangular boxes with 1px Slate-300 borders. Labels sit above the field in Label-MD style. Error states use a 2px red left-border "accent" to denote the line of failure.

### Data Tables
- The core component of the system. Header rows use a Slate-100 background with bold, uppercase labels. Row height is compact (32px or 40px). Zebra striping is used for readability in wide datasets.

### Chips/Tags
- Rectangular blocks with Slate-100 background and Slate-700 text. No icons unless they denote status (e.g., a status dot).

### Checkboxes & Radios
- Sharp-edged squares and circles. Primary Navy fill for selected states. High-contrast white marks for check/dot.

### Cards
- White background, 1px Slate-200 border, no shadow. Used to group related data points or administrative modules.