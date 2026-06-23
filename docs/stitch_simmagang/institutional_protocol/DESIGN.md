---
name: SIMMAGANG Secure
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
  on-surface-variant: '#434652'
  inverse-surface: '#2d3133'
  inverse-on-surface: '#eff1f3'
  outline: '#747783'
  outline-variant: '#c3c6d6'
  surface-tint: '#2f59b7'
  primary: '#00296d'
  on-primary: '#ffffff'
  primary-container: '#003d9b'
  on-primary-container: '#91afff'
  inverse-primary: '#b2c5ff'
  secondary: '#505f76'
  on-secondary: '#ffffff'
  secondary-container: '#d4e3ff'
  on-secondary-container: '#56657c'
  tertiary: '#252d41'
  on-tertiary: '#ffffff'
  tertiary-container: '#3b4358'
  on-tertiary-container: '#a8b0c9'
  error: '#ba1a1a'
  on-error: '#ffffff'
  error-container: '#ffdad6'
  on-error-container: '#93000a'
  primary-fixed: '#dae2ff'
  primary-fixed-dim: '#b2c5ff'
  on-primary-fixed: '#001848'
  on-primary-fixed-variant: '#08409e'
  secondary-fixed: '#d4e3ff'
  secondary-fixed-dim: '#b8c7e2'
  on-secondary-fixed: '#0c1c30'
  on-secondary-fixed-variant: '#39485e'
  tertiary-fixed: '#dae2fc'
  tertiary-fixed-dim: '#bec6e0'
  on-tertiary-fixed: '#131b2e'
  on-tertiary-fixed-variant: '#3e465c'
  background: '#f7f9fb'
  on-background: '#191c1e'
  surface-variant: '#e0e3e5'
  error-critical: '#ba1a1a'
  success-nominal: '#16a34a'
  warning-pending: '#d97706'
typography:
  display-lg:
    fontFamily: Public Sans
    fontSize: 48px
    fontWeight: '700'
    lineHeight: 56px
    letterSpacing: -0.02em
  headline-md:
    fontFamily: Public Sans
    fontSize: 24px
    fontWeight: '600'
    lineHeight: 32px
  headline-sm:
    fontFamily: Public Sans
    fontSize: 18px
    fontWeight: '600'
    lineHeight: 24px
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
  label-mono:
    fontFamily: JetBrains Mono
    fontSize: 12px
    fontWeight: '500'
    lineHeight: 16px
    letterSpacing: 0.05em
  label-xs-mono:
    fontFamily: JetBrains Mono
    fontSize: 10px
    fontWeight: '600'
    lineHeight: 12px
    letterSpacing: 0.05em
rounded:
  sm: 0.125rem
  DEFAULT: 0.25rem
  md: 0.375rem
  lg: 0.5rem
  xl: 0.75rem
  full: 9999px
spacing:
  unit: 4px
  gutter: 16px
  margin-desktop: 32px
  container-max: 1440px
---

## Brand & Style
The brand identity is **Institutional Tech**, balancing the high-trust requirements of government administration with the modern, high-velocity feel of a security operations center. It is authoritative, precise, and systematic.

The visual style is **Corporate / Modern** with a slight lean towards **Bento-style information architecture**. It prioritizes clarity and information density through a highly structured layout, utilizing a refined color palette and a dual-font system that distinguishes between human-readable content and machine-derived data. The aesthetic conveys stability and "always-on" vigilance.

## Colors
The palette is built on a foundation of **Deep Institutional Blues** and **Cool Slate Grays**.

- **Primary & Secondary:** Use `#003d9b` for primary actions and brand emphasis. Secondary tones (`#505f76`) are reserved for supporting navigation and less-emphasized metadata.
- **Surface Strategy:** The system employs a "lowest-to-bright" progression. Backgrounds use a very light cool-gray (`#f7f9fb`), while primary content containers use pure white (`#ffffff`) to maximize contrast and focus.
- **Functional Colors:** Security states are clearly mapped—Red (`#ba1a1a`) for critical anomalies, Green for nominal system health, and Amber for pending verification. These should always be accompanied by icons to ensure accessibility.

## Typography
The system uses a **Dual-Font Archetype**:
1. **Public Sans:** The primary workhorse. Used for all UI controls, headers, and standard body text. It provides a clean, neutral, and accessible personality.
2. **JetBrains Mono:** The technical layer. Used specifically for IDs, timestamps, status labels, and system-generated logs. This distinction helps users immediately identify "data" versus "interface."

**Key Rules:**
- Use **Bold/600** weights for headers to maintain hierarchy in data-dense screens.
- **Letter Spacing:** Apply `0.05em` to monospaced labels and all-caps text to improve legibility at small sizes.

## Layout & Spacing
The layout follows a **Fixed-Width Bento Grid** philosophy for dashboard content, nested within a fluid sidebar-and-canvas shell.

- **Grid:** A 12-column grid is used for the main dashboard content. Elements typically span 4, 6, or 8 columns to create a balanced "dashboard tile" appearance.
- **Sidebar:** A fixed 256px (w-64) sidebar handles primary navigation.
- **Spacing Scale:** Built on a 4px base unit. Standard padding for cards is `24px` (p-6), and the standard gap between grid items is `24px`.
- **Responsive Behavior:** On mobile, the 12-column grid collapses to a single column, and the sidebar transitions to a hidden drawer or bottom-navigation pattern.

## Elevation & Depth
Depth is achieved through **Tonal Layering and Low-Contrast Outlines** rather than heavy shadows.

- **Level 0 (Background):** `#f7f9fb`.
- **Level 1 (Cards/Containers):** Pure white background with a 1px border (`#e6e8ea`). 
- **Shadows:** Use a very subtle, large-radius shadow (`shadow-sm`) only for primary action buttons or floating elements to provide a tactile "lift" without cluttering the UI.
- **Interactions:** Hover states on list items and navigation links should use a subtle background shift to `#eceef0` (surface-container) rather than a shadow change.

## Shapes
The shape language is **Professional and Structured**.

- **Standard Containers:** Use `0.75rem` (12px) for dashboard cards and primary content blocks.
- **UI Controls:** Buttons and input fields use a more conservative `0.25rem` (4px) to maintain a serious, institutional feel.
- **Avatars/Badges:** Full rounding (999px) is reserved for status dots, user avatars, and pill-style tags to provide visual contrast against the otherwise rectilinear grid.

## Components
- **Buttons:** 
    - *Primary:* Solid `#003d9b` with white text, all-caps monospaced labels for high-priority actions.
    - *Secondary:* Outlined with `#737685`, used for exports and filters.
- **Status Chips:** Small, monospaced text within a lightly tinted background (e.g., Error text on 10% Opacity Error background). Use 1px borders of the same color for added definition.
- **Data Tables:** Border-collapsed, minimal rows with 1px dividers. Use monospaced fonts for ID columns.
- **Side Navigation:** Vertical stack with active states using a slight horizontal "nudge" (translate-x) and a background color change.
- **Search Inputs:** Integrated with a leading icon, utilizing a soft gray background that turns white upon focus.
- **Progress Bars:** Thin (6px) rounded tracks with solid color fills to represent system health metrics.