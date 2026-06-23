---
name: High-Contrast Professional
colors:
  surface: '#f9f9f9'
  surface-dim: '#dadada'
  surface-bright: '#f9f9f9'
  surface-container-lowest: '#ffffff'
  surface-container-low: '#f3f3f4'
  surface-container: '#eeeeee'
  surface-container-high: '#e8e8e8'
  surface-container-highest: '#e2e2e2'
  on-surface: '#1a1c1c'
  on-surface-variant: '#4c4546'
  inverse-surface: '#2f3131'
  inverse-on-surface: '#f0f1f1'
  outline: '#7e7576'
  outline-variant: '#cfc4c5'
  surface-tint: '#5e5e5e'
  primary: '#000000'
  on-primary: '#ffffff'
  primary-container: '#1b1b1b'
  on-primary-container: '#848484'
  inverse-primary: '#c6c6c6'
  secondary: '#0051d5'
  on-secondary: '#ffffff'
  secondary-container: '#316bf3'
  on-secondary-container: '#fefcff'
  tertiary: '#000000'
  on-tertiary: '#ffffff'
  tertiary-container: '#1b1b1b'
  on-tertiary-container: '#848484'
  error: '#ba1a1a'
  on-error: '#ffffff'
  error-container: '#ffdad6'
  on-error-container: '#93000a'
  primary-fixed: '#e2e2e2'
  primary-fixed-dim: '#c6c6c6'
  on-primary-fixed: '#1b1b1b'
  on-primary-fixed-variant: '#474747'
  secondary-fixed: '#dbe1ff'
  secondary-fixed-dim: '#b4c5ff'
  on-secondary-fixed: '#00174b'
  on-secondary-fixed-variant: '#003ea8'
  tertiary-fixed: '#e2e2e2'
  tertiary-fixed-dim: '#c6c6c6'
  on-tertiary-fixed: '#1b1b1b'
  on-tertiary-fixed-variant: '#474747'
  background: '#f9f9f9'
  on-background: '#1a1c1c'
  surface-variant: '#e2e2e2'
typography:
  display:
    fontFamily: Hanken Grotesk
    fontSize: 48px
    fontWeight: '800'
    lineHeight: '1.1'
    letterSpacing: -0.02em
  headline-lg:
    fontFamily: Hanken Grotesk
    fontSize: 32px
    fontWeight: '700'
    lineHeight: '1.2'
    letterSpacing: -0.01em
  headline-lg-mobile:
    fontFamily: Hanken Grotesk
    fontSize: 24px
    fontWeight: '700'
    lineHeight: '1.2'
  headline-md:
    fontFamily: Hanken Grotesk
    fontSize: 20px
    fontWeight: '600'
    lineHeight: '1.4'
  body-lg:
    fontFamily: Inter
    fontSize: 16px
    fontWeight: '400'
    lineHeight: '1.6'
  body-sm:
    fontFamily: Inter
    fontSize: 14px
    fontWeight: '400'
    lineHeight: '1.5'
  label-caps:
    fontFamily: JetBrains Mono
    fontSize: 12px
    fontWeight: '600'
    lineHeight: '1'
    letterSpacing: 0.05em
  code:
    fontFamily: JetBrains Mono
    fontSize: 13px
    fontWeight: '400'
    lineHeight: '1.5'
spacing:
  base: 4px
  xs: 4px
  sm: 8px
  md: 16px
  lg: 24px
  xl: 48px
  gutter: 16px
  margin-mobile: 16px
  margin-desktop: 32px
  max-width: 1440px
---

## Brand & Style
This design system is built for high-stakes professional environments where clarity and data density are paramount. The brand personality is authoritative, precise, and unapologetically functional. It utilizes a **High-Contrast Minimalist** style, stripping away decorative shadows and gradients in favor of structural integrity and rhythmic alignment. 

The aesthetic is defined by "The Grid"—a visual commitment to alignment and clear boundaries that evoke a sense of reliability and institutional trust. The target audience includes analysts, engineers, and executives who require immediate information retrieval without visual fatigue. The emotional response is one of confidence and total control.

## Colors
The palette is strictly functional, utilizing extreme contrast to establish hierarchy. 

- **Pure Black (#000000)**: Reserved for primary headings, heavy borders, and high-emphasis text. It provides the structural "skeleton" of the UI.
- **Royal Blue (#2563EB)**: The sole action color. It is used exclusively for interactive elements, primary buttons, and critical data highlights.
- **White (#FFFFFF)**: The primary surface color, providing a clean, expansive canvas for data.
- **Support Tones**: A limited scale of cool grays is permitted for secondary borders and background surfaces to distinguish different data modules without breaking the high-contrast ethos.

## Typography
The typographic system prioritizes legibility and technical precision.

- **Headlines**: **Hanken Grotesk** provides a sharp, contemporary edge. Large headings use heavy weights and tight tracking for an editorial, authoritative feel.
- **Body**: **Inter** is used for all long-form text and data entries due to its exceptional clarity and neutral character.
- **Labels & Data**: **JetBrains Mono** is utilized for metadata, tabular data, and labels. Its monospaced nature ensures that columns of numbers align perfectly, enhancing the data-dense utility of the interface.

## Layout & Spacing
The layout follows a **Fixed Grid** philosophy on desktop to maintain strict information density and a **Fluid Grid** on mobile.

- **The 4px Baseline**: All spacing is derived from a 4px increment to ensure mathematical harmony.
- **Desktop**: A 12-column grid with 16px gutters. Elements are contained within a 1440px max-width container, centered on the screen.
- **Mobile**: A 4-column grid with 16px margins.
- **Density**: Padding is kept intentionally tight (using `sm` and `md` units) to maximize the "above the fold" information, reflecting the professional nature of the system.

## Elevation & Depth
This design system rejects shadows in favor of **Bold Borders** and **Tonal Layering**.

- **Structure**: Depth is communicated via 1px or 2px solid borders (`#000000` for primary containers, `#E2E8F0` for internal divisions).
- **Surface Tiers**: High-level containers sit on the white background. Nested modules use a subtle `#F8FAFC` background to indicate containment.
- **Interactive State**: Instead of "lifting" an element with a shadow on hover, the design system uses color inversion or border weight increases (e.g., a 1px border becomes 2px).

## Shapes
The shape language is strictly **Sharp (0px roundedness)**. 

Every element—buttons, cards, input fields, and dropdowns—uses hard 90-degree corners. This reinforces the architectural and professional "no-nonsense" aesthetic of the system. Geometric purity is the guiding principle; circular elements are permitted only for status indicators or avatars.

## Components
Consistent implementation of components is vital for the system's structural integrity.

- **Buttons**: Primary buttons are solid Black with White text. Secondary buttons are White with a 1px Black border. Ghost buttons use Royal Blue text with no border. All buttons are rectangular with 0px radius.
- **Input Fields**: 1px Black border. On focus, the border weight increases to 2px and uses Royal Blue. Labels always use the `label-caps` typography style.
- **Cards**: Defined by a 1px `#E2E8F0` border. Titles are separated from content by a horizontal 1px line. No shadows are applied.
- **Data Tables**: High density. Header rows are solid Black with White text. Row borders are 1px gray. Alternate row striping is used for readability in large datasets.
- **Chips/Status**: Use solid Black backgrounds with White text for neutral states, and Royal Blue for active filtering states.
- **Checkboxes**: Square, 1px Black border. When checked, the box is filled with Royal Blue and a White checkmark.